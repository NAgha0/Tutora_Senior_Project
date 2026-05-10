<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_availabilities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tutor_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('type'); // specific | weekly
            $table->date('available_date')->nullable();
            $table->unsignedTinyInteger('day_of_week')->nullable(); // 0=Sunday ... 6=Saturday
            $table->time('start_time');
            $table->time('end_time');

            $table->timestamps();

            $table->index(['tutor_user_id', 'type']);
            $table->index(['tutor_user_id', 'available_date']);
            $table->index(['tutor_user_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_availabilities');
    }
};