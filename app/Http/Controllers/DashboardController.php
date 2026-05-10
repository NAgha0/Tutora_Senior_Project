<?php

namespace App\Http\Controllers;

use App\Models\CourseAnnouncement;
use App\Models\CourseAssignment;
use App\Models\CourseTutor;
use App\Models\DashboardTodo;
use App\Models\Complaint;
use App\Models\Message;
use App\Models\StudentCourseGrade;
use App\Models\TutorApplication;
use App\Models\TutorEvaluation;
use App\Models\TutoringRequest;
use App\Models\TutoringSession;
use App\Models\TutorRequest;
use App\Models\User;
use App\Services\ChestService;
use App\Services\GamificationService;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // ─── Student Dashboard ───────────────────────────────────────────────
    public function student()
    {
        $user = Auth::user();

        // redirect tutor users to the correct dashboard
        if ($user->isChair()) {
            return redirect()->route('chair.dashboard');
        }
        if (! $user->isStudent()) {
            abort(403);
        }

        $scheduleWeek = $this->studentScheduleWeek($user);
        $eligibleTutorOpeningCourseIds = $this->eligibleTutorOpeningCourseIds($user);

        $leaderboardTutors = DB::table('tutor_profiles')
            ->join('users', 'users.id', '=', 'tutor_profiles.user_id')
            ->select([
                'users.id',
                'users.name',
                'users.last_name',
                'tutor_profiles.xp',
            ])
            ->orderByDesc('tutor_profiles.xp')
            ->limit(3)
            ->get();

        $data = [
            // real counts
            'tutorOpeningsCount' => TutorRequest::query()
                ->where('is_active', true)
                ->whereIn('course_id', $eligibleTutorOpeningCourseIds)
                ->where('created_at', '>', $this->studentTutorOpeningsLastSeenAt())
                ->count(),
            'myRequestsCount' => $this->studentIncomingRequestUpdatesCount($user),
            'activeSessionsCount' => TutoringSession::query()
                ->where('student_user_id', $user->id)
                ->where('status', TutoringSession::STATUS_SCHEDULED)
                ->count(),

            'pendingEvaluations' => (int) DB::query()
                ->fromSub(function ($q) use ($user) {
                    $q->from('tutoring_sessions')
                        ->leftJoin('tutor_evaluations', function ($join) use ($user) {
                            $join->on('tutor_evaluations.course_id', '=', 'tutoring_sessions.course_id')
                                ->on('tutor_evaluations.tutor_user_id', '=', 'tutoring_sessions.tutor_user_id')
                                ->where('tutor_evaluations.student_user_id', '=', $user->id);
                        })
                        ->where('tutoring_sessions.student_user_id', $user->id)
                        ->where('tutoring_sessions.status', TutoringSession::STATUS_COMPLETED)
                        ->where('tutoring_sessions.updated_at', '>', $this->studentEvaluationsLastSeenAt())
                        ->whereNull('tutor_evaluations.id')
                        ->selectRaw('tutoring_sessions.course_id, tutoring_sessions.tutor_user_id')
                        ->groupBy('tutoring_sessions.course_id', 'tutoring_sessions.tutor_user_id');
                }, 'pending_pairs')
                ->count(),

            // latest requests for activity feed
            'latestRequests' => TutoringRequest::with('course', 'tutor')
                ->where('student_user_id', $user->id)
                ->latest()
                ->take(5)
                ->get(),

            'activityFeed' => $this->studentActivityFeed($user),

            'sessionCalendarDates' => $this->scheduledSessionDatesForMonth($user, 'student'),

            'scheduleWeek' => $scheduleWeek,
            'leaderboardTutors' => $leaderboardTutors,
            'dashboardTodos' => $this->dashboardTodosForUser($user),
        ];

        $data['myRequestsCount'] = $this->studentIncomingRequestUpdatesCount($user);

        $data['submittedEvaluationsCount'] = TutorEvaluation::query()
            ->where('student_user_id', $user->id)
            ->count();

        $activeCourseIds = TutoringRequest::query()
            ->where('student_user_id', $user->id)
            ->whereIn('status', [
                TutoringRequest::STATUS_ACCEPTED,
                TutoringRequest::STATUS_SCHEDULED,
            ])
            ->pluck('course_id')
            ->unique();

        $data['latestAnnouncements'] = CourseAnnouncement::query()
            ->with('course')
            ->whereIn('course_id', $activeCourseIds)
            ->latest()
            ->take(8)
            ->get();

        $data['upcomingAssignments'] = CourseAssignment::query()
            ->with('course')
            ->whereIn('course_id', $activeCourseIds)
            ->where('due_date', '>=', now())
            ->whereDoesntHave('submissions', function ($query) use ($user) {
                $query->where('student_user_id', $user->id);
            })
            ->orderBy('due_date')
            ->take(8)
            ->get();

        return view('student.dashboard', compact('user', 'data'));
    }

    // ─── Tutor Dashboard ─────────────────────────────────────────────────
    public function tutor()
    {
        $user = Auth::user();

        if ($user->isChair()) {
            return redirect()->route('chair.dashboard');
        }

        $tutoredCourseIds = $user->tutoredCourses()->pluck('courses.id');

        $gamification = app(GamificationService::class);
        $tutorProfile = $gamification->ensureTutorProfile($user);
        $totalXp = (int) ($tutorProfile?->xp ?? 0);
        $tutorLevel = $gamification->calculateLevelFromXp($totalXp);

        $distinctStudentCount = (int) TutoringRequest::query()
            ->where('tutor_user_id', $user->id)
            ->distinct()
            ->count('student_user_id');

        $weeklySessionCounts = $this->tutorWeeklySessionCounts($user);
        $weeklySessionTotal = array_sum($weeklySessionCounts);
        $lastWeekSessionTotal = $this->tutorWeeklySessionTotalForWeekOffset($user, -1);
        $weekOverWeekPct = $lastWeekSessionTotal > 0
            ? (int) round((($weeklySessionTotal - $lastWeekSessionTotal) / $lastWeekSessionTotal) * 100)
            : ($weeklySessionTotal > 0 ? 100 : 0);

        $recentGradeUpdates = StudentCourseGrade::query()
            ->with(['student', 'course'])
            ->whereExists(function ($q) use ($user) {
                $q->selectRaw('1')
                    ->from('tutoring_requests')
                    ->whereColumn('tutoring_requests.student_user_id', 'student_course_grades.student_user_id')
                    ->whereColumn('tutoring_requests.course_id', 'student_course_grades.course_id')
                    ->where('tutoring_requests.tutor_user_id', $user->id)
                    ->whereIn('tutoring_requests.status', TutoringRequest::workspaceThreadStatuses());
            })
            ->latest('updated_at')
            ->limit(10)
            ->get();

        $scheduleWeek = $this->tutorScheduleWeek($user);

        $leaderboardTutors = DB::table('tutor_profiles')
            ->join('users', 'users.id', '=', 'tutor_profiles.user_id')
            ->select([
                'users.id',
                'users.name',
                'users.last_name',
                'tutor_profiles.xp',
            ])
            ->orderByDesc('tutor_profiles.xp')
            ->limit(3)
            ->get();

        $data = [
            // tutor-side counts
            'myTutoringCoursesCount' => $tutoredCourseIds->count(),
            'incomingRequestsCount' => $this->tutorIncomingRequestCount($user),

            // student-side count (requests they made as a student)
            'myStudentRequestsCount' => TutoringRequest::where('student_user_id', $user->id)->count(),
            'upcomingSessionsCount' => TutoringRequest::where('tutor_user_id', $user->id)
                ->where('status', TutoringRequest::STATUS_ACCEPTED)
                ->count(),

            // feeds
            'incomingRequests' => TutoringRequest::with('student', 'course')
                ->where('tutor_user_id', $user->id)
                ->where('status', TutoringRequest::STATUS_PENDING)
                ->latest()
                ->take(5)
                ->get(),

            'myStudentRequests' => TutoringRequest::with('course', 'tutor')
                ->where('student_user_id', $user->id)
                ->latest()
                ->take(5)
                ->get(),

            'tutoredCourses' => $user->tutoredCourses()
                ->with('department')
                ->get(),

            'sessionCalendarDates' => $this->scheduledSessionDatesForMonth($user, 'tutor'),

            'recentGradeUpdates' => $recentGradeUpdates,

            'tutorXp' => $totalXp,
            'tutorLevel' => $tutorLevel,
            'completedSessionsCount' => (int) ($tutorProfile?->completed_sessions_count ?? 0),
            'distinctStudentCount' => $distinctStudentCount,

            'weeklySessionBars' => [
                ['label' => 'Scheduled', 'value' => $weeklySessionCounts['scheduled'], 'color' => 'var(--blue)'],
                ['label' => 'Done', 'value' => $weeklySessionCounts['completed'], 'color' => 'var(--blue-400)'],
                ['label' => 'Cancelled', 'value' => $weeklySessionCounts['cancelled'], 'color' => 'var(--blue-300)'],
            ],
            'weeklySessionTotal' => $weeklySessionTotal,
            'weekOverWeekPct' => $weekOverWeekPct,

            'scheduleWeek' => $scheduleWeek,

            'dashboardTodos' => $this->dashboardTodosForUser($user),

            'activityFeed' => $this->tutorActivityFeed($user, $recentGradeUpdates, $this->latestIncomingWorkspaceMessagesForTutor($user)),

            'leaderboardTutors' => $leaderboardTutors,
        ];

        $data['studentCount'] = TutoringRequest::query()
                ->where('tutor_user_id', $user->id)
                ->whereIn('status', [
                    TutoringRequest::STATUS_ACCEPTED,
                    TutoringRequest::STATUS_SCHEDULED,
                ])
                ->distinct('student_user_id')
                ->count('student_user_id');

            $data['courseCount'] = $user->tutoredCourses()
                ->wherePivotNotNull('approved_at')
                ->count();

            $data['sessionsDone'] = TutoringSession::query()
                ->where('tutor_user_id', $user->id)
                ->where('status', TutoringSession::STATUS_COMPLETED)
                ->count();


        $chestReveal = app(ChestService::class)->pullPendingChestReveal((int) $user->id);

        return view('tutor.dashboard', compact('user', 'data', 'chestReveal'));
    }

    // Chair Dashboard
    public function chair()
    {
        $user = Auth::user();

        if (! $user->isChair()) {
            abort(403);
        }

        $department = $user->chairedDepartments()
            ->with('courses')
            ->first();

        $courseIds = $department
            ? $department->courses->pluck('id')
            : collect();

        $activeCoursesCount = TutorRequest::query()
            ->whereIn('course_id', $courseIds)
            ->where('is_active', true)
            ->distinct('course_id')
            ->count('course_id');

        $data = [
            'departmentCoursesCount' => $courseIds->count(),
            'activeCoursesCount' => $activeCoursesCount,
            'inactiveCoursesCount' => max($courseIds->count() - $activeCoursesCount, 0),

            'pendingApplicationsCount' => TutorApplication::whereHas('tutorRequest', function ($q) use ($courseIds) {
                $q->whereIn('course_id', $courseIds);
            })
                ->where('status', TutorApplication::STATUS_PENDING)
                ->where('student_user_id', '!=', $user->id)
                ->where('created_at', '>', $this->chairApplicationsLastSeenAt())
                ->count(),
            'pendingApplicationsTotal' => TutorApplication::whereHas('tutorRequest', function ($q) use ($courseIds) {
                $q->whereIn('course_id', $courseIds);
            })
                ->where('status', TutorApplication::STATUS_PENDING)
                ->where('student_user_id', '!=', $user->id)
                ->count(),
            'approvedApplicationsTotal' => TutorApplication::whereHas('tutorRequest', function ($q) use ($courseIds) {
                $q->whereIn('course_id', $courseIds);
            })
                ->where('status', TutorApplication::STATUS_APPROVED)
                ->where('student_user_id', '!=', $user->id)
                ->count(),
            'pendingComplaintsCount' => Complaint::query()
                ->where('chair_user_id', $user->id)
                ->where('status', 'open')
                ->where('created_at', '>', $this->chairComplaintsLastSeenAt())
                ->count(),

            'activeTutorsCount' => CourseTutor::whereIn('course_id', $courseIds)
                ->distinct()
                ->count('tutor_user_id'),

            'tutoringRequestsCount' => TutoringRequest::whereIn('course_id', $courseIds)->count(),

            // feeds
            'recentApplications' => TutorApplication::with(['student', 'tutorRequest.course'])
                ->whereHas('tutorRequest', function ($q) use ($courseIds) {
                    $q->whereIn('course_id', $courseIds);
                })
                ->latest()
                ->take(5)
                ->get(),

            'pendingApplications' => TutorApplication::with(['student', 'tutorRequest.course'])
                ->whereHas('tutorRequest', function ($q) use ($courseIds) {
                    $q->whereIn('course_id', $courseIds);
                })
                ->where('status', TutorApplication::STATUS_PENDING)
                ->latest()
                ->take(5)
                ->get(),

            'department' => $department,

            'dashboardTodos' => $this->dashboardTodosForUser($user),
        ];

        return view('chair.dashboard', compact('user', 'data'));
    }

    /**
     * Distinct local calendar days (Y-m-d) in the current month with a scheduled tutoring session.
     *
     * @param  'student'|'tutor'  $as
     * @return list<string>
     */
    private function scheduledSessionDatesForMonth(User $user, string $as): array
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();

        $q = TutoringSession::query()
            ->where('status', TutoringSession::STATUS_SCHEDULED)
            ->whereBetween('starts_at', [$start, $end]);

        if ($as === 'student') {
            $q->where('student_user_id', $user->id);
        } else {
            $q->where('tutor_user_id', $user->id);
        }

        return $q->get()
            ->map(fn (TutoringSession $s) => $s->starts_at->format('Y-m-d'))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return array{scheduled:int, completed:int, cancelled:int}
     */
    private function tutorWeeklySessionCounts(User $user, int $weekOffset = 0): array
    {
        $tz = config('app.timezone');
        $anchor = now($tz)->copy()->addWeeks($weekOffset);
        $weekStart = $anchor->copy()->startOfWeek(Carbon::SUNDAY)->startOfDay();
        $weekEnd = $anchor->copy()->endOfWeek(Carbon::SATURDAY)->endOfDay();

        $rows = TutoringSession::query()
            ->where('tutor_user_id', $user->id)
            ->whereBetween('starts_at', [$weekStart, $weekEnd])
            ->selectRaw('status, count(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');

        return [
            'scheduled' => (int) ($rows[TutoringSession::STATUS_SCHEDULED] ?? 0),
            'completed' => (int) ($rows[TutoringSession::STATUS_COMPLETED] ?? 0),
            'cancelled' => (int) ($rows[TutoringSession::STATUS_CANCELLED] ?? 0),
        ];
    }

    private function tutorWeeklySessionTotalForWeekOffset(User $user, int $weekOffset): int
    {
        $c = $this->tutorWeeklySessionCounts($user, $weekOffset);

        return $c['scheduled'] + $c['completed'] + $c['cancelled'];
    }

    /**
     * @return array{days: list<array<string, mixed>>, week_label: string, prev_week: string, next_week: string}
     */
    private function tutorScheduleWeek(User $user): array
    {
        $tz = config('app.timezone');
        $anchor = request()->filled('schedule_week')
            ? Carbon::parse(request('schedule_week'), $tz)->timezone($tz)
            : now($tz);

        $weekStart = $anchor->copy()->startOfWeek(Carbon::SUNDAY);
        $rangeEnd = $weekStart->copy()->addDays(6)->endOfDay();

        $dowLetters = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];

        $sessionDates = TutoringSession::query()
            ->where('tutor_user_id', $user->id)
            ->where('status', TutoringSession::STATUS_SCHEDULED)
            ->whereBetween('starts_at', [$weekStart->copy()->startOfDay(), $rangeEnd])
            ->get()
            ->map(fn (TutoringSession $s) => $s->starts_at->timezone($tz)->format('Y-m-d'))
            ->unique();

        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $weekStart->copy()->addDays($i);
            $key = $day->format('Y-m-d');
            $days[] = [
                'dow' => $dowLetters[(int) $day->format('w')],
                'num' => (int) $day->format('j'),
                'date_key' => $key,
                'has_meeting' => $sessionDates->contains($key),
                'is_today' => $day->isToday(),
                'calendar_url' => route('tutor.calendar', ['week' => $key]),
            ];
        }

        $weekLabel = $weekStart->format('M j').' – '.$weekStart->copy()->addDays(6)->format('M j, Y');
        $prevWeek = $weekStart->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $weekStart->copy()->addWeek()->format('Y-m-d');

        return [
            'days' => $days,
            'week_label' => $weekLabel,
            'prev_week' => $prevWeek,
            'next_week' => $nextWeek,
        ];
    }

    private function studentScheduleWeek(User $user): array
    {
        $tz = config('app.timezone');

        $anchor = request()->filled('schedule_week')
            ? Carbon::parse(request('schedule_week'), $tz)->timezone($tz)
            : now($tz);

        $weekStart = $anchor->copy()->startOfWeek(Carbon::SUNDAY);
        $rangeStart = $weekStart->copy()->startOfDay();
        $rangeEnd = $weekStart->copy()->addDays(6)->endOfDay();

        $dowLetters = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];

        $sessionDates = TutoringSession::query()
            ->where('student_user_id', $user->id)
            ->where('status', TutoringSession::STATUS_SCHEDULED)
            ->whereBetween('starts_at', [$rangeStart, $rangeEnd])
            ->get()
            ->map(fn (TutoringSession $session) => $session->starts_at->timezone($tz)->format('Y-m-d'))
            ->unique()
            ->values();

        $days = [];

        for ($i = 0; $i < 7; $i++) {
            $day = $weekStart->copy()->addDays($i);
            $key = $day->format('Y-m-d');

            $days[] = [
                'dow' => $dowLetters[(int) $day->format('w')],
                'num' => (int) $day->format('j'),
                'date_key' => $key,
                'has_meeting' => $sessionDates->contains($key),
                'is_today' => $day->isToday(),
            ];
        }

        return [
            'days' => $days,
            'week_label' => $weekStart->format('M j') . ' – ' . $weekStart->copy()->addDays(6)->format('M j, Y'),
            'prev_week' => $weekStart->copy()->subWeek()->format('Y-m-d'),
            'next_week' => $weekStart->copy()->addWeek()->format('Y-m-d'),
        ];
    }

    /**
     * Personal checklist for chairs and tutors (persisted in `dashboard_todos`).
     *
     * @return array{items: Collection<int, array<string, mixed>>, counts: array{todo:int, in_progress:int, done:int}}
     */
    private function dashboardTodosForUser(User $user): array
    {
        $rows = DashboardTodo::query()
            ->where('user_id', $user->id)
            ->orderByRaw("CASE status WHEN 'todo' THEN 1 WHEN 'in_progress' THEN 2 WHEN 'completed' THEN 3 ELSE 4 END")
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $items = $rows->map(function (DashboardTodo $d) {
            $lane = match ($d->status) {
                DashboardTodo::STATUS_COMPLETED => 'done',
                DashboardTodo::STATUS_IN_PROGRESS => 'in_progress',
                default => 'todo',
            };

            $meta = $d->notes
                ? (string) $d->notes
                : 'Added '.$d->created_at->diffForHumans();

            return [
                'id' => $d->id,
                'lane' => $lane,
                'title' => $d->title,
                'meta' => $meta,
                'priority' => false,
            ];
        });

        $counts = [
            'todo' => $items->where('lane', 'todo')->count(),
            'in_progress' => $items->where('lane', 'in_progress')->count(),
            'done' => $items->where('lane', 'done')->count(),
        ];

        return ['items' => $items->values(), 'counts' => $counts];
    }

    /**
     * Latest chat message from each student to this tutor (workspace thread).
     *
     * @return Collection<int, Message>
     */
    private function latestIncomingWorkspaceMessagesForTutor(User $tutor): Collection
    {
        $ids = DB::table('messages')
            ->selectRaw('max(id) as id')
            ->where('tutor_user_id', $tutor->id)
            ->whereColumn('sender_user_id', 'student_user_id')
            ->where(function ($q) {
                $q->whereNull('message_type')
                    ->orWhere('message_type', '!=', Message::TYPE_SESSION_CANCELLATION);
            })
            ->groupBy('student_user_id')
            ->pluck('id');

        if ($ids->isEmpty()) {
            return collect();
        }

        return Message::query()
            ->whereIn('id', $ids)
            ->with(['student', 'sender'])
            ->get();
    }

    /**
     * Latest chat message from each tutor to this student.
     *
     * @return Collection<int, Message>
     */
    private function latestIncomingWorkspaceMessagesForStudent(User $student): Collection
    {
        $ids = DB::table('messages')
            ->selectRaw('max(id) as id')
            ->where('student_user_id', $student->id)
            ->whereColumn('sender_user_id', 'tutor_user_id')
            ->where(function ($q) {
                $q->whereNull('message_type')
                    ->orWhere('message_type', '!=', Message::TYPE_SESSION_CANCELLATION);
            })
            ->groupBy('tutor_user_id')
            ->pluck('id');

        if ($ids->isEmpty()) {
            return collect();
        }

        return Message::query()
            ->whereIn('id', $ids)
            ->with(['tutor', 'sender'])
            ->get();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function studentActivityFeed(User $user): Collection
    {
        $feed = collect();
        $tz = config('app.timezone');

        $requests = TutoringRequest::query()
            ->with(['tutor', 'course'])
            ->where('student_user_id', $user->id)
            ->latest('updated_at')
            ->limit(18)
            ->get();

        foreach ($requests as $request) {
            $tutor = $request->tutor;
            $tutorName = $tutor?->display_name ?? 'Tutor';
            $courseCode = $request->course?->code ?? $request->course?->course_code ?? 'Course';
            $metaBase = $courseCode.' · '.$request->updated_at->diffForHumans();

            $base = [
                'activity_category' => 'booking_requests',
                'sort' => $request->updated_at->getTimestamp(),
                'type' => 'request',
                'action_url' => route('student.tutoringRequests.index'),
            ];

            switch ($request->status) {
                case TutoringRequest::STATUS_PENDING:
                    $feed->push(array_merge($base, [
                        'actor' => 'You',
                        'student' => 'You',
                        'initials' => $user->profile_initials ?? strtoupper(substr((string) $user->name, 0, 1)),
                        'icon' => 'send',
                        'title' => 'submitted a tutoring request',
                        'meta' => 'Pending with '.$tutorName.' · '.$metaBase,
                        'action_label' => 'View',
                    ]));
                    break;

                case TutoringRequest::STATUS_ACCEPTED:
                    $feed->push(array_merge($base, [
                        'actor' => $tutorName,
                        'student' => $tutorName,
                        'initials' => $tutor?->profile_initials ?? 'T',
                        'icon' => 'calendar-check',
                        'title' => 'accepted your tutoring request',
                        'meta' => $metaBase,
                        'action_label' => 'Open',
                    ]));
                    break;

                case TutoringRequest::STATUS_SCHEDULED:
                    $feed->push(array_merge($base, [
                        'actor' => $tutorName,
                        'student' => $tutorName,
                        'initials' => $tutor?->profile_initials ?? 'T',
                        'icon' => 'calendar-clock',
                        'title' => 'confirmed a scheduled session',
                        'meta' => $metaBase,
                        'action_label' => 'Open',
                    ]));
                    break;

                case TutoringRequest::STATUS_REJECTED:
                    $feed->push(array_merge($base, [
                        'actor' => $tutorName,
                        'student' => $tutorName,
                        'initials' => $tutor?->profile_initials ?? 'T',
                        'icon' => 'calendar-x',
                        'title' => 'declined your tutoring request',
                        'meta' => $metaBase,
                        'action_label' => 'View',
                    ]));
                    break;

                case TutoringRequest::STATUS_CANCELLED:
                    $feed->push(array_merge($base, [
                        'actor' => $tutorName,
                        'student' => $tutorName,
                        'initials' => $tutor?->profile_initials ?? 'T',
                        'icon' => 'ban',
                        'title' => 'tutoring request was cancelled',
                        'meta' => $metaBase,
                        'action_label' => 'View',
                    ]));
                    break;

                default:
                    $feed->push(array_merge($base, [
                        'actor' => $tutorName,
                        'student' => $tutorName,
                        'initials' => $tutor?->profile_initials ?? 'T',
                        'icon' => 'clipboard-list',
                        'title' => 'updated your tutoring request',
                        'meta' => str_replace('_', ' ', (string) $request->status).' · '.$metaBase,
                        'action_label' => 'Open',
                    ]));
            }
        }

        $sessions = TutoringSession::query()
            ->with(['tutor', 'course'])
            ->where('student_user_id', $user->id)
            ->whereIn('status', [
                TutoringSession::STATUS_SCHEDULED,
                TutoringSession::STATUS_COMPLETED,
                TutoringSession::STATUS_CANCELLED,
            ])
            ->orderByDesc('starts_at')
            ->limit(14)
            ->get();

        foreach ($sessions as $session) {
            $tutor = $session->tutor;
            $tutorName = $tutor?->display_name ?? 'Tutor';
            $courseCode = $session->course?->code ?? $session->course?->course_code ?? 'Course';
            $starts = $session->starts_at->copy()->timezone($tz);
            $weekParam = $starts->format('Y-m-d');

            $statusLabel = match ($session->status) {
                TutoringSession::STATUS_SCHEDULED => 'Scheduled',
                TutoringSession::STATUS_COMPLETED => 'Completed',
                TutoringSession::STATUS_CANCELLED => 'Cancelled',
                default => ucfirst(str_replace('_', ' ', (string) $session->status)),
            };

            $feed->push([
                'activity_category' => 'sessions',
                'sort' => $session->starts_at->getTimestamp(),
                'type' => 'session',
                'actor' => $tutorName,
                'student' => $tutorName,
                'initials' => $tutor?->profile_initials ?? 'T',
                'icon' => $session->status === TutoringSession::STATUS_CANCELLED
                    ? 'calendar-off'
                    : ($session->status === TutoringSession::STATUS_COMPLETED ? 'check-circle' : 'calendar-clock'),
                'title' => $statusLabel.' · '.$courseCode,
                'meta' => $starts->format('D, M j · g:i A'),
                'action_url' => route('student.calendar', ['week' => $weekParam]),
                'action_label' => 'Calendar',
            ]);
        }

        foreach ($this->latestIncomingWorkspaceMessagesForStudent($user) as $msg) {
            $tutor = $msg->tutor;
            $sender = $msg->sender;
            $actor = $sender?->display_name ?? $tutor?->display_name ?? 'Tutor';
            $initials = $sender?->profile_initials ?? $tutor?->profile_initials ?? 'T';

            $feed->push([
                'activity_category' => 'messages',
                'sort' => $msg->created_at->getTimestamp(),
                'type' => 'message',
                'actor' => $actor,
                'student' => $actor,
                'initials' => $initials,
                'icon' => 'message-square',
                'title' => 'sent you a message',
                'meta' => $msg->created_at->diffForHumans(),
                'action_url' => route('student.workspace.tutors.chat.show', ['tutor' => $msg->tutor_user_id]),
                'action_label' => 'Chat',
            ]);
        }

        return $feed->sortByDesc('sort')->values()->take(22);
    }

    /**
     * @param  Collection<int, StudentCourseGrade>  $gradeUpdates
     * @param  Collection<int, Message>  $incomingStudentMessages
     * @return Collection<int, array<string, mixed>>
     */
    private function tutorActivityFeed(User $user, Collection $gradeUpdates, Collection $incomingStudentMessages): Collection
    {
        $feed = collect();
        $tz = config('app.timezone');

        foreach ($incomingStudentMessages as $msg) {
            $student = $msg->student;
            $sender = $msg->sender;
            $actor = $sender?->display_name ?? $student?->display_name ?? 'Student';
            $initials = $sender?->profile_initials ?? $student?->profile_initials ?? 'S';

            $feed->push([
                'activity_category' => 'messages',
                'sort' => $msg->created_at->getTimestamp(),
                'type' => 'message',
                'actor' => $actor,
                'student' => $actor,
                'initials' => $initials,
                'icon' => 'message-square',
                'title' => 'sent you a message',
                'meta' => $msg->created_at->diffForHumans(),
                'action_url' => route('tutor.workspace.students.chat.show', ['student' => $msg->student_user_id]),
                'action_label' => 'Chat',
            ]);
        }

        $tutorRequests = TutoringRequest::with(['student', 'course'])
            ->where('tutor_user_id', $user->id)
            ->latest('updated_at')
            ->limit(18)
            ->get();

        foreach ($tutorRequests as $req) {
            $student = $req->student;
            $name = $student?->display_name ?? 'Student';
            $courseCode = $req->course?->code ?? $req->course?->course_code ?? 'Course';
            $metaBase = $courseCode.' · '.$req->updated_at->diffForHumans();

            $base = [
                'activity_category' => 'requests',
                'sort' => $req->updated_at->getTimestamp(),
                'type' => 'request',
                'actor' => $name,
                'student' => $name,
                'initials' => $student?->profile_initials ?? 'S',
                'action_url' => route('tutor.requests.index'),
            ];

            switch ($req->status) {
                case TutoringRequest::STATUS_PENDING:
                    $feed->push(array_merge($base, [
                        'icon' => 'calendar-plus',
                        'title' => 'requested a tutoring session',
                        'meta' => $courseCode
                            .($req->preferred_time ? ' · '.$req->preferred_time : '')
                            .' · '.$req->updated_at->diffForHumans(),
                        'action_label' => 'Review',
                    ]));
                    break;

                case TutoringRequest::STATUS_ACCEPTED:
                    $feed->push(array_merge($base, [
                        'icon' => 'calendar-check',
                        'title' => 'you accepted their tutoring request',
                        'meta' => $metaBase,
                        'action_label' => 'Open',
                    ]));
                    break;

                case TutoringRequest::STATUS_SCHEDULED:
                    $feed->push(array_merge($base, [
                        'icon' => 'calendar-clock',
                        'title' => 'session booking confirmed',
                        'meta' => $metaBase,
                        'action_label' => 'Open',
                    ]));
                    break;

                case TutoringRequest::STATUS_REJECTED:
                    $feed->push(array_merge($base, [
                        'icon' => 'calendar-x',
                        'title' => 'you declined their tutoring request',
                        'meta' => $metaBase,
                        'action_label' => 'View',
                    ]));
                    break;

                case TutoringRequest::STATUS_CANCELLED:
                    $feed->push(array_merge($base, [
                        'icon' => 'ban',
                        'title' => 'tutoring request was cancelled',
                        'meta' => $metaBase,
                        'action_label' => 'View',
                    ]));
                    break;

                default:
                    $feed->push(array_merge($base, [
                        'icon' => 'clipboard-list',
                        'title' => 'request updated',
                        'meta' => str_replace('_', ' ', (string) $req->status).' · '.$metaBase,
                        'action_label' => 'Open',
                    ]));
            }
        }

        foreach ($gradeUpdates as $grade) {
            $student = $grade->student;
            if (! $student) {
                continue;
            }
            $courseCode = $grade->course?->code ?? $grade->course?->course_code ?? 'Course';
            $studentName = $student?->display_name ?? 'Student';
            $feed->push([
                'activity_category' => 'grades',
                'sort' => $grade->updated_at->getTimestamp(),
                'type' => 'grade',
                'actor' => $studentName,
                'student' => $studentName,
                'initials' => $student?->profile_initials ?? 'S',
                'icon' => 'graduation-cap',
                'title' => 'course grade updated',
                'meta' => $courseCode.' · '.$grade->updated_at->diffForHumans(),
                'action_url' => route('tutor.workspace.students.show', [
                    'student' => $student->id,
                    'course' => $grade->course_id,
                ]),
                'action_label' => 'Open',
            ]);
        }

        $sessions = TutoringSession::with(['student', 'course'])
            ->where('tutor_user_id', $user->id)
            ->whereIn('status', [
                TutoringSession::STATUS_SCHEDULED,
                TutoringSession::STATUS_COMPLETED,
                TutoringSession::STATUS_CANCELLED,
            ])
            ->orderByDesc('starts_at')
            ->limit(14)
            ->get();

        foreach ($sessions as $session) {
            $student = $session->student;
            $studentName = $student?->display_name ?? 'Student';
            $courseCode = $session->course?->code ?? $session->course?->course_code ?? 'Course';
            $starts = $session->starts_at->copy()->timezone($tz);
            $weekParam = $starts->format('Y-m-d');

            $statusLabel = match ($session->status) {
                TutoringSession::STATUS_SCHEDULED => 'Scheduled',
                TutoringSession::STATUS_COMPLETED => 'Completed',
                TutoringSession::STATUS_CANCELLED => 'Cancelled',
                default => ucfirst(str_replace('_', ' ', (string) $session->status)),
            };

            $feed->push([
                'activity_category' => 'sessions',
                'sort' => $session->starts_at->getTimestamp(),
                'type' => 'session',
                'actor' => $studentName,
                'student' => $studentName,
                'initials' => $student?->profile_initials ?? 'S',
                'icon' => $session->status === TutoringSession::STATUS_CANCELLED
                    ? 'calendar-off'
                    : ($session->status === TutoringSession::STATUS_COMPLETED ? 'check-circle' : 'calendar-clock'),
                'title' => $statusLabel.' · '.$courseCode,
                'meta' => $starts->format('D, M j · g:i A'),
                'action_url' => route('tutor.calendar', ['week' => $weekParam]),
                'action_label' => 'Calendar',
            ]);
        }

        return $feed->sortByDesc('sort')->values()->take(24);
    }

    private function eligibleTutorOpeningCourseIds(User $student): Collection
    {
        return $student->transcripts()
            ->where(function ($query) {
                $query->where('year', '<', 2026)
                    ->orWhere(function ($query) {
                        $query->where('year', 2026)
                            ->where('sem', '!=', 'Spring');
                    });
            })
            ->pluck('course_id');
    }

    private function studentIncomingRequestUpdatesCount(User $user): int
    {
        $lastSeenAt = $this->studentRequestsLastSeenAt();

        $statusUpdatesCount = (int) TutoringRequest::query()
            ->where('student_user_id', $user->id)
            ->whereIn('status', [
                TutoringRequest::STATUS_ACCEPTED,
                TutoringRequest::STATUS_REJECTED,
                TutoringRequest::STATUS_SCHEDULED,
            ])
            ->where('updated_at', '>', $lastSeenAt)
            ->count();

        $incomingCancellationRequestsCount = (int) Message::query()
            ->where('student_user_id', $user->id)
            ->where('message_type', Message::TYPE_SESSION_CANCELLATION)
            ->where('cancellation_status', Message::CANCELLATION_PENDING)
            ->where('cancellation_requested_by_user_id', '!=', $user->id)
            ->where('created_at', '>', $lastSeenAt)
            ->count();

        return $statusUpdatesCount + $incomingCancellationRequestsCount;
    }

    private function tutorIncomingRequestCount(User $user): int
    {
        $lastSeenAt = $this->tutorRequestsLastSeenAt();

        $incomingRequestsCount = (int) TutoringRequest::query()
            ->where('tutor_user_id', $user->id)
            ->where('student_user_id', '!=', $user->id)
            ->where('status', TutoringRequest::STATUS_PENDING)
            ->where('created_at', '>', $lastSeenAt)
            ->count();
        // Cancellation requests surface via Messages (unread badge) instead of mixing into Requests.
        return $incomingRequestsCount;
    }

    private function studentRequestsLastSeenAt(): CarbonInterface
    {
        return $this->sessionTimestampOrNow('student_requests_last_seen_at');
    }

    private function tutorRequestsLastSeenAt(): CarbonInterface
    {
        return $this->sessionTimestampOrNow('tutor_incoming_requests_last_seen_at');
    }

    private function chairApplicationsLastSeenAt(): CarbonInterface
    {
        return $this->sessionTimestampOrNow('chair_pending_applications_last_seen_at');
    }

    private function studentTutorOpeningsLastSeenAt(): CarbonInterface
    {
        return $this->sessionTimestampOrNow('student_tutor_openings_last_seen_at');
    }

    private function studentEvaluationsLastSeenAt(): CarbonInterface
    {
        return $this->sessionTimestampOrNow('student_pending_evaluations_last_seen_at');
    }

    private function chairComplaintsLastSeenAt(): CarbonInterface
    {
        return $this->sessionTimestampOrNow('chair_complaints_last_seen_at');
    }

    private function sessionTimestampOrNow(string $key): CarbonInterface
    {
        $value = session($key);

        if (is_string($value) && trim($value) !== '') {
            try {
                return Carbon::parse($value);
            } catch (\Throwable) {
            }
        }

        return now();
    }
}
