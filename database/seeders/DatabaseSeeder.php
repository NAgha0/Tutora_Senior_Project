<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            FacultiesTableSeeder::class,
            DepartmentsTableSeeder::class,
            MajorsTableSeeder::class,
            CoursesTableSeeder::class,
            UsersTableSeeder::class,
            TranscriptsTableSeeder::class,
            DepartmentChairsSeeder::class,
            BadgeSeeder::class,
        ]);
    }
}
