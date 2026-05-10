<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Critical data fix: role '2' is no longer valid.
        DB::table('users')->where('role', '2')->update(['role' => '1']);
    }

    public function down(): void
    {
        // Irreversible without knowing which '1' rows were formerly '2'.
    }
};

