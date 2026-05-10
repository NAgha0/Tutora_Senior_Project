<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Remove chest / collectible / frame ownership rows for users who are not tutors (User::isTutor()).
     */
    public function up(): void
    {
        foreach (['tutor_chests', 'tutor_collectible_cards', 'tutor_profile_frames'] as $table) {
            $userColumn = $table === 'tutor_chests' ? 'tutor_user_id' : 'user_id';

            DB::table($table)
                ->whereNotExists(function ($query) use ($table, $userColumn) {
                    $query->select(DB::raw(1))
                        ->from('users')
                        ->join('course_tutors', 'course_tutors.tutor_user_id', '=', 'users.id')
                        ->whereColumn('users.id', $table.'.'.$userColumn)
                        ->where('users.role', User::ROLE_STUDENT);
                })
                ->delete();
        }

        DB::table('tutor_profiles')
            ->whereNotNull('equipped_profile_frame_id')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('tutor_profile_frames')
                    ->whereColumn('tutor_profile_frames.user_id', 'tutor_profiles.user_id')
                    ->whereColumn('tutor_profile_frames.profile_frame_id', 'tutor_profiles.equipped_profile_frame_id');
            })
            ->update(['equipped_profile_frame_id' => null]);
    }

    public function down(): void
    {
        // Data cleanup; restoration not supported.
    }
};
