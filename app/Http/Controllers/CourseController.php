<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseTutor;
use App\Models\TutoringRequest;
use App\Models\TutorRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * CHAIR: list only courses that belong to the department(s) chaired by the logged-in user.
     */
    public function chairIndex()
    {
        $user = Auth::user();

        // Optional: enforce role=0 as chair
        if (! $user->isChair()) {
            abort(403, 'Only chairpersons can access this page.');
        }

        $courses = Course::query()
            ->with(['department', 'tutorRequest'])
            ->withCount([
                'courseTutors as approved_tutors_count' => function ($q) {
                    $q->whereNotNull('approved_at');
                },
            ])
            ->whereHas('department', function ($q) use ($user) {
                $q->where('chair_user_id', $user->id);
            })
            ->orderBy('code')
            ->get();

        return view('chair.courses.index', compact('courses'));
    }

    /**
     * CHAIR: approved tutors and active student–tutor workspace pairs for a single course.
     */
    public function chairShow(Course $course)
    {
        $user = Auth::user();

        if (! $user->isChair()) {
            abort(403, 'Only chairpersons can access this page.');
        }

        $course->load('department');

        $approvedCourseTutors = CourseTutor::query()
            ->where('course_id', $course->id)
            ->whereNotNull('approved_at')
            ->with(['tutor', 'approvedBy'])
            ->orderBy('approved_at')
            ->get();

        $activeWorkspacePairs = TutoringRequest::query()
            ->where('course_id', $course->id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->with(['student', 'tutor'])
            ->orderBy('created_at')
            ->get()
            ->unique(function ($pair) {
                return $pair->student_user_id . '-' . $pair->tutor_user_id . '-' . $pair->course_id;
            })
            ->values();

        return view('chair.courses.show', compact('course', 'approvedCourseTutors', 'activeWorkspacePairs'));
    }

    /**
     * CHAIR: request tutors for this course (activate).
     * Middleware chair.course guarantees chair owns the course’s department.
     */
    public function requestTutors(Request $request, Course $course)
    {
        TutorRequest::updateOrCreate(
            ['course_id' => $course->id],
            [
                'requested_by_user_id' => Auth::id(),
                'is_active' => true,
            ]
        );

        return redirect()
            ->route('chair.courses.index')
            ->with('success', "Tutor request enabled for {$course->code}.");
    }

    /**
     * CHAIR: stop requesting tutors for this course (deactivate).
     */
    public function stopRequestTutors(Course $course)
    {
        $tutorRequest = TutorRequest::where('course_id', $course->id)->first();

        if ($tutorRequest) {
            $tutorRequest->update([
                'is_active' => false,
            ]);
        }

        return redirect()
            ->route('chair.courses.index')
            ->with('success', "Tutor request disabled for {$course->code}.");
    }
}
