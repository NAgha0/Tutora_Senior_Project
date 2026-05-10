<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseAnnouncement;
use App\Models\CourseTutor;
use App\Models\CourseAssignment;
use App\Models\CourseAssignmentSubmission;
use App\Models\CourseMaterial;
use App\Models\StudentCourseGrade;
use App\Models\TutoringRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TutorWorkspaceController extends Controller
{
    public function coursesIndex()
    {
        $tutorId = Auth::id();

        $courseTutorByCourseId = CourseTutor::query()
            ->where('tutor_user_id', $tutorId)
            ->whereNotNull('approved_at')
            ->get()
            ->keyBy('course_id');

        $courseIds = $courseTutorByCourseId->keys();

        $requestsForStudents = TutoringRequest::query()
            ->where('tutor_user_id', $tutorId)
            ->whereIn('course_id', $courseIds)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->with(['student' => function ($query) {
                $query->select('users.id', 'users.name', 'users.last_name', 'users.email');
            }])
            ->get(['course_id', 'student_user_id']);

        $studentsByCourseId = $requestsForStudents
            ->groupBy('course_id')
            ->map(function ($rows) {
                return $rows->unique('student_user_id')->map->student->filter()->values();
            });

        $courses = Course::query()
            ->with('department')
            ->whereIn('id', $courseIds)
            ->orderBy('title')
            ->get();

        return view('tutor.workspace.courses.index', compact(
            'courses',
            'studentsByCourseId',
            'courseTutorByCourseId'
        ));
    }

    public function courseShow(Course $course)
    {
        $tutorId = Auth::id();

        $acceptedRequests = TutoringRequest::query()
            ->where('tutor_user_id', $tutorId)
            ->where('course_id', $course->id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses());

        $hasAccess = (clone $acceptedRequests)->exists();

        if (!$hasAccess) {
            abort(403, 'Unauthorized access');
        }

        $studentIds = (clone $acceptedRequests)
            ->distinct()
            ->pluck('student_user_id');

        $studentCount = $studentIds->count();

        return view('tutor.workspace.courses.show', compact(
            'course',
            'studentCount'
        ));
    }

    public function studentsIndex()
    {
        $tutorId = Auth::id();

        $studentIds = TutoringRequest::query()
            ->where('tutor_user_id', $tutorId)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->distinct()
            ->pluck('student_user_id');

        $coursesByStudentId = TutoringRequest::query()
            ->where('tutor_user_id', $tutorId)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->with(['course' => static function ($query) {
                $query->with('department');
            }])
            ->get()
            ->groupBy('student_user_id')
            ->map(static function ($rows) {
                // Oldest link first in DOM → newest pill on the right (flex-end); newer links push older pills left
                return $rows->groupBy('course_id')
                    ->map(static function ($group) {
                        return [
                            'course' => $group->first()->course,
                            'linked_at' => $group->max('updated_at') ?? $group->max('created_at'),
                        ];
                    })
                    ->values()
                    ->sort(static function (array $a, array $b) {
                        $cmp = $a['linked_at'] <=> $b['linked_at'];
                        if ($cmp !== 0) {
                            return $cmp;
                        }

                        return ($a['course']->id ?? 0) <=> ($b['course']->id ?? 0);
                    })
                    ->pluck('course')
                    ->filter()
                    ->values();
            });

        $students = User::query()
            ->with('major')
            ->whereIn('id', $studentIds)
            ->orderBy('name')
            ->get();

        return view('tutor.workspace.students.index', compact('students', 'coursesByStudentId'));
    }

    public function studentShow(User $student, ?Course $course = null)
    {
        $tutorId = Auth::id();

        $acceptedRequests = TutoringRequest::query()
            ->where('tutor_user_id', $tutorId)
            ->where('student_user_id', $student->id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses());

        $hasAccess = (clone $acceptedRequests)->exists();

        if (!$hasAccess) {
            abort(403, 'Unauthorized access');
        }

        $courseIds = (clone $acceptedRequests)
            ->distinct()
            ->pluck('course_id');

        $courses = Course::query()
            ->with('department')
            ->whereIn('id', $courseIds)
            ->orderBy('title')
            ->get();

        $selectedCourse = null;
        $materials = collect();
        $announcements = collect();
        $assignments = collect();
        $studentCourseGrade = null;

        if ($course) {
            $selectedCourse = $courses->firstWhere('id', $course->id);

            if (!$selectedCourse) {
                abort(403, 'Unauthorized access');
            }

            $studentCourseGrade = StudentCourseGrade::query()
                ->where('student_user_id', $student->id)
                ->where('course_id', $selectedCourse->id)
                ->first();

            if ($studentCourseGrade) {
                $this->authorize('view', $studentCourseGrade);
            }

            $materials = CourseMaterial::query()
                ->where('course_id', $selectedCourse->id)
                ->where('tutor_user_id', $tutorId)
                ->where('student_user_id', $student->id)
                ->latest()
                ->get();

            $announcements = CourseAnnouncement::query()
                ->where('course_id', $selectedCourse->id)
                ->where('tutor_user_id', $tutorId)
                ->where('student_user_id', $student->id)
                ->latest()
                ->get();

            $assignments = CourseAssignment::query()
                ->where('course_id', $selectedCourse->id)
                ->where('tutor_user_id', $tutorId)
                ->where(function ($query) use ($student) {
                    $query->whereNull('student_user_id')
                        ->orWhere('student_user_id', $student->id);
                })
                ->with(['submissions' => function ($query) use ($student) {
                    $query->where('student_user_id', $student->id);
                }])
                ->latest()
                ->get();
        }

        return view('tutor.workspace.students.show', compact(
            'student',
            'selectedCourse',
            'materials',
            'announcements',
            'assignments',
            'studentCourseGrade'
        ));
    }

    public function updateSubmissionReview(Request $request, User $student, Course $course, CourseAssignmentSubmission $submission)
    {
        $this->authorizeTutorStudentCourse($student, $course);

        $submission->loadMissing('courseAssignment');

        $assignment = $submission->courseAssignment;

        if (! $assignment) {
            abort(404);
        }

        $this->assertTutorOwnsAssignmentForStudentContext($student, $course, $assignment);

        if ((int) $submission->student_user_id !== (int) $student->id) {
            abort(403);
        }

        $maxScore = $assignment->marks !== null
            ? (float) $assignment->marks
            : 999999.99;

        $request->merge([
            'score' => $request->filled('score') ? $request->input('score') : null,
        ]);

        $validated = $request->validate([
            'feedback' => ['nullable', 'string', 'max:65535'],
            'score' => ['nullable', 'numeric', 'min:0', 'max:'.$maxScore],
        ]);

        $feedback = isset($validated['feedback'])
            ? trim($validated['feedback'])
            : '';
        $feedbackStored = $feedback === '' ? null : $feedback;

        $score = $validated['score'] ?? null;

        $submission->fill([
            'feedback' => $feedbackStored,
            'score' => $score,
            'status' => CourseAssignmentSubmission::STATUS_GRADED,
            'reviewed_at' => now(),
            'reviewed_by_user_id' => Auth::id(),
        ]);
        $submission->save();

        return redirect()
            ->route('tutor.workspace.students.show', [$student, $course])
            ->with('success', 'Review saved.');
    }

    private function authorizeTutorStudentCourse(User $student, Course $course): void
    {
        $tutorId = Auth::id();

        $hasAccess = TutoringRequest::query()
            ->where('tutor_user_id', $tutorId)
            ->where('student_user_id', $student->id)
            ->where('course_id', $course->id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->exists();

        if (! $hasAccess) {
            abort(403, 'Unauthorized access');
        }
    }

    private function assertTutorOwnsAssignmentForStudentContext(User $student, Course $course, CourseAssignment $assignment): void
    {
        if ((int) $assignment->course_id !== (int) $course->id) {
            abort(403);
        }

        if ((int) $assignment->tutor_user_id !== (int) Auth::id()) {
            abort(403);
        }

        if (
            $assignment->student_user_id !== null
            && (int) $assignment->student_user_id !== (int) $student->id
        ) {
            abort(403);
        }
    }
}