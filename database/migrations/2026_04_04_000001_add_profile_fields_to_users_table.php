<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'bio')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('bio')->nullable()->after('major_id');
            });
        }

        if (! Schema::hasColumn('users', 'profile_photo_path')) {
            Schema::table('users', function (Blueprint $table) {
                $after = Schema::hasColumn('users', 'bio') ? 'bio' : 'major_id';
                $table->string('profile_photo_path', 512)->nullable()->after($after);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $drop = array_values(array_filter([
            Schema::hasColumn('users', 'profile_photo_path') ? 'profile_photo_path' : null,
            Schema::hasColumn('users', 'bio') ? 'bio' : null,
        ]));

        if ($drop !== []) {
            Schema::table('users', function (Blueprint $table) use ($drop) {
                $table->dropColumn($drop);
            });
        }
    }
};
