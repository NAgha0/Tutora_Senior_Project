<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [

            // FAAD
            ['FAAD', 'Department of Architecture'],
            ['FAAD', 'Department of Design'],
            ['FAAD', 'Department of Music'],

            // FBAE
            ['FBAE', 'Department of Accounting and Finance'],
            ['FBAE', 'Department of Economics'],
            ['FBAE', 'Department of Hospitality and Tourism Management'],
            ['FBAE', 'Department of Management and Marketing'],


            // FE
            ['FE', 'Department of Civil and Environmental Engineering'],
            ['FE', 'Department of Electrical, Computer, and Communication Engineering'],
            ['FE', 'Department of Mechanical Engineering'],

            // FH
            ['FH', 'Department of English and Translation'],
            ['FH', 'Department of Media Studies'],
            ['FH', 'Department of Psychology, Education, and Physical Education'],
            ['FH', 'Department of Religious, Cultural, and Philosophical Studies'],

            // FLPS
            ['FLPS', 'Department of Law'],
            ['FLPS', 'Department of Government and International Relations'],

            // FNAS
            ['FNAS', 'Department of Computer Science'],
            ['FNAS', 'Department of Mathematics and Statistics'],
            ['FNAS', 'Department of Physics and Astronomy'],
            ['FNAS', 'Department of Sciences'],

            // FNHS
            ['FNHS', 'Department of Nursing and Health Sciences'],
        ];

        foreach ($departments as [$facultyCode, $deptName]) {

            $faculty = DB::table('faculties')
                ->where('code', $facultyCode)
                ->first();

            if (!$faculty) {
                continue; 
            }

            DB::table('departments')->updateOrInsert(
                ['name' => $deptName],

                [
                    'faculty_id'  => $faculty->id,
                    'updated_at'  => now(),
                    'created_at'  => now(),
                ]
            );
        }
    }
}
