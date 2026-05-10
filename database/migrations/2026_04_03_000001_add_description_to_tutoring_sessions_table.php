<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('tutoring_sessions', 'description')) {
            return;
        }

        Schema::table('tutoring_sessions', function (Blueprint $table) {
            $table->text('description')->nullable()->after('location');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('tutoring_sessions', 'description')) {
            return;
        }

        Schema::table('tutoring_sessions', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
