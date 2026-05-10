<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\TutorEvaluation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ChairTutorFeedbackController extends Controller
{
    public function coursesIndex()
    {
        $chair = Auth::user();
        if (! $chair || ! $chair->isChair()) {
            abort(403);
        }

        $department = $this->chairDepartmentOrAbort($chair);

        $courses = Course::query()
            ->where('department_id', $department->id)
            ->orderBy('code')
            ->get();

        $courseIds = $courses->pluck('id');

        $statsByCourse = $courseIds->isEmpty()
            ? collect()
            : $this->aggregateCourseSummaries($courseIds)->get()->keyBy('course_id');

        $totalReviews = (int) $statsByCourse->sum('review_count');
        $overallAvg = $this->weightedOverallFromGroups($statsByCourse);

        return view('chair.feedback.courses', [
            'department' => $department,
            'courses' => $courses,
            'statsByCourse' => $statsByCourse,
            'totalReviews' => $totalReviews,
            'departmentOverallAverage' => $overallAvg,
        ]);
    }

    public function courseTutors(Course $course)
    {
        $chair = Auth::user();
        if (! $chair || ! $chair->isChair()) {
            abort(403);
        }

        $department = $this->chairDepartmentOrAbort($chair);
        if ((int) $course->department_id !== (int) $department->id) {
            abort(404);
        }

        $rows = $this->aggregateQueryForTutorsInCourse($course->id)->get();

        $tutorIds = $rows->pluck('tutor_user_id')->filter();
        $tutors = User::query()
            ->whereIn('id', $tutorIds)
            ->get()
            ->keyBy('id');

        $tutorRows = $rows->map(function ($row) use ($tutors) {
            $tutor = $tutors->get($row->tutor_user_id);

            return [
                'tutor' => $tutor,
                'review_count' => (int) $row->review_count,
                'avg_overall' => $row->avg_overall !== null ? round((float) $row->avg_overall, 2) : null,
                'criteria' => $this->criteriaFromAggregateRow($row),
            ];
        })->sortBy(fn (array $item) => $item['tutor']?->name ?? '')->values();

        return view('chair.feedback.course-tutors', [
            'department' => $department,
            'course' => $course,
            'tutorRows' => $tutorRows,
        ]);
    }

    private function chairDepartmentOrAbort(User $chair): Department
    {
        $dept = $chair->chairedDepartments()->first();
        if (! $dept) {
            abort(403, 'No department assigned.');
        }

        return $dept;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, object>  $groups  keyed by course_id with review_count and avg_overall
     */
    private function weightedOverallFromGroups($groups): ?float
    {
        $totalWeight = 0;
        $sum = 0.0;

        foreach ($groups as $g) {
            $c = (int) $g->review_count;
            if ($c <= 0 || $g->avg_overall === null) {
                continue;
            }
            $sum += (float) $g->avg_overall * $c;
            $totalWeight += $c;
        }

        if ($totalWeight === 0) {
            return null;
        }

        return round($sum / $totalWeight, 2);
    }

    private function aggregateCourseSummaries($courseIds)
    {
        $sumExpr = $this->ratingColumnsSumExpression();

        return TutorEvaluation::query()
            ->whereIn('course_id', $courseIds)
            ->groupBy('course_id')
            ->select('course_id')
            ->selectRaw('COUNT(*) as review_count')
            ->selectRaw("(AVG(($sumExpr) / 9)) as avg_overall");
    }

    private function ratingColumnsSumExpression(): string
    {
        return implode(' + ', [
            'knowledge_rating',
            'clarity_rating',
            'helpfulness_rating',
            'communication_rating',
            'punctuality_rating',
            'method_rating',
            'professionalism_rating',
            'preparedness_rating',
            'satisfaction_rating',
        ]);
    }

    private function aggregateQueryForTutorsInCourse(int $courseId)
    {
        $sumExpr = $this->ratingColumnsSumExpression();

        $q = TutorEvaluation::query()
            ->where('course_id', $courseId)
            ->groupBy('tutor_user_id')
            ->select('tutor_user_id')
            ->selectRaw('COUNT(*) as review_count')
            ->selectRaw('AVG(knowledge_rating) as avg_knowledge_rating')
            ->selectRaw('AVG(clarity_rating) as avg_clarity_rating')
            ->selectRaw('AVG(helpfulness_rating) as avg_helpfulness_rating')
            ->selectRaw('AVG(communication_rating) as avg_communication_rating')
            ->selectRaw('AVG(punctuality_rating) as avg_punctuality_rating')
            ->selectRaw('AVG(method_rating) as avg_method_rating')
            ->selectRaw('AVG(professionalism_rating) as avg_professionalism_rating')
            ->selectRaw('AVG(preparedness_rating) as avg_preparedness_rating')
            ->selectRaw('AVG(satisfaction_rating) as avg_satisfaction_rating')
            ->selectRaw("(AVG(($sumExpr) / 9)) as avg_overall");

        return $q;
    }

    /**
     * @return array<string, float|null>
     */
    private function criteriaFromAggregateRow(object $row): array
    {
        $out = [];
        foreach (TutorEvaluation::RATING_FIELDS as $field) {
            $alias = 'avg_'.$field;
            $val = $row->{$alias} ?? null;
            $out[$field] = $val !== null ? round((float) $val, 2) : null;
        }

        return $out;
    }
}
