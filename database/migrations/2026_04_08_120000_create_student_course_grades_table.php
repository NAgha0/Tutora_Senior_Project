<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_course_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->decimal('exam_1_score', 5, 2)->nullable();
            $table->decimal('exam_2_score', 5, 2)->nullable();
            $table->decimal('midterm_score', 5, 2)->nullable();
            $table->string('final_letter_grade', 8)->nullable();
            $table->decimal('final_numeric_score', 5, 2)->nullable();
            $table->decimal('final_quality_points', 3, 1)->nullable();
            $table->decimal('progression_percentage', 7, 2)->nullable();
            $table->string('progression_source', 32)->nullable();
            $table->timestamps();

            $table->unique(['student_user_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_course_grades');
    }
};
