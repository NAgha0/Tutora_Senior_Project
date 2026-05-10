<?php

namespace App\Services;

use App\Models\StudentCourseGrade;

class StudentGradeTrackingService
{
    /**
     * @return array{0: ?float, 1: ?float}
     */
    public function mapFinalLetterToNumericAndQuality(?string $letter): array
    {
        if ($letter === null || $letter === '') {
            return [null, null];
        }

        $numeric = match ($letter) {
            'A+' => 98.5,
            'A' => 94.5,
            'A-' => 90.5,
            'B+' => 86.5,
            'B' => 82.0,
            'B-' => 78.0,
            'C+' => 74.5,
            'C' => 71.0,
            'C-' => 67.5,
            'D+' => 64.0,
            'D' => 61.0,
            'F' => 29.5,
            'UW' => null,
            default => null,
        };

        $qp = match ($letter) {
            'A+', 'A' => 4.0,
            'A-' => 3.7,
            'B+' => 3.3,
            'B' => 3.0,
            'B-' => 2.7,
            'C+' => 2.3,
            'C' => 2.0,
            'C-' => 1.7,
            'D+' => 1.3,
            'D' => 1.0,
            'F' => 0.0,
            'UW' => 0.0,
            default => null,
        };

        return [$numeric, $qp];
    }

    /**
     * @return array{percentage: ?float, source: ?string}
     */
    public function computeProgression(
        ?float $exam1,
        ?float $exam2,
        ?float $midterm,
        ?float $finalNumeric,
        ?string $finalLetterGrade
    ): array {
        $hasFinalLetter = $finalLetterGrade !== null && $finalLetterGrade !== '';

        if ($hasFinalLetter && $finalNumeric !== null) {
            if ($exam2 !== null) {
                return [
                    'percentage' => round($finalNumeric - $exam2, 2),
                    'source' => StudentCourseGrade::PROGRESSION_EXAM2_FINAL,
                ];
            }

            if ($midterm !== null) {
                return [
                    'percentage' => round($finalNumeric - $midterm, 2),
                    'source' => StudentCourseGrade::PROGRESSION_MIDTERM_FINAL,
                ];
            }

            return [
                'percentage' => null,
                'source' => null,
            ];
        }

        if ($exam1 !== null && $exam2 !== null) {
            return [
                'percentage' => round($exam2 - $exam1, 2),
                'source' => StudentCourseGrade::PROGRESSION_EXAM_PAIR,
            ];
        }

        return [
            'percentage' => null,
            'source' => null,
        ];
    }

    /**
     * Populate derived fields on the grade model (final numeric/quality, progression).
     */
    public function applyDerivedFields(StudentCourseGrade $grade): void
    {
        [$numeric, $qp] = $this->mapFinalLetterToNumericAndQuality($grade->final_letter_grade);

        $grade->final_numeric_score = $numeric;
        $grade->final_quality_points = $qp;

        $exam1 = $grade->exam_1_score !== null ? (float) $grade->exam_1_score : null;
        $exam2 = $grade->exam_2_score !== null ? (float) $grade->exam_2_score : null;
        $mid = $grade->midterm_score !== null ? (float) $grade->midterm_score : null;
        $finalNum = $grade->final_numeric_score !== null ? (float) $grade->final_numeric_score : null;
        $finalLetter = $grade->final_letter_grade;

        $prog = $this->computeProgression($exam1, $exam2, $mid, $finalNum, $finalLetter);

        $grade->progression_percentage = $prog['percentage'];
        $grade->progression_source = $prog['source'];
    }
}
