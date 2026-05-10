<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Remove gamification rows for users who are not tutors per User::isTutor():
     * student role (ROLE_STUDENT) with at least one course_tutors row.
     *
     * Note: User::tutoredCourses() does not filter on course_tutors.approved_at, so this
     * migration does not either — matching isTutor() exactly.
     *
     * Uses NOT EXISTS (not NOT IN subquery) so an empty tutor set does not delete every row.
     */
    public function up(): void
    {
        foreach (['tutor_badges', 'tutor_xp_logs', 'tutor_profiles'] as $table) {
            DB::table($table)
                ->whereNotExists(function ($query) use ($table) {
                    $query->select(DB::raw(1))
                        ->from('users')
                        ->join('course_tutors', 'course_tutors.tutor_user_id', '=', 'users.id')
                        ->whereColumn('users.id', $table.'.user_id')
                        ->where('users.role', User::ROLE_STUDENT);
                })
                ->delete();
        }
    }

    public function down(): void
    {
        // Data cleanup; row restoration is not supported.
    }
};
