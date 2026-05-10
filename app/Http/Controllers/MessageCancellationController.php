<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\TutoringRequest;
use App\Models\TutoringSession;
use App\Models\User;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageCancellationController extends Controller
{
    public function accept(Request $request, Message $message): RedirectResponse
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }

        $this->assertCanRespond($message, $user->id);

        if (
            $message->message_type !== Message::TYPE_SESSION_CANCELLATION
            || $message->cancellation_status !== Message::CANCELLATION_PENDING
        ) {
            abort(404);
        }

        $session = $message->tutoringSession;
        if (! $session) {
            abort(404);
        }

        if ($session->status !== TutoringSession::STATUS_SCHEDULED) {
            return redirect()->back()->withErrors([
                'cancellation' => 'This session is no longer scheduled.',
            ]);
        }

        DB::transaction(function () use ($message, $session) {
            $session->update(['status' => TutoringSession::STATUS_CANCELLED]);

            $req = $session->tutoringRequest;
            if ($req) {
                $req->update(['status' => TutoringRequest::STATUS_CANCELLED]);
            }

            $message->update(['cancellation_status' => Message::CANCELLATION_CONFIRMED]);
        });

        $tutorInitiated = (int) $message->cancellation_requested_by_user_id === (int) $session->tutor_user_id;
        if ($tutorInitiated) {
            app(GamificationService::class)->penalizeCancellation(
                User::query()->findOrFail($session->tutor_user_id),
                $session
            );
        }

        return redirect()->back()->with('success', 'Session cancelled.');
    }

    public function dismiss(Request $request, Message $message): RedirectResponse
    {
        $user = $request->user();
        if (! $user) {
            abort(403);
        }

        $this->assertCanRespond($message, $user->id);

        if (
            $message->message_type !== Message::TYPE_SESSION_CANCELLATION
            || $message->cancellation_status !== Message::CANCELLATION_PENDING
        ) {
            abort(404);
        }

        $session = $message->tutoringSession;
        if (! $session) {
            abort(404);
        }

        $message->update(['cancellation_status' => Message::CANCELLATION_DISMISSED]);

        return redirect()->back()->with('success', 'Cancellation dismissed. Session remains scheduled.');
    }

    private function assertCanRespond(Message $message, int $userId): void
    {
        $onThread = (int) $message->student_user_id === $userId || (int) $message->tutor_user_id === $userId;
        if (! $onThread) {
            abort(403);
        }

        $requesterId = $message->cancellation_requested_by_user_id;
        if ($requesterId === null || (int) $requesterId === $userId) {
            abort(403);
        }
    }
}
