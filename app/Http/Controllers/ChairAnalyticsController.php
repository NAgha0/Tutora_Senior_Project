<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\TutoringRequest;
use App\Models\TutoringSession;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChairAnalyticsController extends Controller
{
    private const ANALYTICS_MIN_MONTH = '2026-01';

    public function index(): View
    {
        [$department] = $this->chairScope();
        $selectedMonth = $this->selectedMonth();

        return view('chair.analytics.index', [
            'department' => $department,
            'selectedMonth' => $selectedMonth,
            'monthLabel' => Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y'),
            'monthOptions' => $this->monthOptions(),
        ]);
    }

    public function hub(): View
    {
        $payload = $this->buildAnalyticsPayload();

        return view('chair.analytics.hub', [
            ...$payload,
            'tab' => 'overview',
        ]);
    }

    private function normalizeMonthStart(string $selectedMonth): Carbon
    {
        $candidate = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $min = Carbon::createFromFormat('Y-m', self::ANALYTICS_MIN_MONTH)->startOfMonth();
        $max = now()->startOfMonth();

        if ($candidate->lt($min)) {
            return $min;
        }

        if ($candidate->gt($max)) {
            return $max;
        }

        return $candidate;
    }

    private function monthOptions(): array
    {
        $min = Carbon::createFromFormat('Y-m', self::ANALYTICS_MIN_MONTH)->startOfMonth();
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

    public function courses(): View
    {
        $payload = $this->buildAnalyticsPayload();

        return view('chair.analytics.courses', [
            ...$payload,
            'rows' => $payload['courseRows'],
            'chart' => [
                'labels' => $payload['courseRows']->pluck('code')->values()->all(),
                'students' => $payload['courseRows']->pluck('students_count')->values()->all(),
                'tutors' => $payload['courseRows']->pluck('approved_tutors_count')->values()->all(),
                'requests' => $payload['courseRows']->pluck('requests_count')->values()->all(),
                'completed_sessions' => $payload['courseRows']->pluck('completed_sessions_count')->values()->all(),
            ],
            'stats' => [
                'most_students' => $this->extremeBy($payload['courseRows'], 'students_count', true),
                'most_tutors' => $this->extremeBy($payload['courseRows'], 'approved_tutors_count', true),
                'most_requested' => $this->extremeBy($payload['courseRows'], 'requests_count', true),
            ],
        ]);
    }

    public function tutors(): View
    {
        $payload = $this->buildAnalyticsPayload();
        $tutorRows = $payload['tutorRows'];
        $activeTutorRows = $tutorRows
            ->filter(fn (array $row) => (int) ($row['sessions_count'] ?? 0) > 0)
            ->values();

        $mostActive = $this->extremeBy($activeTutorRows->isNotEmpty() ? $activeTutorRows : $tutorRows, 'efficiency_score', true);
        $leastActivePool = $activeTutorRows->isNotEmpty() ? $activeTutorRows : $tutorRows;
        if ($mostActive && $leastActivePool->count() > 1) {
            $leastActivePool = $leastActivePool
                ->reject(fn (array $row) => (int) ($row['tutor_user_id'] ?? 0) === (int) ($mostActive['tutor_user_id'] ?? 0))
                ->values();
        }
        $leastActive = $this->extremeBy($leastActivePool, 'efficiency_score', false);

        return view('chair.analytics.tutors', [
            ...$payload,
            'rows' => $payload['tutorRows'],
            'chart' => [
                'labels' => $payload['tutorRows']->pluck('tutor_name')->values()->all(),
                'sessions' => $payload['tutorRows']->pluck('sessions_count')->values()->all(),
                'students' => $payload['tutorRows']->pluck('students_tutored_count')->values()->all(),
                'completed' => $payload['tutorRows']->pluck('completed_sessions_count')->values()->all(),
                'cancelled' => $payload['tutorRows']->pluck('cancelled_sessions_count')->values()->all(),
            ],
            'stats' => [
                'most_active' => $mostActive,
                'least_active' => $leastActive,
                'most_students' => $this->extremeBy($payload['tutorRows'], 'students_tutored_count', true),
                'most_sessions' => $this->extremeBy($payload['tutorRows'], 'sessions_count', true),
            ],
            'filters' => [
                'course_id' => '',
            ],
        ]);
    }

    public function sessions(): View
    {
        $payload = $this->buildAnalyticsPayload();
        $rows = $payload['sessionsRows'];
        $quiet = $rows->sortBy('sessions')->take(3)->values();
        $active = $rows->sortByDesc('sessions')->take(3)->values();

        return view('chair.analytics.sessions', [
            ...$payload,
            'rows' => $rows,
            'chart' => [
                'labels' => $rows->pluck('date')->values()->all(),
                'requests' => $rows->pluck('requests')->values()->all(),
                'sessions' => $rows->pluck('sessions')->values()->all(),
                'completed' => $rows->pluck('completed')->values()->all(),
                'cancelled' => $rows->pluck('cancelled')->values()->all(),
                'mode_labels' => ['Online', 'In-person'],
                'mode_values' => [
                    $payload['charts']['sessionModes']['online'],
                    $payload['charts']['sessionModes']['in_person'],
                ],
            ],
            'filters' => [
                'start_date' => $payload['monthStart']->toDateString(),
                'end_date' => $payload['monthEnd']->toDateString(),
                'status' => '',
                'course_id' => '',
            ],
            'peakHours' => collect(),
            'lowHours' => collect(),
            'activityDays' => [
                'quiet' => $quiet,
                'active' => $active,
            ],
        ]);
    }

    private function selectedMonth(): string
    {
        $selectedMonth = request('month');
        $selectedMonth = preg_match('/^\d{4}-\d{2}$/', (string) $selectedMonth) ? $selectedMonth : now()->format('Y-m');

        return $this->normalizeMonthStart($selectedMonth)->format('Y-m');
    }

    private function buildAnalyticsPayload(): array
    {
        [$department, $courses] = $this->chairScope();
        $courseIds = $courses->pluck('id');
        $selectedMonth = $this->selectedMonth();
        $monthStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $monthEnd = $monthStart->copy()->endOfMonth();

        $courseRows = $this->courseRows($courses, $monthStart, $monthEnd);
        $tutorRows = $this->tutorRows($courseIds, $monthStart, $monthEnd);
        $sessionsRows = $this->sessionRows($courseIds, $monthStart, $monthEnd);
        $activeCoursesCount = (int) $courseRows->where('is_active', true)->count();
        $inactiveCoursesCount = (int) $courseRows->where('is_active', false)->count();
        $requestCount = (int) DB::table('tutoring_requests')->whereIn('course_id', $courseIds)->whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $sessionCount = (int) DB::table('tutoring_sessions')->whereIn('course_id', $courseIds)->whereBetween('starts_at', [$monthStart, $monthEnd])->count();
        $completedCount = (int) DB::table('tutoring_sessions')->whereIn('course_id', $courseIds)->whereBetween('starts_at', [$monthStart, $monthEnd])->where('status', TutoringSession::STATUS_COMPLETED)->count();
        $cancelledCount = (int) DB::table('tutoring_sessions')->whereIn('course_id', $courseIds)->whereBetween('starts_at', [$monthStart, $monthEnd])->where('status', TutoringSession::STATUS_CANCELLED)->count();
        $funnel = [
            'requested' => $requestCount,
            'accepted' => (int) DB::table('tutoring_requests')
                ->whereIn('course_id', $courseIds)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->whereIn('status', [TutoringRequest::STATUS_ACCEPTED, TutoringRequest::STATUS_SCHEDULED])
                ->count(),
            'completed' => $completedCount,
        ];
        $sessionModeCounts = DB::table('tutoring_sessions')
            ->whereIn('course_id', $courseIds)
            ->whereBetween('starts_at', [$monthStart, $monthEnd])
            ->selectRaw('LOWER(session_mode) as mode, count(*) as c')
            ->groupBy('mode')
            ->pluck('c', 'mode');
        $onlineModeCount = (int) ($sessionModeCounts['online'] ?? 0);
        $inPersonModeCount = (int) (
            ($sessionModeCounts['in_person'] ?? 0)
            + ($sessionModeCounts['in-person'] ?? 0)
            + ($sessionModeCounts['inperson'] ?? 0)
            + ($sessionModeCounts['onsite'] ?? 0)
        );

        return [
            'department' => $department,
            'selectedMonth' => $selectedMonth,
            'monthStart' => $monthStart,
            'monthEnd' => $monthEnd,
            'monthLabel' => $monthStart->format('F Y'),
            'monthReportLabel' => $monthStart->format('F Y').' report',
            'courses' => $courses,
            'coursesCount' => $courseIds->count(),
            'activeCoursesCount' => $activeCoursesCount,
            'inactiveCoursesCount' => $inactiveCoursesCount,
            'requestsCount' => $requestCount,
            'sessionsCount' => $sessionCount,
            'tutorsCount' => (int) DB::table('course_tutors')->whereIn('course_id', $courseIds)->distinct()->count('tutor_user_id'),
            'completedCount' => $completedCount,
            'cancelledCount' => $cancelledCount,
            'courseRows' => $courseRows,
            'tutorRows' => $tutorRows,
            'sessionsRows' => $sessionsRows,
            'peakDay' => $sessionsRows->sortByDesc('requests')->first(),
            'peakHour' => DB::table('tutoring_requests')
                ->whereIn('course_id', $courseIds)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->selectRaw('HOUR(created_at) as h, count(*) as c')
                ->groupBy('h')
                ->orderByDesc('c')
                ->first(),
            'funnel' => $funnel,
            'insightSummary' => $this->buildInsightSummary($courseRows, $tutorRows, $sessionsRows, $funnel),
            'monthOptions' => $this->monthOptions(),
            'charts' => [
                'courses' => [
                    'labels' => $courseRows->pluck('code')->values()->all(),
                    'students' => $courseRows->pluck('students_count')->values()->all(),
                    'tutors' => $courseRows->pluck('approved_tutors_count')->values()->all(),
                    'requests' => $courseRows->pluck('requests_count')->values()->all(),
                    'completed' => $courseRows->pluck('completed_sessions_count')->values()->all(),
                ],
                'tutors' => [
                    'labels' => $tutorRows->pluck('tutor_name')->values()->all(),
                    'sessions' => $tutorRows->pluck('sessions_count')->values()->all(),
                    'completed' => $tutorRows->pluck('completed_sessions_count')->values()->all(),
                    'cancelled' => $tutorRows->pluck('cancelled_sessions_count')->values()->all(),
                ],
                'sessions' => [
                    'labels' => $sessionsRows->pluck('date')->values()->all(),
                    'requests' => $sessionsRows->pluck('requests')->values()->all(),
                    'sessions' => $sessionsRows->pluck('sessions')->values()->all(),
                    'completed' => $sessionsRows->pluck('completed')->values()->all(),
                    'cancelled' => $sessionsRows->pluck('cancelled')->values()->all(),
                ],
                'funnel' => [
                    'labels' => ['Requested', 'Accepted/Scheduled', 'Completed'],
                    'values' => [$funnel['requested'], $funnel['accepted'], $funnel['completed']],
                ],
                'sessionModes' => [
                    'online' => $onlineModeCount,
                    'in_person' => $inPersonModeCount,
                ],
            ],
        ];
    }

    private function chairScope(): array
    {
        $user = Auth::user();
        if (! $user || ! $user->isChair()) {
            abort(403);
        }

        $department = $user->chairedDepartments()->with('courses')->first();
        $courses = $department?->courses ?? collect();

        return [$department, $courses];
    }

    private function extremeBy(Collection $rows, string $key, bool $max): ?array
    {
        if ($rows->isEmpty()) {
            return null;
        }

        $sorted = $rows->sortBy(function (array $row) use ($key, $max) {
            return [$max ? -((int) ($row[$key] ?? 0)) : (int) ($row[$key] ?? 0), mb_strtolower(($row['code'] ?? $row['tutor_name'] ?? '').'')];
        })->values();

        return $sorted->first();
    }

    private function dateLabelsBetween(string $startDate, string $endDate): array
    {
        $labels = [];
        $cursor = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();

        while ($cursor->lte($end)) {
            $labels[] = $cursor->toDateString();
            $cursor->addDay();
        }

        return $labels;
    }

    private function courseRows(Collection $courses, Carbon $monthStart, Carbon $monthEnd): Collection
    {
        return $courses->map(function (Course $course) use ($monthStart, $monthEnd) {
            $students = (int) DB::table('tutoring_sessions')
                ->where('course_id', $course->id)
                ->where('status', TutoringSession::STATUS_SCHEDULED)
                ->whereBetween('starts_at', [$monthStart, $monthEnd])
                ->distinct()
                ->count('student_user_id');
            $approvedTutors = (int) DB::table('course_tutors')->where('course_id', $course->id)->distinct()->count('tutor_user_id');
            $requests = (int) DB::table('tutoring_requests')->where('course_id', $course->id)->whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $sessions = (int) DB::table('tutoring_sessions')
                ->where('course_id', $course->id)
                ->whereBetween('starts_at', [$monthStart, $monthEnd])
                ->count();
            $completedSessions = (int) DB::table('tutoring_sessions')
                ->where('course_id', $course->id)
                ->where('status', TutoringSession::STATUS_COMPLETED)
                ->whereBetween('starts_at', [$monthStart, $monthEnd])
                ->count();
            $balanceDelta = $students - $approvedTutors;
            $balanceStatus = $balanceDelta === 0 ? 'Balanced' : ($balanceDelta > 0 ? 'Shortage' : 'Surplus');

            return [
                'id' => $course->id,
                'code' => $course->code,
                'title' => $course->title,
                'students_count' => $students,
                'approved_tutors_count' => $approvedTutors,
                'requests_count' => $requests,
                'sessions_count' => $sessions,
                'completed_sessions_count' => $completedSessions,
                'demand_supply_gap' => max($requests - $approvedTutors, 0),
                'balance_delta' => $balanceDelta,
                'balance_status' => $balanceStatus,
                'is_active' => $requests > 0 || $sessions > 0 || $approvedTutors > 0,
            ];
        })->sortBy(fn (array $row) => mb_strtolower(trim($row['code'].' '.$row['title'])))->values();
    }

    private function tutorRows(Collection $courseIds, Carbon $monthStart, Carbon $monthEnd): Collection
    {
        $tutorIds = DB::table('course_tutors')->whereIn('course_id', $courseIds)->pluck('tutor_user_id')->unique()->values();
        $users = DB::table('users')->whereIn('id', $tutorIds)->select('id', 'name', 'last_name')->get()->keyBy('id');
        $courseCounts = DB::table('course_tutors')->whereIn('course_id', $courseIds)->selectRaw('tutor_user_id, count(distinct course_id) as c')->groupBy('tutor_user_id')->pluck('c', 'tutor_user_id');
        $studentCounts = DB::table('tutoring_requests')
            ->whereIn('course_id', $courseIds)
            ->whereIn('tutor_user_id', $tutorIds)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->selectRaw('tutor_user_id, count(distinct student_user_id) as c')
            ->groupBy('tutor_user_id')
            ->pluck('c', 'tutor_user_id');
        $sessionRows = DB::table('tutoring_sessions')
            ->whereIn('course_id', $courseIds)
            ->whereIn('tutor_user_id', $tutorIds)
            ->whereBetween('starts_at', [$monthStart, $monthEnd])
            ->selectRaw(
                "tutor_user_id,
                count(*) as sessions_count,
                sum(case when status = ? then 1 else 0 end) as completed_count,
                sum(case when status = ? then 1 else 0 end) as cancelled_count,
                sum(case when no_show_user_id = tutor_user_id and no_show_reported_at is not null then 1 else 0 end) as no_show_count",
                [TutoringSession::STATUS_COMPLETED, TutoringSession::STATUS_CANCELLED]
            )
            ->groupBy('tutor_user_id')
            ->get()
            ->keyBy('tutor_user_id');
        $ratingRows = DB::table('tutor_evaluations')
            ->whereIn('course_id', $courseIds)
            ->whereIn('tutor_user_id', $tutorIds)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->selectRaw('tutor_user_id, avg((knowledge_rating + clarity_rating + helpfulness_rating + communication_rating + punctuality_rating + method_rating + professionalism_rating + preparedness_rating + satisfaction_rating) / 9) as avg_rating')
            ->groupBy('tutor_user_id')
            ->pluck('avg_rating', 'tutor_user_id');
        $xpRows = DB::table('tutor_profiles')->whereIn('user_id', $tutorIds)->pluck('xp', 'user_id');
        $badgeRows = DB::table('tutor_badges')->whereIn('user_id', $tutorIds)->selectRaw('user_id, count(*) as c')->groupBy('user_id')->pluck('c', 'user_id');

        return $tutorIds->map(function ($tutorId) use ($users, $courseCounts, $studentCounts, $sessionRows, $ratingRows, $xpRows, $badgeRows) {
            $session = $sessionRows->get($tutorId);
            $sessionsCount = (int) ($session->sessions_count ?? 0);
            $completedCount = (int) ($session->completed_count ?? 0);
            $avgRating = isset($ratingRows[$tutorId]) ? (float) $ratingRows[$tutorId] : 0.0;

            return [
                'tutor_user_id' => (int) $tutorId,
                'tutor_name' => trim((string) (($users[$tutorId]->name ?? '').' '.($users[$tutorId]->last_name ?? ''))) ?: 'Unknown tutor',
                'assigned_courses_count' => (int) ($courseCounts[$tutorId] ?? 0),
                'students_tutored_count' => (int) ($studentCounts[$tutorId] ?? 0),
                'sessions_count' => $sessionsCount,
                'completed_sessions_count' => $completedCount,
                'cancelled_sessions_count' => (int) ($session->cancelled_count ?? 0),
                'no_show_count' => (int) ($session->no_show_count ?? 0),
                'average_rating' => $avgRating > 0 ? round($avgRating, 2) : null,
                'xp' => (int) ($xpRows[$tutorId] ?? 0),
                'badges_count' => (int) ($badgeRows[$tutorId] ?? 0),
                'efficiency_score' => $sessionsCount > 0 ? round((($completedCount / $sessionsCount) * 75) + (($avgRating / 5) * 25), 1) : 0.0,
            ];
        })->sortBy(fn (array $row) => mb_strtolower($row['tutor_name']))->values();
    }

    private function sessionRows(Collection $courseIds, Carbon $monthStart, Carbon $monthEnd): Collection
    {
        $labels = $this->dateLabelsBetween($monthStart->toDateString(), $monthEnd->toDateString());
        $requestRows = DB::table('tutoring_requests')
            ->whereIn('course_id', $courseIds)
            ->whereBetween('created_at', [$monthStart->copy()->startOfDay(), $monthEnd->copy()->endOfDay()])
            ->selectRaw('DATE(created_at) as d, count(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');
        $sessionRows = DB::table('tutoring_sessions')
            ->whereIn('course_id', $courseIds)
            ->whereBetween('starts_at', [$monthStart->copy()->startOfDay(), $monthEnd->copy()->endOfDay()])
            ->selectRaw('DATE(starts_at) as d, count(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');
        $completedRows = DB::table('tutoring_sessions')
            ->whereIn('course_id', $courseIds)
            ->where('status', TutoringSession::STATUS_COMPLETED)
            ->whereBetween('starts_at', [$monthStart->copy()->startOfDay(), $monthEnd->copy()->endOfDay()])
            ->selectRaw('DATE(starts_at) as d, count(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');
        $cancelledRows = DB::table('tutoring_sessions')
            ->whereIn('course_id', $courseIds)
            ->where('status', TutoringSession::STATUS_CANCELLED)
            ->whereBetween('starts_at', [$monthStart->copy()->startOfDay(), $monthEnd->copy()->endOfDay()])
            ->selectRaw('DATE(starts_at) as d, count(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');

        return collect($labels)->map(fn (string $date) => [
            'date' => $date,
            'requests' => (int) ($requestRows[$date] ?? 0),
            'sessions' => (int) ($sessionRows[$date] ?? 0),
            'completed' => (int) ($completedRows[$date] ?? 0),
            'cancelled' => (int) ($cancelledRows[$date] ?? 0),
        ]);
    }

    private function buildInsightSummary(Collection $courseRows, Collection $tutorRows, Collection $sessionsRows, array $funnel): array
    {
        $topGap = $this->extremeBy($courseRows, 'demand_supply_gap', true);
        $topTutor = $this->extremeBy($tutorRows, 'efficiency_score', true);
        $peakDay = $sessionsRows->sortByDesc('requests')->first();
        $completionRate = $funnel['requested'] > 0 ? round(($funnel['completed'] / $funnel['requested']) * 100, 1) : 0.0;

        return [
            'headline' => 'Department insights based on the selected monthly tutoring activity.',
            'bullets' => [
                $topGap ? "Largest demand vs supply gap: {$topGap['code']} ({$topGap['demand_supply_gap']})." : 'No demand-supply gap found yet.',
                $topTutor ? "Highest tutor efficiency: {$topTutor['tutor_name']} ({$topTutor['efficiency_score']})." : 'Tutor efficiency is not available yet.',
                $peakDay ? "Peak request day this month: {$peakDay['date']} ({$peakDay['requests']} requests)." : 'No peak day signal yet.',
                "Request-to-completion conversion: {$completionRate}%.",
            ],
        ];
    }
}
