<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUpdateStudentCourseGradeRequest;
use App\Models\Course;
use App\Models\StudentCourseGrade;
use App\Models\TutoringRequest;
use App\Models\User;
use App\Notifications\StudentCourseGradesUpdatedNotification;
use App\Services\StudentGradeTrackingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class StudentCourseGradeController extends Controller
{
    public function update(
        StoreUpdateStudentCourseGradeRequest $request,
        Course $course,
        StudentGradeTrackingService $gradeService,
    ): RedirectResponse {
        $user = Auth::user();
        assert($user instanceof User);

        $grade = StudentCourseGrade::query()->firstOrNew([
            'student_user_id' => $user->id,
            'course_id' => $course->id,
        ]);

        $this->authorize('update', $grade);

        $validated = $request->validated();

        $grade->fill([
            'exam_1_score' => $this->nullableNumeric($validated['exam_1_score'] ?? null),
            'exam_2_score' => $this->nullableNumeric($validated['exam_2_score'] ?? null),
            'midterm_score' => $this->nullableNumeric($validated['midterm_score'] ?? null),
            'final_letter_grade' => $this->nullableString($validated['final_letter_grade'] ?? null),
        ]);

        $gradeService->applyDerivedFields($grade);
        $grade->save();

        $tutorIds = TutoringRequest::query()
            ->where('student_user_id', $user->id)
            ->where('course_id', $course->id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->distinct()
            ->pluck('tutor_user_id');

        $tutors = User::query()->whereIn('id', $tutorIds)->get();

        if ($tutors->isNotEmpty()) {
            Notification::send(
                $tutors,
                new StudentCourseGradesUpdatedNotification($user, $course)
            );
        }

        return redirect()
            ->route('student.workspace.courses.show', $course)
            ->with('success', 'Your grades were saved.');
    }

    private function nullableNumeric(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }

    private function nullableString(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (string) $value;
    }
}
