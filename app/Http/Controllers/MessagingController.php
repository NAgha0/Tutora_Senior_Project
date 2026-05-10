<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\TutoringRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MessagingController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        abort_unless($user && ($user->isStudent() || $user->isTutor()), 403);
        $isStudent = $this->isStudentMessagingContext($request, $user);

        $conversations = $this->conversationListQuery($request->string('q')->toString(), $isStudent)->get();
        $selectedConversation = $conversations->first();
        $messages = collect();

        if ($selectedConversation) {
            $this->markAsRead($selectedConversation, (int) $user->id);
            $messages = $selectedConversation->messages()
                ->with(['sender', 'tutoringSession'])
                ->orderBy('created_at')
                ->get();
        }

        return view('messages.index', [
            'conversations' => $conversations,
            'selectedConversation' => $selectedConversation,
            'messages' => $messages,
            'searchQuery' => $request->string('q')->toString(),
            'messagingRole' => $isStudent ? 'student' : 'tutor',
        ]);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $user = Auth::user();
        abort_unless($user && ($user->isStudent() || $user->isTutor()), 403);
        $isStudent = $this->isStudentMessagingContext($request, $user);
        $this->authorizeConversation($conversation, (int) $user->id, $isStudent);

        $conversations = $this->conversationListQuery($request->string('q')->toString(), $isStudent)->get();
        $this->markAsRead($conversation, (int) $user->id);
        $conversation->refresh();

        $messages = $conversation->messages()
            ->with(['sender', 'tutoringSession'])
            ->orderBy('created_at')
            ->get();

        return view('messages.index', [
            'conversations' => $conversations,
            'selectedConversation' => $conversation,
            'messages' => $messages,
            'searchQuery' => $request->string('q')->toString(),
            'messagingRole' => $isStudent ? 'student' : 'tutor',
        ]);
    }

    public function store(Request $request, Conversation $conversation): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user && ($user->isStudent() || $user->isTutor()), 403);
        $isStudent = $this->isStudentMessagingContext($request, $user);
        $this->authorizeConversation($conversation, (int) $user->id, $isStudent);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'course_id' => $conversation->course_id ?: $this->fallbackCourseId($conversation),
            'tutor_user_id' => $conversation->tutor_user_id,
            'student_user_id' => $conversation->student_user_id,
            'sender_user_id' => $user->id,
            'body' => $validated['body'],
            'read_at' => now(),
        ]);

        $conversation->forceFill(['last_message_at' => now()])->save();

        $query = $request->filled('q') ? ['q' => $request->string('q')->toString()] : [];
        $query['role'] = $isStudent ? 'student' : 'tutor';

        return redirect()
            ->route('messages.show', array_merge(['conversation' => $conversation], $query))
            ->with('success', 'Message sent.');
    }

    private function conversationListQuery(?string $search = null, bool $isStudent = true)
    {
        $user = Auth::user();

        $query = Conversation::query()
            ->with([
                'course:id,code,title',
                'student:id,name,last_name',
                'tutor:id,name,last_name',
                'latestMessage' => function ($builder) {
                    $builder->select([
                        'messages.id',
                        'messages.conversation_id',
                        'messages.body',
                        'messages.created_at',
                    ]);
                },
            ])
            ->withCount([
                'messages as unread_count' => function ($builder) use ($user) {
                    $builder->whereNull('read_at')
                        ->where('sender_user_id', '!=', $user->id);
                },
            ])
            ->where(function ($builder) use ($user, $isStudent) {
                if ($isStudent) {
                    $builder->where('student_user_id', $user->id);
                } else {
                    $builder->where('tutor_user_id', $user->id);
                }
            })
            // Show threads for active bookings and for cancelled ones so history (e.g. cancellation messages) stays visible.
            ->whereExists(function ($exists) {
                $exists->selectRaw('1')
                    ->from('tutoring_requests')
                    ->whereColumn('tutoring_requests.student_user_id', 'conversations.student_user_id')
                    ->whereColumn('tutoring_requests.tutor_user_id', 'conversations.tutor_user_id')
                    ->whereColumn('tutoring_requests.course_id', 'conversations.course_id')
                    ->whereIn('tutoring_requests.status', TutoringRequest::chatThreadStatuses());
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at');

        if ($search) {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like, $isStudent) {
                $related = $isStudent ? 'tutor' : 'student';

                $builder->whereHas($related, function ($userQuery) use ($like) {
                    $userQuery->where('name', 'like', $like)
                        ->orWhere('last_name', 'like', $like);
                })->orWhereHas('course', function ($courseQuery) use ($like) {
                    $courseQuery->where('code', 'like', $like)
                        ->orWhere('title', 'like', $like);
                });
            });
        }

        return $query;
    }

    private function isStudentMessagingContext(Request $request, $user): bool
    {
        $requestedRole = $request->string('role')->toString();

        if ($requestedRole === 'tutor' && $user->isTutor()) {
            return false;
        }

        if ($requestedRole === 'student' && $user->isStudent()) {
            return true;
        }

        if ($user->isTutor()) {
            return false;
        }

        return true;
    }

    private function authorizeConversation(Conversation $conversation, int $userId, bool $isStudent): void
    {
        if ($isStudent) {
            abort_unless($conversation->student_user_id === $userId, 403);
        } else {
            abort_unless($conversation->tutor_user_id === $userId, 403);
        }

        // Allow inbox access whenever there is (or was) a messaging-eligible request, including cancelled,
        // so users can still open the thread after a session is cancelled.
        $hasThreadAccess = TutoringRequest::query()
            ->where('student_user_id', $conversation->student_user_id)
            ->where('tutor_user_id', $conversation->tutor_user_id)
            ->when(
                $conversation->course_id,
                fn ($q) => $q->where('course_id', $conversation->course_id)
            )
            ->whereIn('status', TutoringRequest::chatThreadStatuses())
            ->exists();

        abort_unless($hasThreadAccess, 403);
    }

    private function markAsRead(Conversation $conversation, int $userId): void
    {
        $conversation->messages()
            ->whereNull('read_at')
            ->where('sender_user_id', '!=', $userId)
            ->update(['read_at' => now()]);
    }

    private function fallbackCourseId(Conversation $conversation): int
    {
        if ($conversation->course_id) {
            return (int) $conversation->course_id;
        }

        $row = TutoringRequest::query()
            ->where('student_user_id', $conversation->student_user_id)
            ->where('tutor_user_id', $conversation->tutor_user_id)
            ->whereIn('status', TutoringRequest::chatThreadStatuses())
            ->orderBy('course_id')
            ->first(['course_id']);

        abort_if(! $row || ! $row->course_id, 422, 'Unable to determine the course for this conversation.');

        return (int) $row->course_id;
    }
}
