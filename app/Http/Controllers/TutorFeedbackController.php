<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\TutorEvaluation;
use Illuminate\Support\Facades\Auth;

class TutorFeedbackController extends Controller
{
    public function coursesIndex()
    {
        $tutor = Auth::user();

        if (! $tutor || ! $tutor->isTutor()) {
            abort(403);
        }

        $courses = $tutor->tutoredCourses()
            ->with('department')
            ->withCount([
                'tutorEvaluations as evaluations_count' => function ($q) use ($tutor) {
                    $q->where('tutor_user_id', $tutor->id);
                },
            ])
            ->get();

        if ($courses->isNotEmpty()) {
            $avgByCourseId = TutorEvaluation::query()
                ->where('tutor_user_id', $tutor->id)
                ->whereIn('course_id', $courses->modelKeys())
                ->get()
                ->groupBy('course_id')
                ->map(fn ($rows) => round((float) $rows->avg(fn ($e) => $e->averageRating()), 2));

            $courses->each(function (Course $course) use ($avgByCourseId) {
                $course->setAttribute('average_rating', $avgByCourseId->get($course->id));
            });
        }

        return view('tutor.feedback.courses', compact('courses'));
    }

    public function courseReviews(Course $course)
    {
        $tutor = Auth::user();

        if (! $tutor || ! $tutor->isTutor()) {
            abort(403);
        }

        // ensure tutor teaches this course
        $course = $tutor->tutoredCourses()
            ->where('courses.id', $course->id)
            ->firstOrFail();

        $evaluations = TutorEvaluation::where('course_id', $course->id)
            ->where('tutor_user_id', $tutor->id)
            ->with('student')
            ->latest()
            ->get();

        $studentAverages = $evaluations->groupBy('student_user_id')->map(function ($rows) {
            return round((float) $rows->avg(fn ($e) => $e->averageRating()), 2);
        });

        $overallAverage = $evaluations->isEmpty()
            ? null
            : round((float) $evaluations->avg(fn ($e) => $e->averageRating()), 2);

        return view('tutor.feedback.course-reviews', [
            'course' => $course,
            'evaluations' => $evaluations,
            'totalReviews' => $evaluations->count(),
            'overallAverage' => $overallAverage,
            'studentAverages' => $studentAverages,
        ]);
    }
}
