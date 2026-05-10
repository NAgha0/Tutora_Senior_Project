<?php

namespace App\Http\Controllers;

use App\Actions\RequestTutoringSessionCancellation;
use App\Models\CourseTutor;
use App\Models\Message;
use App\Models\TutoringRequest;
use App\Models\TutoringSession;
use App\Services\GamificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TutorTutoringRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        abort_unless($user, 403);

        session(['tutor_incoming_requests_last_seen_at' => now()->toDateTimeString()]);

        $requests = TutoringRequest::query()
            ->with([
                'student',
                'course',
                'tutoringSession.messages' => static function ($q) {
                    $q->where('message_type', Message::TYPE_SESSION_CANCELLATION)
                        ->where('cancellation_status', Message::CANCELLATION_PENDING);
                },
            ])
            ->where('tutor_user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('tutor.requests.index', compact('requests'));
    }

    public function accept(TutoringRequest $tutoringRequest)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        if ((int) $tutoringRequest->tutor_user_id !== (int) $user->id) {
            abort(403);
        }

        if ($tutoringRequest->status !== TutoringRequest::STATUS_PENDING) {
            return back()->withErrors(['tutoring_request' => 'Only pending requests can be accepted.']);
        }

        $courseTutor = CourseTutor::query()
            ->where('course_id', $tutoringRequest->course_id)
            ->where('tutor_user_id', $tutoringRequest->tutor_user_id)
            ->whereNotNull('approved_at')
            ->first();

        if (! $courseTutor || ! $courseTutor->allowsSessionMode((string) $tutoringRequest->session_mode)) {
            return back()->withErrors([
                'tutoring_request' => 'This request’s session type does not match your teaching mode for this course.',
            ]);
        }

        $tutoringRequest->update(['status' => TutoringRequest::STATUS_ACCEPTED]);

        if (! $tutoringRequest->tutoringSession()->exists()) {
            try {
                $startsAt = Carbon::parse($tutoringRequest->preferred_time);
                if ($tutoringRequest->session_mode === TutoringRequest::SESSION_ONLINE) {
                    $meetingLink = $this->makeJitsiMeetingLink();
                } else {
                    $meetingLink = null;
                }
                TutoringSession::create([
                    'tutoring_request_id' => $tutoringRequest->id,
                    'student_user_id' => $tutoringRequest->student_user_id,
                    'tutor_user_id' => $tutoringRequest->tutor_user_id,
                    'course_id' => $tutoringRequest->course_id,
                    'session_mode' => $tutoringRequest->session_mode,
                    'status' => TutoringSession::STATUS_SCHEDULED,
                    'starts_at' => $startsAt,
                    'ends_at' => $startsAt->copy()->addMinutes(30),
                    'meeting_link' => $meetingLink,
                    'location' => null,
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        if (now()->lessThanOrEqualTo($tutoringRequest->created_at->copy()->addHour())) {
            app(GamificationService::class)->rewardQuickResponse($user, $tutoringRequest);
        }

        return back()->with('success', 'Tutoring request accepted.');
    }

    public function reject(TutoringRequest $tutoringRequest)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        if ((int) $tutoringRequest->tutor_user_id !== (int) $user->id) {
            abort(403);
        }

        if ($tutoringRequest->status !== TutoringRequest::STATUS_PENDING) {
            return back()->withErrors(['tutoring_request' => 'Only pending requests can be rejected.']);
        }

        $tutoringRequest->update(['status' => TutoringRequest::STATUS_REJECTED]);

        return back()->with('success', 'Tutoring request rejected.');
    }

    public function cancelAccepted(TutoringRequest $tutoringRequest, RequestTutoringSessionCancellation $action)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        if ((int) $tutoringRequest->tutor_user_id !== (int) $user->id) {
            abort(403);
        }

        return $action->execute($tutoringRequest, $user);
    }

    private function makeJitsiMeetingLink(): string
    {
        return 'https://meet.jit.si/ndu-tutoring-'.Str::ulid();
    }
}
