<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseAnnouncement;
use App\Models\CourseAssignment;
use App\Models\CourseAssignmentSubmission;
use App\Models\CourseMaterial;
use App\Models\StudentCourseGrade;
use App\Models\TutoringRequest;
use App\Models\User;
use App\Services\BadgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentWorkspaceController extends Controller
{
    public function __construct(
        private BadgeService $badges,
    ) {}

    public function coursesIndex()
    {
        $studentId = Auth::id();

        $courseIds = TutoringRequest::query()
            ->where('student_user_id', $studentId)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->distinct()
            ->pluck('course_id');

        $courses = Course::query()
            ->with('department')
            ->whereIn('id', $courseIds)
            ->orderBy('title')
            ->get();

        return view('student.workspace.courses.index', compact('courses'));
    }

    public function courseShow(Course $course)
    {
        $studentId = Auth::id();

        $acceptedRequests = TutoringRequest::query()
            ->where('student_user_id', $studentId)
            ->where('course_id', $course->id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses());

        $hasAccess = (clone $acceptedRequests)->exists();

        if (! $hasAccess) {
            abort(403, 'Unauthorized access');
        }

        $tutorIds = (clone $acceptedRequests)
            ->distinct()
            ->pluck('tutor_user_id');

        $tutorCount = $tutorIds->count();

        $materials = CourseMaterial::query()
            ->where('course_id', $course->id)
            ->whereIn('tutor_user_id', $tutorIds)
            ->where(function ($query) use ($studentId) {
                $query->whereNull('student_user_id')
                    ->orWhere('student_user_id', $studentId);
            })
            ->latest()
            ->get();

        $announcements = CourseAnnouncement::query()
            ->where('course_id', $course->id)
            ->whereIn('tutor_user_id', $tutorIds)
            ->where(function ($query) use ($studentId) {
                $query->whereNull('student_user_id')
                    ->orWhere('student_user_id', $studentId);
            })
            ->latest()
            ->get();

        $assignments = CourseAssignment::query()
            ->where('course_id', $course->id)
            ->whereIn('tutor_user_id', $tutorIds)
            ->where(function ($query) use ($studentId) {
                $query->whereNull('student_user_id')
                    ->orWhere('student_user_id', $studentId);
            })
            ->with(['submissions' => function ($query) use ($studentId) {
                $query->where('student_user_id', $studentId);
            }])
            ->latest()
            ->get();

        $studentCourseGrade = StudentCourseGrade::query()
            ->where('student_user_id', $studentId)
            ->where('course_id', $course->id)
            ->first();

        $finalLetterOptions = StudentCourseGrade::finalLetterGrades();

        return view('student.workspace.courses.show', compact(
            'course',
            'tutorCount',
            'materials',
            'announcements',
            'assignments',
            'studentCourseGrade',
            'finalLetterOptions'
        ));
    }

    public function tutorsIndex()
    {
        $studentId = Auth::id();

        $tutorIds = TutoringRequest::query()
            ->where('student_user_id', $studentId)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->distinct()
            ->pluck('tutor_user_id');

        $tutors = User::query()
            ->whereIn('id', $tutorIds)
            ->orderBy('name')
            ->get();

        return view('student.workspace.tutors.index', compact('tutors'));
    }

    public function tutorShow(User $tutor)
    {
        $studentId = Auth::id();

        $courseIds = TutoringRequest::query()
            ->where('student_user_id', $studentId)
            ->where('tutor_user_id', $tutor->id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->distinct()
            ->pluck('course_id');

        if ($courseIds->isEmpty()) {
            abort(403, 'Unauthorized access');
        }

        $tutor->loadMissing(['tutorProfile.equippedProfileFrame']);

        $courses = Course::query()
            ->with('department')
            ->whereIn('id', $courseIds)
            ->orderBy('title')
            ->get();

        $equippedAvatarFrameClass = $tutor->tutorProfile?->equippedProfileFrame?->avatar_wrapper_class;

        $badgePreview = $this->badges->buildProfilePreview($tutor);
        $profileBadges = $badgePreview['items'];

        return view('student.workspace.tutors.show', compact(
            'tutor',
            'courses',
            'equippedAvatarFrameClass',
            'profileBadges',
        ));
    }

    public function submitAssignment(Request $request, CourseAssignment $assignment)
    {
        $studentId = Auth::id();

        $this->assertStudentCanAccessAssignment($assignment);

        $alreadySubmitted = CourseAssignmentSubmission::query()
            ->where('course_assignment_id', $assignment->id)
            ->where('student_user_id', $studentId)
            ->exists();

        if ($alreadySubmitted) {
            return redirect()
                ->route('student.workspace.courses.show', $assignment->course_id)
                ->withErrors([
                    'assignment' => 'You have already submitted this assignment. Further submissions or edits are not allowed.',
                ]);
        }

        $validated = $request->validate([
            'submission_text' => ['nullable', 'string', 'max:65535'],
            'attachment' => ['nullable', 'file', 'max:15360'],
        ]);

        $normalizedText = isset($validated['submission_text'])
            ? trim($validated['submission_text'])
            : '';
        $storedText = $normalizedText === '' ? null : $normalizedText;

        $hasNewFile = $request->hasFile('attachment');

        if ($storedText === null && ! $hasNewFile) {
            return redirect()
                ->route('student.workspace.courses.show', $assignment->course_id)
                ->withErrors(['assignment' => 'Add your answer as text, attach a file, or both.'])
                ->withInput();
        }

        $attachmentPath = null;
        $attachmentName = null;

        if ($hasNewFile) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('course-content/assignment-submissions', 'public');
            $attachmentName = $file->getClientOriginalName();
        }

        CourseAssignmentSubmission::query()->create([
            'course_assignment_id' => $assignment->id,
            'student_user_id' => $studentId,
            'status' => CourseAssignmentSubmission::STATUS_SUBMITTED,
            'submitted_at' => now(),
            'submission_text' => $storedText,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
        ]);

        return redirect()
            ->route('student.workspace.courses.show', $assignment->course_id)
            ->with('success', 'Your submission was received.');
    }

    private function assertStudentCanAccessAssignment(CourseAssignment $assignment): void
    {
        $studentId = Auth::id();

        $acceptedRequests = TutoringRequest::query()
            ->where('student_user_id', $studentId)
            ->where('course_id', $assignment->course_id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses());

        if (! $acceptedRequests->exists()) {
            abort(403);
        }

        $tutorIds = $acceptedRequests->distinct()->pluck('tutor_user_id');

        if (! $tutorIds->contains($assignment->tutor_user_id)) {
            abort(403);
        }

        if (
            $assignment->student_user_id !== null
            && (int) $assignment->student_user_id !== (int) $studentId
        ) {
            abort(403);
        }
    }
}
