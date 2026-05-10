<?php

namespace App\Actions;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\TutoringRequest;
use App\Models\TutoringSession;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class RequestTutoringSessionCancellation
{
    public function execute(TutoringRequest $tutoringRequest, User $requester): RedirectResponse
    {
        $isStudent = (int) $tutoringRequest->student_user_id === (int) $requester->id;
        $isTutor = (int) $tutoringRequest->tutor_user_id === (int) $requester->id;

        if (!$isStudent && !$isTutor) {
            abort(403);
        }

        if ($tutoringRequest->status !== TutoringRequest::STATUS_ACCEPTED) {
            return back()->withErrors(['tutoring_request' => 'Only accepted sessions can have a cancellation requested.']);
        }

        $session = $tutoringRequest->tutoringSession;
        if (!$session || $session->status !== TutoringSession::STATUS_SCHEDULED) {
            return back()->withErrors(['tutoring_request' => 'This session cannot be cancelled.']);
        }

        $pendingMessage = Message::query()
            ->where('tutoring_session_id', $session->id)
            ->where('message_type', Message::TYPE_SESSION_CANCELLATION)
            ->where('cancellation_status', Message::CANCELLATION_PENDING)
            ->exists();

        if ($pendingMessage) {
            return back()->withErrors(['tutoring_request' => 'A cancellation is already pending for this session.']);
        }

        $conversation = DB::transaction(function () use ($tutoringRequest, $session, $requester) {
            $conversation = Conversation::query()->firstOrCreate(
                [
                    'tutor_user_id' => $tutoringRequest->tutor_user_id,
                    'student_user_id' => $tutoringRequest->student_user_id,
                    'course_id' => $tutoringRequest->course_id,
                ],
                [
                    'last_message_at' => now(),
                ]
            );

            Message::create([
                'conversation_id' => $conversation->id,
                'course_id' => $tutoringRequest->course_id,
                'tutor_user_id' => $tutoringRequest->tutor_user_id,
                'student_user_id' => $tutoringRequest->student_user_id,
                'sender_user_id' => $requester->id,
                'body' => 'Session cancellation requested',
                // Leave unread so the other party gets a Messages badge.
                // (Sender won't count it as unread because unread queries exclude sender_user_id = self.)
                'read_at' => null,
                'message_type' => Message::TYPE_SESSION_CANCELLATION,
                'tutoring_session_id' => $session->id,
                'cancellation_status' => Message::CANCELLATION_PENDING,
                'cancellation_requested_by_user_id' => $requester->id,
            ]);

            $conversation->forceFill(['last_message_at' => now()])->save();

            return $conversation;
        });

        $messagingRole = $isStudent ? 'student' : 'tutor';

        return redirect()
            ->route('messages.show', [
                'conversation' => $conversation,
                'role' => $messagingRole,
            ])
            ->with('success', 'Cancellation requested.');
    }
}
