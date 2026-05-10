<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TranscriptsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('transcripts')->delete();

        $students = User::with('major')
            ->where('role', 1)
            ->orderBy('id')
            ->get();

        $allCourses = Course::orderBy('code')->get()->keyBy('code');

        $gradePool = ['A+', 'A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D+', 'D', 'D-', 'F'];

        $majorPrefixMap = [
            'Bachelor of Architecture' => ['ARC'],

            'Bachelor of Arts in Graphic Design' => ['GDP', 'DSN'],
            'Bachelor of Arts in Interior Design' => ['IDP', 'DSN'],
            'Bachelor of Arts in Fashion Design' => ['FDP', 'DSN'],
            'Bachelor of Arts in Photography' => ['PDP', 'DSN'],

            'Bachelor of Arts in Musicology' => ['MUS'],
            'Bachelor of Arts in Musimedialogy' => ['MUS'],

            'Bachelor of Science in Economics' => ['ECN'],

            'Bachelor of Business Administration in Accounting' => ['ACO'],
            'Bachelor of Business Administration in Banking and Finance' => ['BAF', 'FIN'],
            'Bachelor of Business Administration in Financial Engineering' => ['FEN', 'FIN', 'MTH'],

            'Bachelor of Business Administration in Management' => ['MGT'],
            'Bachelor of Business Administration in Marketing' => ['MRK'],
            'Bachelor of Business Administration in International Business Management' => ['IBM', 'MGT'],
            'Bachelor of Business Administration in Entrepreneurship' => ['ENT', 'MGT'],
            'Bachelor of Business Administration in Human Resource Management' => ['HRM', 'MGT'],
            'Bachelor of Business Administration in Distribution and Logistics Management' => ['DLM', 'MGT'],

            'Bachelor of Hospitality Management and Tourism in Hospitality Management' => ['HTM', 'HVM'],
            'Bachelor of Hospitality Management and Tourism in Events Management' => ['HTM'],
            'Bachelor of Hospitality Management and Tourism in Food and Beverage Management' => ['FBM', 'HTM'],

            'Bachelor of Engineering in Civil Engineering' => ['CEN'],
            'Bachelor of Engineering in Chemical Engineering' => ['CHE'],
            'Bachelor of Engineering in Computer and Communication Engineering' => ['CCE', 'ENG'],
            'Bachelor of Engineering in Electrical Engineering' => ['EEN', 'ENG'],
            'Bachelor of Engineering in Mechanical Engineering' => ['MEN'],
            'Bachelor of Engineering in Petroleum Engineering' => ['PEN', 'MEN'],

            'Bachelor of Arts in English Language' => ['ENL'],
            'Bachelor of Arts in Translation and Interpretation' => ['TRA', 'INT', 'ENL'],

            'Bachelor of Arts in Education' => ['EDU'],
            'Bachelor of Arts in Physical Education and Sport' => ['PSL'],
            'Bachelor of Arts in Psychology' => ['PSY'],

            'Bachelor of Arts in Advertising and Marketing' => ['ADM', 'MED'],
            'Bachelor of Arts in Journalism and Electronic Media' => ['JOU', 'MED'],
            'Bachelor of Arts in Radio and TV' => ['RTV', 'MED'],

            'Teaching Diploma' => ['TED', 'REG'],
            'Teaching Diploma in Arabic Language and Literature' => ['ARB', 'TED'],

            'Bachelor of Laws' => ['LAW'],

            'Bachelor of Arts in International Affairs and Diplomacy' => ['IAF'],
            'Bachelor of Arts in Political Science' => ['POS'],
            'Bachelor of Arts in Public Administration' => ['PAD'],

            'Bachelor of Science in Computer Science' => ['CSC'],
            'Bachelor of Science in Computer Graphics and Animation' => ['CGA', 'CSC'],
            'Bachelor of Science in Information Technology' => ['ITO', 'CSC'],
            'Bachelor of Science in Business Computing' => ['BCM', 'CSC'],
            'Bachelor of Science in Management Information Systems' => ['MIS', 'CSC'],

            'Bachelor of Science in Mathematics' => ['MTH'],
            'Bachelor of Science in Actuarial Sciences' => ['ACT', 'MTH'],

            'Bachelor of Science in Physics' => ['PHY'],

            'Bachelor of Science in Biology' => ['BIO'],
            'Bachelor of Science in Biochemistry' => ['BCH', 'BIO', 'CHM'],
            'Bachelor of Science in Chemistry' => ['CHM'],
            'Bachelor of Science in Environmental Science' => ['ENS'],
            'Bachelor of Science in Geographic Information Systems' => ['GIS'],

            'Bachelor in Nursing' => ['NUR'],
            'Bachelor of Science in Food Safety and Quality Management' => ['FQM', 'NUR'],
            'Bachelor of Science in Health Communication' => ['HEA', 'NUR'],
            'Bachelor of Science in Medical Laboratory Technology' => ['MLT', 'NUR'],
            'Bachelor of Science in Nutrition and Dietetics' => ['NTR', 'NUR'],
        ];

        foreach ($students as $student) {
            $majorName = $student->major->name ?? null;

            if (!$majorName || !isset($majorPrefixMap[$majorName])) {
                continue;
            }

            $entryYear = (int) substr((string) $student->ndu_no, 0, 4);

            $currentYear = $entryYear;
            $currentSem = 'Spring';

            $semesterPlan = [];

            while (true) {
                $semesterPlan[] = [
                    'sem' => $currentSem,
                    'year' => $currentYear,
                ];

                if ($currentSem === 'Spring' && $currentYear === 2026) {
                    break;
                }

                if ($currentSem === 'Fall') {
                    $currentSem = 'Spring';
                    $currentYear++;
                } else {
                    $currentSem = 'Fall';
                }
            }

            $totalSemesters = count($semesterPlan);
            $totalCourses = $totalSemesters * 4;

            $usedCodes = [];

            $pickRandom = function (array $codes) use ($allCourses, &$usedCodes) {
                $available = collect($codes)
                    ->filter(fn($code) => isset($allCourses[$code]) && !in_array($code, $usedCodes, true))
                    ->shuffle()
                    ->values();

                $picked = $available->first();

                if ($picked) {
                    $usedCodes[] = $picked;
                }

                return $picked;
            };

            $generalCourses = array_filter([
                $pickRandom(['ARB220', 'ARB231', 'ARB232']),              
                $pickRandom(['REG211', 'REG212', 'REG215']),              
                $pickRandom(['ENL213']),                                 
                $pickRandom(['ENL230', 'ENL231']),                        
                $pickRandom(['MUS210', 'MRK201', 'MGT201', 'ECN211', 'POS201']), 
                $pickRandom(['BIO201', 'AST201', 'CHM201']),            
                $pickRandom(['CSC201', 'CSC202', 'MIS201']),             
            ]);

            $majorCount = $totalCourses - count($generalCourses);

            $majorCourses = collect($allCourses)
                ->filter(function ($course) use ($majorPrefixMap, $majorName, &$usedCodes) {
                    preg_match('/^[A-Z]+/', $course->code, $m);
                    $prefix = $m[0] ?? '';

                    return in_array($prefix, $majorPrefixMap[$majorName], true)
                        && !in_array($course->code, $usedCodes, true);
                })
                ->pluck('code')
                ->shuffle()
                ->values()
                ->take($majorCount)
                ->all();

            foreach ($majorCourses as $code) {
                $usedCodes[] = $code;
            }

            if (count($majorCourses) < $majorCount) {
                continue;
            }

            $semesterSlots = [];
            foreach ($semesterPlan as $semesterIndex => $semester) {
                for ($slot = 0; $slot < 4; $slot++) {
                    $semesterSlots[] = [
                        'semester_index' => $semesterIndex,
                        'sem' => $semester['sem'],
                        'year' => $semester['year'],
                    ];
                }
            }

            shuffle($semesterSlots);

            $assignedCourses = [];

            foreach ($generalCourses as $code) {
                $slot = array_shift($semesterSlots);

                if (!$slot) {
                    break;
                }

                $assignedCourses[] = [
                    'code' => $code,
                    'sem' => $slot['sem'],
                    'year' => $slot['year'],
                ];
            }

            shuffle($semesterSlots);

            foreach ($majorCourses as $code) {
                $slot = array_shift($semesterSlots);

                if (!$slot) {
                    break;
                }

                $assignedCourses[] = [
                    'code' => $code,
                    'sem' => $slot['sem'],
                    'year' => $slot['year'],
                ];
            }

            usort($assignedCourses, function ($a, $b) use ($semesterPlan) {
                $semesterOrder = [];
                foreach ($semesterPlan as $index => $semester) {
                    $semesterOrder[$semester['year'] . '-' . $semester['sem']] = $index;
                }

                $aKey = $a['year'] . '-' . $a['sem'];
                $bKey = $b['year'] . '-' . $b['sem'];

                return ($semesterOrder[$aKey] ?? 0) <=> ($semesterOrder[$bKey] ?? 0);
            });

            foreach ($assignedCourses as $assigned) {
                $course = $allCourses[$assigned['code']] ?? null;

                if (!$course) {
                    continue;
                }

                $isCurrentSemester = $assigned['sem'] === 'Spring' && (int) $assigned['year'] === 2026;

                DB::table('transcripts')->insert([
                    'student_user_id' => $student->id,
                    'course_id' => $course->id,
                    'sem' => $assigned['sem'],
                    'year' => $assigned['year'],
                    'course_credits' => $course->credits,
                    'course_grade' => $isCurrentSemester ? null : $gradePool[array_rand($gradePool)],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
