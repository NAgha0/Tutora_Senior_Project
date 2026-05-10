<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->string('message_type', 32)->default('text');
            $table->foreignId('tutoring_session_id')
                ->nullable()
                ->constrained('tutoring_sessions')
                ->cascadeOnDelete();
            $table->string('cancellation_status', 32)->nullable();
            $table->foreignId('cancellation_requested_by_user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['tutoring_session_id']);
            $table->dropForeign(['cancellation_requested_by_user_id']);
            $table->dropColumn([
                'message_type',
                'tutoring_session_id',
                'cancellation_status',
                'cancellation_requested_by_user_id',
            ]);
        });
    }
};
