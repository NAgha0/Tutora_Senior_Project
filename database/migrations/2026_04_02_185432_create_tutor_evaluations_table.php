<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_evaluations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('tutor_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('knowledge_rating');
            $table->unsignedTinyInteger('clarity_rating');
            $table->unsignedTinyInteger('helpfulness_rating');
            $table->unsignedTinyInteger('communication_rating');
            $table->unsignedTinyInteger('punctuality_rating');
            $table->unsignedTinyInteger('method_rating');
            $table->unsignedTinyInteger('professionalism_rating');
            $table->unsignedTinyInteger('preparedness_rating');
            $table->unsignedTinyInteger('satisfaction_rating');

            $table->text('comment')->nullable();

            $table->timestamps();

            $table->unique(
                ['student_user_id', 'tutor_user_id', 'course_id'],
                'tutor_evaluations_student_tutor_course_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_evaluations');
    }
};