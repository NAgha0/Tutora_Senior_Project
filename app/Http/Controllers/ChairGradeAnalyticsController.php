<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudentCourseGrade;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChairGradeAnalyticsController extends Controller
{
    private const MIN_ANALYTICS_DATE = '2026-01-01';

    public function index(): View
    {
        $user = Auth::user();

        if (! $user->isChair()) {
            abort(403);
        }

        $department = $user->chairedDepartments()
            ->with('courses')
            ->first();

        $courses = $department?->courses ?? collect();
        $courseIds = $courses->pluck('id');
        [$monthStart, $monthEnd, $selectedMonth] = $this->resolveSelectedMonth();

        if ($courseIds->isEmpty()) {
            return view('chair.grade-analytics.index', [
                'department' => $department,
                'courses' => $courses,
                'overall' => null,
                'byCourse' => collect(),
                'gradeDistribution' => collect(),
                'aRangePercent' => null,
                'selectedMonth' => $selectedMonth,
                'monthOptions' => $this->monthOptions(),
            ]);
        }

        $base = StudentCourseGrade::query()
            ->whereIn('course_id', $courseIds)
            ->whereDate('created_at', '>=', self::MIN_ANALYTICS_DATE)
            ->whereBetween('created_at', [$monthStart->copy()->startOfDay(), $monthEnd->copy()->endOfDay()]);

        $withProgression = (clone $base)->whereNotNull('progression_percentage');

        $studentsWithProgression = (clone $withProgression)->pluck('student_user_id')->unique();
        $studentsImproved = (clone $withProgression)
            ->where('progression_percentage', '>', 0)
            ->pluck('student_user_id')
            ->unique();

        $overall = [
            'pct_improved' => $studentsWithProgression->count() > 0
                ? round(100 * $studentsImproved->count() / $studentsWithProgression->count(), 1)
                : null,
            'students_with_progression' => $studentsWithProgression->count(),
        ];

        $byCourse = (clone $base)
            ->selectRaw('course_id, avg(progression_percentage) as avg_progression, count(*) as grade_rows')
            ->whereNotNull('progression_percentage')
            ->groupBy('course_id')
            ->get()
            ->keyBy('course_id');

        $gradeDistribution = (clone $base)
            ->whereNotNull('final_letter_grade')
            ->selectRaw('final_letter_grade, count(*) as c')
            ->groupBy('final_letter_grade')
            ->orderBy('final_letter_grade')
            ->get();

        $withFinal = (clone $base)->whereNotNull('final_letter_grade');
        $studentsWithFinal = (clone $withFinal)->pluck('student_user_id')->unique();
        $studentsWithArange = (clone $withFinal)
            ->whereIn('final_letter_grade', ['A+', 'A', 'A-'])
            ->pluck('student_user_id')
            ->unique();

        $aRangePercent = $studentsWithFinal->count() > 0
            ? round(100 * $studentsWithArange->count() / $studentsWithFinal->count(), 1)
            : null;

        $monthOptions = $this->monthOptions();
        return view('chair.grade-analytics.index', compact(
            'department',
            'courses',
            'overall',
            'byCourse',
            'gradeDistribution',
            'aRangePercent',
            'selectedMonth',
            'monthOptions'
        ));
    }

    public function course(Course $course): View
    {
        $user = Auth::user();

        if (! $user->isChair()) {
            abort(403);
        }

        $course->loadMissing('department');

        if ((int) $user->id !== (int) $course->department->chair_user_id) {
            abort(403);
        }
        [$monthStart, $monthEnd, $selectedMonth] = $this->resolveSelectedMonth();

        $base = StudentCourseGrade::query()
            ->where('course_id', $course->id)
            ->whereDate('created_at', '>=', self::MIN_ANALYTICS_DATE)
            ->whereBetween('created_at', [$monthStart->copy()->startOfDay(), $monthEnd->copy()->endOfDay()]);

        $withProgression = (clone $base)->whereNotNull('progression_percentage');

        $studentsWithProgression = (clone $withProgression)->pluck('student_user_id')->unique();
        $studentsImproved = (clone $withProgression)
            ->where('progression_percentage', '>', 0)
            ->pluck('student_user_id')
            ->unique();

        $overall = [
            'pct_improved' => $studentsWithProgression->count() > 0
                ? round(100 * $studentsImproved->count() / $studentsWithProgression->count(), 1)
                : null,
            'students_with_progression' => $studentsWithProgression->count(),
            'avg_progression' => (clone $withProgression)->avg('progression_percentage'),
        ];

        $gradeDistribution = (clone $base)
            ->whereNotNull('final_letter_grade')
            ->selectRaw('final_letter_grade, count(*) as c')
            ->groupBy('final_letter_grade')
            ->orderBy('final_letter_grade')
            ->get();

        $withFinal = (clone $base)->whereNotNull('final_letter_grade');
        $studentsWithFinal = (clone $withFinal)->pluck('student_user_id')->unique();
        $studentsWithArange = (clone $withFinal)
            ->whereIn('final_letter_grade', ['A+', 'A', 'A-'])
            ->pluck('student_user_id')
            ->unique();

        $aRangePercent = $studentsWithFinal->count() > 0
            ? round(100 * $studentsWithArange->count() / $studentsWithFinal->count(), 1)
            : null;

        $monthOptions = $this->monthOptions();
        return view('chair.grade-analytics.course', compact(
            'course',
            'overall',
            'gradeDistribution',
            'aRangePercent',
            'selectedMonth',
            'monthOptions'
        ));
    }

    private function resolveSelectedMonth(): array
    {
        $selectedMonth = request('month');
        $selectedMonth = preg_match('/^\d{4}-\d{2}$/', (string) $selectedMonth) ? $selectedMonth : now()->format('Y-m');
        $candidate = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $min = Carbon::parse(self::MIN_ANALYTICS_DATE)->startOfMonth();
        $max = now()->startOfMonth();
        if ($candidate->lt($min)) $candidate = $min;
        if ($candidate->gt($max)) $candidate = $max;

        return [$candidate, $candidate->copy()->endOfMonth(), $candidate->format('Y-m')];
    }

    private function monthOptions(): array
    {
        $min = Carbon::parse(self::MIN_ANALYTICS_DATE)->startOfMonth();
        $max = now()->startOfMonth();
        $cursor = $min->copy();
        $options = [];
        while ($cursor->lte($max)) {
            $options[$cursor->format('Y-m')] = $cursor->format('F Y');
            $cursor->addMonth();
        }

        $nowMonth = now()->format('Y-m');
        if (! isset($options[$nowMonth])) {
            $options[$nowMonth] = now()->format('F Y');
            ksort($options);
        }

        return $options;
    }
}
