<?php

namespace App\Support;

use App\Models\StudentCourseGrade;
use Illuminate\Support\Collection;

/**
 * UI-only helpers: converts stored progression (score-point difference) to a display percentage.
 * Stored values and services are unchanged.
 */
class ProgressionDisplay
{
    /**
     * Relative change as a percentage: (stored_difference / baseline) * 100.
     * Baseline: exam_1 for exam_pair, exam_2 for exam2_final, midterm for midterm_final.
     *
     * @return float|null Percent value (e.g. 12.5 for +12.5%), or null if not computable
     */
    public static function progressionPercentValue(
        ?float $storedDifference,
        ?string $progressionSource,
        ?float $exam1Score,
        ?float $exam2Score,
        ?float $midtermScore
    ): ?float {
        if ($storedDifference === null || $progressionSource === null) {
            return null;
        }

        $baseline = match ($progressionSource) {
            StudentCourseGrade::PROGRESSION_EXAM_PAIR => $exam1Score,
            StudentCourseGrade::PROGRESSION_EXAM2_FINAL => $exam2Score,
            StudentCourseGrade::PROGRESSION_MIDTERM_FINAL => $midtermScore,
            default => null,
        };

        if ($baseline === null) {
            return null;
        }

        $b = (float) $baseline;
        if (abs($b) < 1e-9) {
            return null;
        }

        return ((float) $storedDifference / $b) * 100.0;
    }

    /**
     * @return string|null e.g. "+12.5%" or "-3.0%", or null when not computable
     */
    public static function formatProgressionPercent(
        ?float $storedDifference,
        ?string $progressionSource,
        ?float $exam1Score,
        ?float $exam2Score,
        ?float $midtermScore
    ): ?string {
        $pct = self::progressionPercentValue($storedDifference, $progressionSource, $exam1Score, $exam2Score, $midtermScore);

        if ($pct === null) {
            return null;
        }

        return sprintf('%+.1f%%', round($pct, 1));
    }

    public static function formatFromGrade(StudentCourseGrade $g): ?string
    {
        return self::formatProgressionPercent(
            $g->progression_percentage !== null ? (float) $g->progression_percentage : null,
            $g->progression_source,
            $g->exam_1_score !== null ? (float) $g->exam_1_score : null,
            $g->exam_2_score !== null ? (float) $g->exam_2_score : null,
            $g->midterm_score !== null ? (float) $g->midterm_score : null,
        );
    }

    /**
     * Mean of per-row progression % for rows where baseline exists (chair analytics, UI layer).
     *
     * @param  iterable<int|string>  $courseIds
     * @return array<int|string, float|null> course_id => mean percent or null
     */
    public static function averageProgressionPercentByCourseIds(iterable $courseIds): array
    {
        $ids = Collection::make($courseIds)->filter()->unique()->values();
        if ($ids->isEmpty()) {
            return [];
        }

        $grades = StudentCourseGrade::query()
            ->whereIn('course_id', $ids->all())
            ->whereNotNull('progression_percentage')
            ->get([
                'course_id',
                'progression_percentage',
                'progression_source',
                'exam_1_score',
                'exam_2_score',
                'midterm_score',
            ]);

        $byCourse = $grades->groupBy('course_id');
        $out = [];

        foreach ($ids as $cid) {
            $rows = $byCourse->get($cid, collect());
            $values = $rows->map(function (StudentCourseGrade $g) {
                return self::progressionPercentValue(
                    $g->progression_percentage !== null ? (float) $g->progression_percentage : null,
                    $g->progression_source,
                    $g->exam_1_score !== null ? (float) $g->exam_1_score : null,
                    $g->exam_2_score !== null ? (float) $g->exam_2_score : null,
                    $g->midterm_score !== null ? (float) $g->midterm_score : null,
                );
            })->filter(static fn (?float $v) => $v !== null)->values();

            $out[$cid] = $values->isEmpty()
                ? null
                : round($values->avg(), 1);
        }

        return $out;
    }

    public static function formatAverageProgressionPercent(?float $meanPercent): ?string
    {
        if ($meanPercent === null) {
            return null;
        }

        return sprintf('%+.1f%%', $meanPercent);
    }
}
