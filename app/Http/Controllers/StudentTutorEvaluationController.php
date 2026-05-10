<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\TutorEvaluation;
use App\Models\TutoringSession;
use App\Models\User;
use App\Services\GamificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentTutorEvaluationController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        if (! $student) {
            abort(403);
        }

        if (! $student->isStudent()) {
            abort(403, 'Only students can access this page.');
        }

        session(['student_pending_evaluations_last_seen_at' => now()->toDateTimeString()]);

        $items = $this->studentEvaluableTutorCourseRowsQuery($student->id)
            ->leftJoin('tutor_evaluations', function ($join) use ($student) {
                $join->on('tutor_evaluations.course_id', '=', 'tutoring_sessions.course_id')
                    ->on('tutor_evaluations.tutor_user_id', '=', 'tutoring_sessions.tutor_user_id')
                    ->where('tutor_evaluations.student_user_id', '=', $student->id);
            })
            ->select([
                'courses.id as course_id',
                'courses.code as course_code',
                'courses.title as course_title',
                'tutors.id as tutor_id',
                'tutors.name as tutor_name',
                'tutor_evaluations.id as evaluation_id',
            ])
            ->distinct()
            ->orderBy('courses.code')
            ->orderBy('tutors.name')
            ->get();

        $tutorUsers = User::query()
            ->whereIn('id', $items->pluck('tutor_id')->unique()->filter())
            ->get()
            ->keyBy('id');

        return view('student.tutor-evaluations.index', compact('items', 'tutorUsers'));
    }

    public function create(Course $course, User $tutor)
    {
        $student = Auth::user();

        if (! $student) {
            abort(403);
        }

        if (! $student->isStudent()) {
            abort(403, 'Only students can access this page.');
        }

        $pair = $this->findStudentTutorCoursePair($student->id, (int) $course->id, (int) $tutor->id);

        if (! $pair) {
            abort(404);
        }

        $alreadySubmitted = TutorEvaluation::query()
            ->where('student_user_id', $student->id)
            ->where('course_id', $course->id)
            ->where('tutor_user_id', $tutor->id)
            ->exists();

        if ($alreadySubmitted) {
            return redirect()
                ->route('student.tutor-evaluations.index')
                ->with('error', 'You already submitted an evaluation for this tutor in this course.');
        }

        return view('student.tutor-evaluations.form', [
            'course' => $pair->course,
            'tutor' => $tutor,
        ]);
    }

    public function store(Request $request, Course $course, User $tutor)
    {
        $student = Auth::user();

        if (! $student) {
            abort(403);
        }

        if (! $student->isStudent()) {
            abort(403, 'Only students can access this page.');
        }

        $pair = $this->findStudentTutorCoursePair($student->id, (int) $course->id, (int) $tutor->id);

        if (! $pair) {
            abort(404);
        }

        $alreadySubmitted = TutorEvaluation::query()
            ->where('student_user_id', $student->id)
            ->where('course_id', $course->id)
            ->where('tutor_user_id', $tutor->id)
            ->exists();

        if ($alreadySubmitted) {
            return redirect()
                ->route('student.tutor-evaluations.index')
                ->with('error', 'You already submitted an evaluation for this tutor in this course.');
        }

        $validated = $request->validate([
            'knowledge_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'clarity_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'helpfulness_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'communication_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'punctuality_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'method_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'professionalism_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'preparedness_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'satisfaction_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $evaluation = TutorEvaluation::create([
            'student_user_id' => $student->id,
            'tutor_user_id' => $tutor->id,
            'course_id' => $course->id,
            'knowledge_rating' => $validated['knowledge_rating'],
            'clarity_rating' => $validated['clarity_rating'],
            'helpfulness_rating' => $validated['helpfulness_rating'],
            'communication_rating' => $validated['communication_rating'],
            'punctuality_rating' => $validated['punctuality_rating'],
            'method_rating' => $validated['method_rating'],
            'professionalism_rating' => $validated['professionalism_rating'],
            'preparedness_rating' => $validated['preparedness_rating'],
            'satisfaction_rating' => $validated['satisfaction_rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        app(GamificationService::class)->rewardEvaluation($evaluation);

        return redirect()
            ->route('student.tutor-evaluations.index')
            ->with('success', 'Your anonymous evaluation was submitted successfully.');
    }

    private function studentEvaluableTutorCourseRowsQuery(int $studentId)
    {
        return DB::table('tutoring_sessions')
            ->join('courses', 'courses.id', '=', 'tutoring_sessions.course_id')
            ->join('users as tutors', 'tutors.id', '=', 'tutoring_sessions.tutor_user_id')
            ->where('tutoring_sessions.student_user_id', $studentId)
            ->where('tutoring_sessions.status', TutoringSession::STATUS_COMPLETED)
            ->whereNull('tutoring_sessions.no_show_reported_at');
    }

    private function findStudentTutorCoursePair(int $studentId, int $courseId, int $tutorId): ?object
    {
        $pair = $this->studentEvaluableTutorCourseRowsQuery($studentId)
            ->where('tutoring_sessions.course_id', $courseId)
            ->where('tutoring_sessions.tutor_user_id', $tutorId)
            ->select([
                'courses.id as course_id',
                'courses.code as course_code',
                'courses.title as course_title',
                'tutors.id as tutor_id',
                'tutors.name as tutor_name',
                'tutors.last_name as tutor_last_name',
            ])
            ->first();

        if (! $pair) {
            return null;
        }

        return (object) [
            'course' => (object) [
                'id' => $pair->course_id,
                'code' => $pair->course_code,
                'title' => $pair->course_title,
            ],
        ];
    }
}
