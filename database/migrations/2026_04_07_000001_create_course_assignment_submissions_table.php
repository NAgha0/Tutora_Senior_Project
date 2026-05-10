<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_assignment_submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_assignment_id')
                ->constrained('course_assignments')
                ->cascadeOnDelete();

            $table->foreignId('student_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('status', 32)->default('submitted');
            $table->timestamp('submitted_at')->nullable();

            $table->longText('submission_text')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_name')->nullable();

            $table->text('feedback')->nullable();
            $table->decimal('score', 8, 2)->nullable();

            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(['course_assignment_id', 'student_user_id'], 'cas_assignment_student_uq');

            $table->index(['course_assignment_id', 'status'], 'cas_ca_status_idx');
            $table->index('student_user_id', 'cas_student_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_assignment_submissions');
    }
};
