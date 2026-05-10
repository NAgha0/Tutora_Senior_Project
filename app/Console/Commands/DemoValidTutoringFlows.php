<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class DemoValidTutoringFlows extends Command
{
    protected $signature = 'demo:valid-tutoring-flows';

    protected $description = 'List valid tutor → student → course tutoring flows (read-only) and export CSV';

    public function handle(): int
    {
        // Proof that a tutor completed a course (past semester/completed courses):
        // - `transcripts` table, using `transcripts.student_user_id` + `transcripts.course_id`
        //
        // Proof that a student is currently enrolled in a course (current semester enrollment):
        // - `student_course_grades` table, using `student_course_grades.student_user_id` + `student_course_grades.course_id`
        //
        // Proof that a tutor is approved for a course (if approval data exists):
        // - `course_tutors` table, requiring `course_tutors.approved_at` to be NOT NULL

        $query = DB::table('transcripts as tr')
            ->join('users as tutor', 'tutor.id', '=', 'tr.student_user_id')
            ->join('student_course_grades as scg', 'scg.course_id', '=', 'tr.course_id')
            ->join('users as student', 'student.id', '=', 'scg.student_user_id')
            ->join('courses as course', 'course.id', '=', 'tr.course_id')
            ->whereColumn('tutor.id', '!=', 'student.id')
            ->select([
                'tutor.name as tutor_name',
                'student.name as student_name',
                'course.code as course_code',
                'course.title as course_title',
                'tutor.id as tutor_id',
                'student.id as student_id',
                'course.id as course_id',
            ])
            ->distinct();

        $hasApprovalData = Schema::hasTable('course_tutors')
            && Schema::hasColumn('course_tutors', 'approved_at')
            && Schema::hasColumn('course_tutors', 'tutor_user_id')
            && Schema::hasColumn('course_tutors', 'course_id');

        if ($hasApprovalData) {
            $query
                ->join('course_tutors as ct', function ($join) {
                    $join->on('ct.course_id', '=', 'tr.course_id')
                        ->on('ct.tutor_user_id', '=', 'tutor.id');
                })
                ->whereNotNull('ct.approved_at');
        } else {
            // If approval data does not exist in this project/schema, we still list eligible tutors
            // based on completion + enrollment evidence above (rules 1–4).
            $this->warn('Tutor approval data not found (no usable `course_tutors` approval columns). Listing eligible tutors without approval filtering.');
        }

        $rows = $query
            ->orderBy('course.code')
            ->orderBy('tutor.name')
            ->orderBy('student.name')
            ->get();

        $tableRows = $rows->map(fn ($r) => [
            'Tutor Name' => $r->tutor_name,
            'Student Name' => $r->student_name,
            'Course Code / Course Name' => trim(($r->course_code ?? '') . ' / ' . ($r->course_title ?? '')),
        ])->all();

        $this->table(
            ['Tutor Name', 'Student Name', 'Course Code / Course Name'],
            $tableRows
        );

        $csvPath = 'valid_tutoring_flows.csv';
        $csv = $this->toCsvString($tableRows, ['Tutor Name', 'Student Name', 'Course Code / Course Name']);
        Storage::disk('local')->put($csvPath, $csv);

        $this->info('Exported CSV to storage/app/' . $csvPath);

        return self::SUCCESS;
    }

    /**
     * @param list<array<string, string>> $rows
     * @param list<string> $headers
     */
    private function toCsvString(array $rows, array $headers): string
    {
        $fh = fopen('php://temp', 'r+');
        if ($fh === false) {
            // Fallback: should not happen, but keep command safe.
            return '';
        }

        fputcsv($fh, $headers);
        foreach ($rows as $row) {
            fputcsv($fh, [
                $row['Tutor Name'] ?? '',
                $row['Student Name'] ?? '',
                $row['Course Code / Course Name'] ?? '',
            ]);
        }

        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $csv === false ? '' : $csv;
    }
}

