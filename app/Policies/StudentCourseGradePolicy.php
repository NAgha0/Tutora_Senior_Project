<?php

namespace App\Policies;

use App\Models\StudentCourseGrade;
use App\Models\TutoringRequest;
use App\Models\User;

class StudentCourseGradePolicy
{
    public function update(User $user, StudentCourseGrade $grade): bool
    {
        if (! $user->isStudent()) {
            return false;
        }

        if ((int) $user->id !== (int) $grade->student_user_id) {
            return false;
        }

        return $this->studentHasWorkspaceAccessToCourse($user, $grade->course_id);
    }

    /**
     * Student (owner) or assigned tutor may view detailed grades. Chairs use analytics only.
     */
    public function view(User $user, StudentCourseGrade $grade): bool
    {
        if ($user->isStudent() && (int) $user->id === (int) $grade->student_user_id) {
            return $this->studentHasWorkspaceAccessToCourse($user, $grade->course_id);
        }

        if (! $user->isTutor()) {
            return false;
        }

        return TutoringRequest::query()
            ->where('tutor_user_id', $user->id)
            ->where('student_user_id', $grade->student_user_id)
            ->where('course_id', $grade->course_id)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->exists();
    }

    private function studentHasWorkspaceAccessToCourse(User $user, int $courseId): bool
    {
        return TutoringRequest::query()
            ->where('student_user_id', $user->id)
            ->where('course_id', $courseId)
            ->whereIn('status', TutoringRequest::workspaceThreadStatuses())
            ->exists();
    }
}
