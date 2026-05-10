<?php

namespace App\Http\Controllers;

use App\Actions\RequestTutoringSessionCancellation;
use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\Message;
use App\Models\TutorAvailability;
use App\Models\TutorEvaluation;
use App\Models\TutoringRequest;
use App\Models\User;
use App\Services\BadgeService;
use App\Services\GamificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentTutoringRequestController extends Controller
{
    public function courses()
    {
        $student = auth()->user();

        $spring2026CourseIds = $student->transcripts()
            ->where('year', 2026)
            ->where('sem', 'Spring')
            ->pluck('course_id')
            ->unique()
            ->values();

        $courses = Course::query()
            ->whereIn('id', $spring2026CourseIds)
            ->with('department')
            ->withCount([
                'tutors as approved_tutors_count' => function ($q) {
                    $q->whereNotNull('course_tutors.approved_at');
                }
            ])
            ->orderBy('code')
            ->get();

        $actionsLocked =
            $spring2026CourseIds->isNotEmpty() &&
            $courses->every(fn ($course) => (int) $course->approved_tutors_count === 0);

        return view('student.courses.index', compact(
            'courses',
            'actionsLocked'
        ));
    }

    public function tutors(Course $course)
    {
        $course->load(['department']);

        $isApprovedTutorForCourse = $course->tutors()
            ->where('users.id', Auth::id())
            ->whereNotNull('course_tutors.approved_at')
            ->exists();

        $tutors = $course->tutors()
            ->where('users.id', '!=', Auth::id())
            ->orderBy('users.name')
            ->get();

        return view('student.tutors.index', [
            'course' => $course,
            'tutors' => $tutors,
            'isApprovedTutorForCourse' => $isApprovedTutorForCourse,
        ]);
    }

    public function showTutorSchedule(
        Course $course,
        User $tutor,
        GamificationService $gamification,
        BadgeService $badges,
    ) {
        $user = Auth::user();

        if (!$user || !$user->isStudent()) {
            abort(403);
        }

        $course->load('department');

        $isTutorForCourse = $course->tutors()
            ->where('users.id', $tutor->id)
            ->exists();

        if (!$isTutorForCourse) {
            abort(404);
        }

        if ((int) $user->id === (int) $tutor->id) {
            abort(404);
        }

        $existingRequest = TutoringRequest::query()
            ->where('student_user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('tutor_user_id', $tutor->id)
            ->whereIn('status', TutoringRequest::pendingOrAcceptedStatuses())
            ->latest()
            ->first();

        $availableSlots = $this->buildTutorScheduleSlots((int) $tutor->id);

        $teachingMode = $this->teachingModeForCourseTutor((int) $course->id, (int) $tutor->id);

        $tutor->loadMissing(['tutorProfile.equippedProfileFrame']);

        $profile = $tutor->tutorProfile;
        $xp = (int) ($profile?->xp ?? 0);
        $tutorLevel = $gamification->calculateLevelFromXp($xp);
        $completedSessionsCount = (int) ($profile?->completed_sessions_count ?? 0);

        $badgePreview = $badges->buildProfilePreview($tutor);
        $profileBadges = $badgePreview['items'];

        $equippedAvatarFrameClass = $profile?->equippedProfileFrame?->avatar_wrapper_class;

        $tutorEvaluations = TutorEvaluation::query()
            ->where('tutor_user_id', $tutor->id)
            ->get(array_merge(['id'], TutorEvaluation::RATING_FIELDS));

        $tutorReviewCount = $tutorEvaluations->count();
        $tutorAverageRating = $tutorReviewCount > 0
            ? round($tutorEvaluations->avg(static fn (TutorEvaluation $e) => $e->averageRating()), 2)
            : null;

        return view('student.tutors.schedule', [
            'course' => $course,
            'tutor' => $tutor,
            'availableSlots' => $availableSlots,
            'existingRequest' => $existingRequest,
            'teachingMode' => $teachingMode,
            'profileBadges' => $profileBadges,
            'tutorXp' => $xp,
            'tutorLevel' => $tutorLevel,
            'completedSessionsCount' => $completedSessionsCount,
            'tutorAverageRating' => $tutorAverageRating,
            'tutorReviewCount' => $tutorReviewCount,
            'equippedAvatarFrameClass' => $equippedAvatarFrameClass,
        ]);
    }

    public function store(Request $request)
    {
        $student = Auth::user();

        if (!$student || !$student->isStudent()) {
            abort(403);
        }

        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'tutor_user_id' => ['required', 'exists:users,id'],
            'preferred_time' => ['required', 'date'],
            'session_mode' => [
                'required',
                Rule::in([TutoringRequest::SESSION_ONLINE, TutoringRequest::SESSION_IN_PERSON]),
            ],
            'message' => ['nullable', 'string'],
        ]);

        $course = Course::query()->findOrFail($validated['course_id']);

        $studentIsApprovedTutorForCourse = $course->tutors()
            ->where('users.id', $student->id)
            ->whereNotNull('course_tutors.approved_at')
            ->exists();

        if ($studentIsApprovedTutorForCourse) {
            return back()->withErrors([
                'course_id' => 'You cannot request tutoring for a course you are an approved tutor in.',
            ])->withInput();
        }

        $teachingMode = $this->teachingModeForCourseTutor(
            (int) $validated['course_id'],
            (int) $validated['tutor_user_id']
        );

        if (!CourseTutor::sessionModeAllowedForTeachingMode($teachingMode, $validated['session_mode'])) {
            return back()->withErrors([
                'session_mode' => 'This session type is not available for this tutor and course.',
            ])->withInput();
        }

        if ((int) $student->id === (int) $validated['tutor_user_id']) {
            return back()->withErrors([
                'tutor_user_id' => 'You cannot request a session with yourself.',
            ])->withInput();
        }

        $isApprovedTutorForCourse = DB::table('course_tutors')
            ->where('course_id', $validated['course_id'])
            ->where('tutor_user_id', $validated['tutor_user_id'])
            ->whereNotNull('approved_at')
            ->exists();

        if (!$isApprovedTutorForCourse) {
            return back()->withErrors([
                'tutor_user_id' => 'Selected tutor is not assigned to this course.',
            ])->withInput();
        }

        if (!$this->isPreferredTimeAvailableForTutor(
            (int) $validated['tutor_user_id'],
            $validated['preferred_time']
        )) {
            return back()->withErrors([
                'preferred_time' => 'Please select one of the tutor\'s available time slots.',
            ])->withInput();
        }

        $pendingCount = TutoringRequest::query()
            ->where('student_user_id', $student->id)
            ->where('tutor_user_id', $validated['tutor_user_id'])
            ->where('course_id', $validated['course_id'])
            ->where('status', TutoringRequest::STATUS_PENDING)
            ->count();

        if ($pendingCount >= 2) {
            return back()
                ->withErrors([
                    'tutor_user_id' => 'You can only have up to 2 pending requests with this tutor for this course.',
                ])
                ->withInput();
        }

        $normalizedPreferredTime = Carbon::parse($validated['preferred_time'])->format('Y-m-d H:i:s');

        $duplicatePendingOrAccepted = DB::table('tutoring_requests')
            ->where('student_user_id', $student->id)
            ->where('tutor_user_id', $validated['tutor_user_id'])
            ->where('course_id', $validated['course_id'])
            ->where('preferred_time', $normalizedPreferredTime)
            ->whereIn('status', TutoringRequest::pendingOrAcceptedStatuses())
            ->exists();

        if ($duplicatePendingOrAccepted) {
            return back()->withErrors([
                'preferred_time' => 'You already have a request for this slot.',
            ])->withInput();
        }

        if ($this->tutorHasAcceptedBookingAtTime((int) $validated['tutor_user_id'], $normalizedPreferredTime)) {
            return back()->withErrors([
                'preferred_time' => 'This time slot is no longer available.',
            ])->withInput();
        }

        TutoringRequest::create([
            'student_user_id' => $student->id,
            'tutor_user_id' => $validated['tutor_user_id'],
            'course_id' => $validated['course_id'],
            'preferred_time' => $normalizedPreferredTime,
            'session_mode' => $validated['session_mode'],
            'message' => $validated['message'] ?? null,
            'status' => TutoringRequest::STATUS_PENDING,
        ]);

        return redirect()
            ->route('student.tutoringRequests.index')
            ->with('success', 'Tutoring request submitted successfully.');
    }

    public function update(Request $request, TutoringRequest $tutoringRequest)
    {
        $user = Auth::user();

        if (!$user || !$user->isStudent() || (int) $tutoringRequest->student_user_id !== (int) $user->id) {
            abort(403);
        }

        if ($tutoringRequest->status !== TutoringRequest::STATUS_PENDING) {
            return back()->withErrors([
                'tutoring_request' => 'Only pending requests can be updated.',
            ]);
        }

        $data = $request->validate([
            'preferred_time' => ['required', 'date_format:Y-m-d\TH:i', 'after_or_equal:now'],
            'session_mode' => [
                'required',
                Rule::in([TutoringRequest::SESSION_ONLINE, TutoringRequest::SESSION_IN_PERSON]),
            ],
            'message' => ['nullable', 'string'],
        ]);

        $teachingMode = $this->teachingModeForCourseTutor(
            (int) $tutoringRequest->course_id,
            (int) $tutoringRequest->tutor_user_id
        );

        if (!CourseTutor::sessionModeAllowedForTeachingMode($teachingMode, $data['session_mode'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'session_mode' => 'This session type is not available for this tutor and course.',
                ]);
        }

        if (!$this->isPreferredTimeAvailableForTutor(
            (int) $tutoringRequest->tutor_user_id,
            $data['preferred_time']
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'preferred_time' => 'Please select one of the tutor\'s available time slots.',
                ]);
        }

        $normalizedPreferredTime = Carbon::parse($data['preferred_time'])->format('Y-m-d H:i:s');

        $duplicatePendingOrAccepted = DB::table('tutoring_requests')
            ->where('student_user_id', $user->id)
            ->where('tutor_user_id', $tutoringRequest->tutor_user_id)
            ->where('course_id', $tutoringRequest->course_id)
            ->where('preferred_time', $normalizedPreferredTime)
            ->where('id', '!=', $tutoringRequest->id)
            ->whereIn('status', TutoringRequest::pendingOrAcceptedStatuses())
            ->exists();

        if ($duplicatePendingOrAccepted) {
            return back()
                ->withInput()
                ->withErrors([
                    'preferred_time' => 'You already have a request for this slot.',
                ]);
        }

        if ($this->tutorHasAcceptedBookingAtTime(
            (int) $tutoringRequest->tutor_user_id,
            $normalizedPreferredTime,
            $tutoringRequest->id
        )) {
            return back()
                ->withInput()
                ->withErrors([
                    'preferred_time' => 'This time slot is no longer available.',
                ]);
        }

        $tutoringRequest->update([
            'preferred_time' => $normalizedPreferredTime,
            'session_mode' => $data['session_mode'],
            'message' => $data['message'] ?? null,
        ]);

        return back()->with('success', 'Tutoring request updated.');
    }

    public function destroy(TutoringRequest $tutoringRequest)
    {
        $user = Auth::user();

        if (!$user || !$user->isStudent() || (int) $tutoringRequest->student_user_id !== (int) $user->id) {
            abort(403);
        }

        if ($tutoringRequest->status !== TutoringRequest::STATUS_PENDING) {
            return back()->withErrors([
                'tutoring_request' => 'Only pending requests can be cancelled.',
            ]);
        }

        $tutoringRequest->delete();

        return back()->with('success', 'Tutoring request cancelled.');
    }

    public function cancelAccepted(TutoringRequest $tutoringRequest, RequestTutoringSessionCancellation $action)
    {
        $user = Auth::user();

        if (!$user || !$user->isStudent() || (int) $tutoringRequest->student_user_id !== (int) $user->id) {
            abort(403);
        }

        return $action->execute($tutoringRequest, $user);
    }

    public function indexRequests()
    {
        $user = Auth::user();

        if (!$user || !$user->isStudent()) {
            abort(403);
        }

        session(['student_requests_last_seen_at' => now()->toDateTimeString()]);

        $requests = TutoringRequest::query()
            ->with([
                'tutor',
                'course',
                'tutoringSession.messages' => static function ($q) {
                    $q->where('message_type', Message::TYPE_SESSION_CANCELLATION)
                        ->where('cancellation_status', Message::CANCELLATION_PENDING);
                },
            ])
            ->where('student_user_id', $user->id)
            ->latest()
            ->get();

        return view('student.requests.index', [
            'requests' => $requests,
        ]);
    }

    private function teachingModeForCourseTutor(int $courseId, int $tutorUserId): string
    {
        $row = DB::table('course_tutors')
            ->where('course_id', $courseId)
            ->where('tutor_user_id', $tutorUserId)
            ->whereNotNull('approved_at')
            ->first();

        if (!$row || empty($row->teaching_mode)) {
            return CourseTutor::TEACHING_HYBRID;
        }

        return (string) $row->teaching_mode;
    }

    private function buildTutorScheduleSlots(int $tutorUserId, int $daysAhead = 14): array
    {
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays($daysAhead - 1);

        $groupedSlots = [];

        $availabilities = TutorAvailability::where('tutor_user_id', $tutorUserId)
            ->orderBy('type')
            ->orderBy('day_of_week')
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->get();

        foreach ($availabilities as $availability) {
            if ($availability->type === 'specific' && $availability->available_date) {
                $date = Carbon::parse($availability->available_date);

                if ($date->lt($startDate) || $date->gt($endDate)) {
                    continue;
                }

                $this->appendOneHourSlotsForDate(
                    $groupedSlots,
                    $date->copy(),
                    $availability->start_time,
                    $availability->end_time
                );
            }

            if ($availability->type === 'weekly' && $availability->day_of_week !== null) {
                $cursor = $startDate->copy();

                while ($cursor->lte($endDate)) {
                    if ((int) $cursor->dayOfWeek === (int) $availability->day_of_week) {
                        $this->appendOneHourSlotsForDate(
                            $groupedSlots,
                            $cursor->copy(),
                            $availability->start_time,
                            $availability->end_time
                        );
                    }

                    $cursor->addDay();
                }
            }
        }

        ksort($groupedSlots);

        foreach ($groupedSlots as $dateKey => $slots) {
            usort($slots, function ($a, $b) {
                return strcmp($a['value'], $b['value']);
            });

            $groupedSlots[$dateKey] = $slots;
        }

        $acceptedTimes = TutoringRequest::query()
            ->where('tutor_user_id', $tutorUserId)
            ->where('status', TutoringRequest::STATUS_ACCEPTED)
            ->where('preferred_time', '>=', $startDate->copy()->startOfDay())
            ->where('preferred_time', '<=', $endDate->copy()->endOfDay())
            ->pluck('preferred_time');

        $acceptedSet = [];
        foreach ($acceptedTimes as $t) {
            $acceptedSet[Carbon::parse($t)->format('Y-m-d H:i:s')] = true;
        }

        $pendingTimes = TutoringRequest::query()
            ->where('tutor_user_id', $tutorUserId)
            ->where('status', TutoringRequest::STATUS_PENDING)
            ->where('preferred_time', '>=', $startDate->copy()->startOfDay())
            ->where('preferred_time', '<=', $endDate->copy()->endOfDay())
            ->pluck('preferred_time');

        $pendingSet = [];
        foreach ($pendingTimes as $t) {
            $pendingSet[Carbon::parse($t)->format('Y-m-d H:i:s')] = true;
        }

        $tz = config('app.timezone');

        foreach ($groupedSlots as $dateKey => $slots) {
            $filtered = [];

            foreach ($slots as $slot) {
                if (Carbon::parse($slot['value'], $tz)->lt(now())) {
                    continue;
                }

                if (isset($acceptedSet[$slot['value']])) {
                    continue;
                }

                $slot['status'] = isset($pendingSet[$slot['value']]) ? TutoringRequest::STATUS_PENDING : 'available';
                $filtered[] = $slot;
            }

            if ($filtered === []) {
                unset($groupedSlots[$dateKey]);
            } else {
                $groupedSlots[$dateKey] = $filtered;
            }
        }

        return $groupedSlots;
    }

    private function appendOneHourSlotsForDate(array &$groupedSlots, Carbon $date, string $startTime, string $endTime): void
    {
        $tz = config('app.timezone');
        $day = $date->format('Y-m-d');
        $rangeStart = Carbon::parse($day . ' ' . $startTime, $tz)->startOfMinute();
        $slotEndBoundary = Carbon::parse($day . ' ' . $endTime, $tz)->startOfMinute();

        if ($slotEndBoundary->lte(now())) {
            return;
        }

        $slotStart = $rangeStart->copy();

        if ($slotStart->lt(now())) {
            $now = now()->copy();
            $slotStart = $now->copy()->second(0)->startOfMinute();

            $mod = ($slotStart->hour * 60 + $slotStart->minute) % 30;
            if ($mod !== 0) {
                $slotStart->addMinutes(30 - $mod);
            } elseif ($now->gt($slotStart)) {
                $slotStart->addMinutes(30);
            }

            if ($slotStart->lt($rangeStart)) {
                $slotStart = $rangeStart->copy();

                $mod = ($slotStart->hour * 60 + $slotStart->minute) % 30;
                if ($mod !== 0) {
                    $slotStart->addMinutes(30 - $mod);
                }
            }

            if ($slotStart->toDateString() !== $date->format('Y-m-d')) {
                return;
            }

            $firstSlotEnd = $slotStart->copy()->addMinutes(30)->startOfMinute();
            if ($slotStart->gte($slotEndBoundary) || $firstSlotEnd->gt($slotEndBoundary)) {
                return;
            }
        }

        while (true) {
            $slotEnd = $slotStart->copy()->addMinutes(30)->startOfMinute();
            if ($slotEnd->gt($slotEndBoundary)) {
                break;
            }

            $dateKey = $date->format('Y-m-d');

            if (!isset($groupedSlots[$dateKey])) {
                $groupedSlots[$dateKey] = [];
            }

            $value = $slotStart->format('Y-m-d H:i:s');

            $alreadyExists = collect($groupedSlots[$dateKey])
                ->contains(function ($slot) use ($value) {
                    return $slot['value'] === $value;
                });

            if (!$alreadyExists) {
                $groupedSlots[$dateKey][] = [
                    'value' => $value,
                    'label' => $slotStart->format('h:i A') . ' - ' . $slotEnd->format('h:i A'),
                ];
            }

            $slotStart->addMinutes(30);
        }
    }

    private function isPreferredTimeAvailableForTutor(int $tutorUserId, string $preferredTime): bool
    {
        $normalized = Carbon::parse($preferredTime)->format('Y-m-d H:i:s');

        foreach ($this->buildTutorScheduleSlots($tutorUserId) as $dateSlots) {
            foreach ($dateSlots as $slot) {
                if ($slot['value'] === $normalized) {
                    return true;
                }
            }
        }

        return false;
    }

    private function tutorHasAcceptedBookingAtTime(int $tutorUserId, string $normalizedPreferredTime, ?int $exceptRequestId = null): bool
    {
        $query = TutoringRequest::query()
            ->where('tutor_user_id', $tutorUserId)
            ->where('preferred_time', $normalizedPreferredTime)
            ->where('status', TutoringRequest::STATUS_ACCEPTED);

        if ($exceptRequestId !== null) {
            $query->where('id', '!=', $exceptRequestId);
        }

        return $query->exists();
    }
}
