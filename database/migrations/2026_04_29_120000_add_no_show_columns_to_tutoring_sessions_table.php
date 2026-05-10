<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tutoring_sessions', function (Blueprint $table) {
            if (! Schema::hasColumn('tutoring_sessions', 'no_show_reported_by_user_id')) {
                $table->foreignId('no_show_reported_by_user_id')
                    ->nullable()
                    ->after('description')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('tutoring_sessions', 'no_show_user_id')) {
                $table->foreignId('no_show_user_id')
                    ->nullable()
                    ->after('no_show_reported_by_user_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('tutoring_sessions', 'no_show_reported_at')) {
                $table->timestamp('no_show_reported_at')
                    ->nullable()
                    ->after('no_show_user_id');
            }

            if (! Schema::hasColumn('tutoring_sessions', 'no_show_xp_penalty_applied')) {
                $table->boolean('no_show_xp_penalty_applied')
                    ->default(false)
                    ->after('no_show_reported_at');
            }

            if (! Schema::hasColumn('tutoring_sessions', 'no_show_warning_seen_at')) {
                $table->timestamp('no_show_warning_seen_at')
                    ->nullable()
                    ->after('no_show_xp_penalty_applied');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tutoring_sessions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('no_show_reported_by_user_id');
            $table->dropConstrainedForeignId('no_show_user_id');
            $table->dropColumn([
                'no_show_reported_at',
                'no_show_xp_penalty_applied',
                'no_show_warning_seen_at',
            ]);
        });
    }
};
