<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentChairsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = DB::table('departments')
            ->orderBy('id')
            ->get();

        // Get all users with role = 0 (chairs)
        $chairs = DB::table('users')
            ->where('role', '0')
            ->orderBy('id')
            ->get();

        if ($chairs->count() < $departments->count()) {
            echo "Not enough chair users to assign to all departments.\n";
            return;
        }

        foreach ($departments as $index => $department) {
            if ($department->chair_user_id !== null) {
                continue;
            }

            $chair = $chairs[$index];

            DB::table('departments')
                ->where('id', $department->id)
                ->update([
                    'chair_user_id' => $chair->id,
                    'updated_at'    => now(),
                ]);
        }
    }
}
