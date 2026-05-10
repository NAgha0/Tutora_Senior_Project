<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MajorsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('majors')->delete();

        $majors = [

            // FAAD
            ['Department of Architecture', 'Bachelor of Architecture'],
            ['Department of Design', 'Bachelor of Arts in Graphic Design'],
            ['Department of Design', 'Bachelor of Arts in Interior Design'],
            ['Department of Design', 'Bachelor of Arts in Fashion Design'],
            ['Department of Design', 'Bachelor of Arts in Photography'],
            ['Department of Music', 'Bachelor of Arts in Musicology'],
            ['Department of Music', 'Bachelor of Arts in Musimedialogy'],

            // FBAE
            ['Department of Economics', 'Bachelor of Science in Economics'],
            ['Department of Accounting and Finance', 'BBA in Accounting'],
            ['Department of Accounting and Finance', 'BBA in Banking and Finance'],
            ['Department of Accounting and Finance', 'BBA in Financial Engineering'],
            ['Department of Management and Marketing', 'BBA in Management'],
            ['Department of Management and Marketing', 'BBA in Marketing'],
            ['Department of Management and Marketing', 'BBA in International Business Management'],
            ['Department of Management and Marketing', 'BBA in Entrepreneurship'],
            ['Department of Management and Marketing', 'BBA in Human Resource Management'],
            ['Department of Management and Marketing', 'BBA in Distribution and Logistics Management'],
            ['Department of Hospitality and Tourism Management', 'Bachelor of Hospitality Management and Tourism in Hospitality Management'],
            ['Department of Hospitality and Tourism Management', 'Bachelor of Hospitality Management and Tourism in Events Management'],
            ['Department of Hospitality and Tourism Management', 'Bachelor of Hospitality Management and Tourism in Food and Beverage Management'],

            // FE
            ['Department of Civil and Environmental Engineering', 'Bachelor of Engineering in Civil Engineering'],
            ['Department of Civil and Environmental Engineering', 'Bachelor of Engineering in Petroleum Engineering'],
            ['Department of Electrical, Computer, and Communication Engineering', 'Bachelor of Engineering in Computer and Communication Engineering'],
            ['Department of Electrical, Computer, and Communication Engineering', 'Bachelor of Engineering in Electrical Engineering'],
            ['Department of Mechanical Engineering', 'Bachelor of Engineering in Mechanical Engineering'],
            ['Department of Mechanical Engineering', 'Bachelor of Engineering in Petroleum Engineering'],

            // FH
            ['Department of English and Translation', 'Bachelor of Arts in English Language'],
            ['Department of English and Translation', 'Bachelor of Arts in Translation and Interpretation'],
            ['Department of English and Translation', 'Teaching Diploma'],
            ['Department of English and Translation', 'Teaching Diploma in Arabic Language and Literature'],
            ['Department of Psychology, Education, and Physical Education', 'Bachelor of Arts in Education'],
            ['Department of Psychology, Education, and Physical Education', 'Bachelor of Arts in Physical Education and Sport'],
            ['Department of Psychology, Education, and Physical Education', 'Bachelor of Arts in Psychology'],
            ['Department of Media Studies', 'Bachelor of Arts in Advertising and Marketing'],
            ['Department of Media Studies', 'Bachelor of Arts in Journalism and Electronic Media'],
            ['Department of Media Studies', 'Bachelor of Arts in Radio and TV'],

            // FLPS
            ['Department of Law', 'Bachelor of Laws'],
            ['Department of Government and International Relations', 'Bachelor of Arts in International Affairs and Diplomacy'],
            ['Department of Government and International Relations', 'Bachelor of Arts in Political Science'],
            ['Department of Government and International Relations', 'Bachelor of Arts in Political Science - American Studies'],
            ['Department of Government and International Relations', 'Bachelor of Arts in Political Science - Euro-Mediterranean Studies'],
            ['Department of Government and International Relations', 'Bachelor of Arts in Political Science - NGOs Emphasis'],
            ['Department of Government and International Relations', 'Bachelor of Arts in Public Administration'],

            // FNAS
            ['Department of Computer Science', 'Bachelor of Science in Computer Science'],
            ['Department of Computer Science', 'Bachelor of Science in Computer Graphics and Animation'],
            ['Department of Computer Science', 'Bachelor of Science in Information Technology'],
            ['Department of Computer Science', 'Bachelor of Science in Business Computing'],
            ['Department of Computer Science', 'Bachelor of Science in Management Information Systems'],
            ['Department of Computer Science', 'Bachelor of Science in Geographic Information Systems'],
            ['Department of Mathematics and Statistics', 'Bachelor of Science in Mathematics'],
            ['Department of Mathematics and Statistics', 'Bachelor of Science in Actuarial Sciences'],
            ['Department of Physics and Astronomy', 'Bachelor of Science in Physics'],
            ['Department of Sciences', 'Bachelor of Science in Biology'],
            ['Department of Sciences', 'Bachelor of Science in Biochemistry'],
            ['Department of Sciences', 'Bachelor of Science in Chemistry'],
            ['Department of Sciences', 'Bachelor of Science in Environmental Science'],

            // FNHS
            ['Department of Nursing and Health Sciences', 'Bachelor in Nursing'],
            ['Department of Nursing and Health Sciences', 'Bachelor of Science in Food Safety and Quality Management'],
            ['Department of Nursing and Health Sciences', 'Bachelor of Science in Health Communication'],
            ['Department of Nursing and Health Sciences', 'Bachelor of Science in Medical Laboratory Technology'],
            ['Department of Nursing and Health Sciences', 'Bachelor of Science in Nutrition and Dietetics'],
        ];

        foreach ($majors as [$departmentName, $majorName]) {
            $department = Department::where('name', $departmentName)->first();

            if (!$department) {
                continue;
            }

            DB::table('majors')->updateOrInsert(
                [
                    'department_id' => $department->id,
                    'name' => $majorName,
                ],
                [
                    'department_id' => $department->id,
                    'name' => $majorName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
