<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('course_tutors', 'teaching_mode')) {
            Schema::table('course_tutors', function (Blueprint $table) {
                $table->string('teaching_mode', 32)->default('hybrid')->after('approved_at');
            });
        }

        if (!Schema::hasColumn('tutoring_requests', 'session_mode')) {
            Schema::table('tutoring_requests', function (Blueprint $table) {
                $table->string('session_mode', 32)->default('online')->after('preferred_time');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tutoring_requests', 'session_mode')) {
            Schema::table('tutoring_requests', function (Blueprint $table) {
                $table->dropColumn('session_mode');
            });
        }

        if (Schema::hasColumn('course_tutors', 'teaching_mode')) {
            Schema::table('course_tutors', function (Blueprint $table) {
                $table->dropColumn('teaching_mode');
            });
        }
    }
};
