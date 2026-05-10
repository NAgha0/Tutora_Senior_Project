<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\TutoringRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class WorkspaceMessageController extends Controller
{
    /**
     * One conversation per student–tutor pair (all shared courses share the same thread).
     */
    public function studentShow(User $tutor)
    {
        $student = Auth::user();

        if (!$student || !$student->isStudent()) {
            abort(403);
        }

        $this->ensureStudentCanAccessPairChat($student->id, $tutor->id);

        $sharedCourses = $this->sharedCoursesForChatPair($student->id, $tutor->id);

        $messages = Message::query()
            ->with([
                'sender',
                'tutoringSession.course',
                'tutoringSession.student',
                'tutoringSession.tutor',
            ])
            ->where('student_user_id', $student->id)
            ->where('tutor_user_id', $tutor->id)
            ->orderBy('created_at')
            ->get();

        Message::query()
            ->where('student_user_id', $student->id)
            ->where('tutor_user_id', $tutor->id)
            ->where('sender_user_id', '!=', $student->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('chat.show', $this->chatViewData(
            student: $student,
            tutor: $tutor,
            messages: $messages,
            sharedCourses: $sharedCourses,
            storeRoute: route('student.workspace.tutors.chat.store', $tutor),
            backRoute: route('student.workspace.tutors.index'),
            pageTitle: 'Chat with Tutor',
            calendarModalCounterpartyLabel: 'Tutor',
        ));
    }

    /**
     * @deprecated Old course-scoped URLs redirect to the unified thread.
     */
    public function legacyStudentChatRedirect(User $tutor, Course $course)
    {
        $student = Auth::user();

        if (!$student || !$student->isStudent()) {
            abort(403);
        }

        $this->ensureStudentCanAccessPairChat($student->id, $tutor->id);

        return redirect()->route('student.workspace.tutors.chat.show', $tutor);
    }

    public function studentStore(Request $request, User $tutor)
    {
        $student = Auth::user();

        if (!$student || !$student->isStudent()) {
            abort(403);
        }

        $this->ensureStudentCanAccessPairChat($student->id, $tutor->id);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $courseId = $this->defaultMessageCourseIdForPair($student->id, $tutor->id);
        if ($courseId === null) {
            abort(403, 'You are not allowed to access this chat.');
        }

        $conversation = $this->firstOrCreateConversation($student->id, $tutor->id, $courseId);

        Message::create([
            'conversation_id' => $conversation->id,
            'course_id' => $courseId,
            'tutor_user_id' => $tutor->id,
            'student_user_id' => $student->id,
            'sender_user_id' => $student->id,
            'body' => $validated['body'],
            'read_at' => now(),
        ]);

        $conversation->forceFill(['last_message_at' => now()])->save();

        return redirect()->route('student.workspace.tutors.chat.show', $tutor);
    }

    public function tutorShow(User $student)
    {
        $tutor = Auth::user();

        if (!$tutor) {
            abort(403);
        }

        $this->ensureTutorCanAccessPairChat($student->id, $tutor->id);

        $sharedCourses = $this->sharedCoursesForChatPair($student->id, $tutor->id);

        $messages = Message::query()
            ->with([
                'sender',
                'tutoringSession.course',
                'tutoringSession.student',
                'tutoringSession.tutor',
            ])
            ->where('student_user_id', $student->id)
            ->where('tutor_user_id', $tutor->id)
            ->orderBy('created_at')
            ->get();

        Message::query()
            ->where('student_user_id', $student->id)
            ->where('tutor_user_id', $tutor->id)
            ->where('sender_user_id', '!=', $tutor->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('chat.show', $this->chatViewData(
            student: $student,
            tutor: $tutor,
            messages: $messages,
            sharedCourses: $sharedCourses,
            storeRoute: route('tutor.workspace.students.chat.store', $student),
            backRoute: route('tutor.workspace.students.show', $student),
            pageTitle: 'Chat with Student',
            calendarModalCounterpartyLabel: 'Student',
        ));
    }

    /**
     * @deprecated Old course-scoped URLs redirect to the unified thread.
     */
    public function legacyTutorChatRedirect(User $student, Course $course)
    {
        $tutor = Auth::user();

        if (!$tutor) {
            abort(403);
        }

        $this->ensureTutorCanAccessPairChat($student->id, $tutor->id);

        return redirect()->route('tutor.workspace.students.chat.show', $student);
    }

    public function tutorStore(Request $request, User $student)
    {
        $tutor = Auth::user();

        if (!$tutor) {
            abort(403);
        }

        $this->ensureTutorCanAccessPairChat($student->id, $tutor->id);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $courseId = $this->defaultMessageCourseIdForPair($student->id, $tutor->id);
        if ($courseId === null) {
            abort(403, 'You are not allowed to access this chat.');
        }

        $conversation = $this->firstOrCreateConversation($student->id, $tutor->id, $courseId);

        Message::create([
            'conversation_id' => $conversation->id,
            'course_id' => $courseId,
            'tutor_user_id' => $tutor->id,
            'student_user_id' => $student->id,
            'sender_user_id' => $tutor->id,
            'body' => $validated['body'],
            'read_at' => now(),
        ]);

        $conversation->forceFill(['last_message_at' => now()])->save();

        return redirect()->route('tutor.workspace.students.chat.show', $student);
    }

    /**
     * @return array<string, mixed>
     */
    protected function chatViewData(
        User $student,
        User $tutor,
        Collection $messages,
        Collection $sharedCourses,
        string $storeRoute,
        string $backRoute,
        string $pageTitle,
        string $calendarModalCounterpartyLabel,
    ): array {
        $counterpartName = $calendarModalCounterpartyLabel === 'Tutor'
            ? $tutor->name
            : $student->name;

        return [
            'student' => $student,
            'tutor' => $tutor,
            'messages' => $messages,
            'sharedCourses' => $sharedCourses,
            'storeRoute' => $storeRoute,
            'backRoute' => $backRoute,
            'pageTitle' => $pageTitle,
            'subtitle' => $counterpartName.' · one conversation for all courses together',
            'calendarSessionEditable' => false,
            'calendarSessionUpdateBase' => '',
            'calendarModalCounterpartyLabel' => $calendarModalCounterpartyLabel,
        ];
    }

    protected function ensureStudentCanAccessPairChat(int $studentId, int $tutorId): void
    {
        $exists = TutoringRequest::query()
            ->where('student_user_id', $studentId)
            ->where('tutor_user_id', $tutorId)
            // Do not allow chat once all sessions are cancelled (no active workspace pairing).
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->exists();

        if (!$exists) {
            abort(403, 'You are not allowed to access this chat.');
        }
    }

    protected function ensureTutorCanAccessPairChat(int $studentId, int $tutorId): void
    {
        if ((int) Auth::id() !== $tutorId) {
            abort(403);
        }

        $exists = TutoringRequest::query()
            ->where('student_user_id', $studentId)
            ->where('tutor_user_id', $tutorId)
            // Do not allow chat once all sessions are cancelled (no active workspace pairing).
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->exists();

        if (!$exists) {
            abort(403, 'You are not allowed to access this chat.');
        }
    }

    protected function sharedCoursesForChatPair(int $studentId, int $tutorId): Collection
    {
        return Course::query()
            ->select('courses.*')
            ->join('tutoring_requests', 'tutoring_requests.course_id', '=', 'courses.id')
            ->where('tutoring_requests.student_user_id', $studentId)
            ->where('tutoring_requests.tutor_user_id', $tutorId)
            ->whereIn('tutoring_requests.status', TutoringRequest::workspaceThreadStatuses())
            ->with('department')
            ->distinct()
            ->orderBy('courses.title')
            ->get();
    }

    protected function defaultMessageCourseIdForPair(int $studentId, int $tutorId): ?int
    {
        $row = TutoringRequest::query()
            ->where('student_user_id', $studentId)
            ->where('tutor_user_id', $tutorId)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->orderBy('course_id')
            ->first(['course_id']);

        return $row ? (int) $row->course_id : null;
    }

    protected function firstOrCreateConversation(int $studentId, int $tutorId, ?int $courseId): Conversation
    {
        $query = Conversation::query()
            ->where('student_user_id', $studentId)
            ->where('tutor_user_id', $tutorId);

        if ($courseId === null) {
            $query->whereNull('course_id');
        } else {
            $query->where('course_id', $courseId);
        }

        $existing = $query->first();
        if ($existing) {
            return $existing;
        }

        return Conversation::create([
            'student_user_id' => $studentId,
            'tutor_user_id' => $tutorId,
            'course_id' => $courseId,
            'last_message_at' => now(),
        ]);
    }
}
