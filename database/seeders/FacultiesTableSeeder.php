<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacultiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faculties = [
            ['FAAD', 'Ramez G. Fakhoury Faculty of Architecture, Arts & Design'],
            ['FBAE', 'Faculty of Business Administration & Economics'],
            ['FE', 'Faculty of Engineering'],
            ['FH', 'Faculty of Humanities'],
            ['FLPS', 'Faculty of Law & Political Science'],
            ['FNAS', 'Faculty of Natural & Applied Sciences'],
            ['FNHS', 'Faculty of Nursing & Health Sciences'],
        ];

        foreach ($faculties as [$code, $name]) {

            DB::table('faculties')->updateOrInsert(
                ['code' => $code],
                [
                    'name'       => $name,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
