<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->index(['tutor_user_id', 'student_user_id'], 'conversations_pair_idx');
            $table->unique(['tutor_user_id', 'student_user_id', 'course_id'], 'conversations_unique_pair_course');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->foreignId('conversation_id')
                ->nullable()
                ->after('id')
                ->constrained('conversations')
                ->nullOnDelete();
            $table->timestamp('read_at')->nullable()->after('body');
            $table->index(['conversation_id', 'created_at'], 'messages_conversation_created_idx');
            $table->index(['conversation_id', 'read_at'], 'messages_conversation_read_idx');
        });

        $this->backfillConversations();
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex('messages_conversation_created_idx');
            $table->dropIndex('messages_conversation_read_idx');
            $table->dropForeign(['conversation_id']);
            $table->dropColumn(['conversation_id', 'read_at']);
        });

        Schema::dropIfExists('conversations');
    }

    private function backfillConversations(): void
    {
        $now = Carbon::now();

        $grouped = DB::table('messages')
            ->select(
                'tutor_user_id',
                'student_user_id',
                'course_id',
                DB::raw('MAX(created_at) as last_message_at')
            )
            ->groupBy('tutor_user_id', 'student_user_id', 'course_id')
            ->get();

        foreach ($grouped as $row) {
            $existingConversation = DB::table('conversations')
                ->where('tutor_user_id', $row->tutor_user_id)
                ->where('student_user_id', $row->student_user_id);

            if ($row->course_id === null) {
                $existingConversation->whereNull('course_id');
            } else {
                $existingConversation->where('course_id', $row->course_id);
            }

            $existingId = $existingConversation->value('id');

            if ($existingId) {
                DB::table('conversations')
                    ->where('id', $existingId)
                    ->update([
                        'last_message_at' => $row->last_message_at,
                        'updated_at' => $now,
                    ]);

                continue;
            }

            DB::table('conversations')->insert([
                'tutor_user_id' => $row->tutor_user_id,
                'student_user_id' => $row->student_user_id,
                'course_id' => $row->course_id,
                'last_message_at' => $row->last_message_at,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $conversations = DB::table('conversations')->get([
            'id',
            'tutor_user_id',
            'student_user_id',
            'course_id',
        ]);

        foreach ($conversations as $conversation) {
            $messageQuery = DB::table('messages')
                ->where('tutor_user_id', $conversation->tutor_user_id)
                ->where('student_user_id', $conversation->student_user_id)
                ->whereNull('conversation_id');

            if ($conversation->course_id === null) {
                $messageQuery->whereNull('course_id');
            } else {
                $messageQuery->where('course_id', $conversation->course_id);
            }

            $messageQuery->update(['conversation_id' => $conversation->id]);
        }
    }
};
