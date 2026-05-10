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
        Schema::table('users', function (Blueprint $table) {
            $table->string('ndu_no')->after('id')->unique();
            $table->string('father_name')->after('name');
            $table->string('last_name')->after('father_name');
            $table->string('username')->after('last_name')->unique();
            $table->string('role')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ndu_no', 'father_name', 'last_name', 'username', 'role']);
        });
    }
};
