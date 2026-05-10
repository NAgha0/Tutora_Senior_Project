<?php

namespace App\Http\Controllers;

use App\Models\TutoringRequest;
use App\Models\TutoringSession;
use App\Services\GamificationService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Str;

class CalendarController extends Controller
{
    public function tutor(): View
    {
        return $this->weekView('tutor');
    }

    public function student(): View
    {
        return $this->weekView('student');
    }

    /**
     * @param  'tutor'|'student'  $role
     */
    private function weekView(string $role): View
    {
        $user = Auth::user();
        $tz = config('app.timezone');

        $anchor = request()->filled('week')
            ? Carbon::parse(request('week'), $tz)->timezone($tz)
            : now()->timezone($tz);

        $weekStart = $anchor->copy()->startOfWeek(Carbon::SUNDAY);
        $rangeStart = $weekStart->copy()->startOfDay();
        $rangeEnd = $weekStart->copy()->addDays(6)->endOfDay();

        $with = ['course', 'tutor'];
        if ($role === 'tutor') {
            $with[] = 'student';
        }

        $q = TutoringSession::query()
            ->with($with)
            ->whereBetween('starts_at', [$rangeStart, $rangeEnd])
            ->where(function ($query) {
                $query->whereIn('status', [
                    TutoringSession::STATUS_SCHEDULED,
                    TutoringSession::STATUS_COMPLETED,
                    TutoringSession::STATUS_CANCELLED,
                ])->orWhereNotNull('no_show_reported_at');
            });

        if ($role === 'student') {
            $q->where('student_user_id', $user->id);
        } else {
            $q->where('tutor_user_id', $user->id);
        }

        $sessions = $q->orderBy('starts_at')->get();

        $days = collect(range(0, 6))->map(function (int $i) use ($weekStart, $sessions, $tz) {
            $day = $weekStart->copy()->addDays($i);
            $key = $day->format('Y-m-d');
            $daySessions = $sessions->filter(
                fn(TutoringSession $s) => $s->starts_at->timezone($tz)->format('Y-m-d') === $key
            );

            return [
                'date' => $day,
                'sessions' => $daySessions->values(),
            ];
        });

        $weekLabel = $weekStart->format('M j') . ' – ' . $weekStart->copy()->addDays(6)->format('M j, Y');
        $prevWeek = $weekStart->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $weekStart->copy()->addWeek()->format('Y-m-d');

        return view("{$role}.calendar", compact('days', 'weekLabel', 'prevWeek', 'nextWeek'));
    }

    public function updateSession(Request $request, TutoringSession $tutoringSession): RedirectResponse
    {
        abort_unless($tutoringSession->tutor_user_id === $request->user()->id, 403);

        $appTz = config('app.timezone');
        $sessionStarted = now($appTz)->gte($tutoringSession->starts_at->copy()->timezone($appTz));
        if ($sessionStarted) {
            return redirect()
                ->back()
                ->withErrors([
                    'session' => 'This session has already started. You can no longer edit details or join from the calendar.',
                ]);
        }

        $validated = $request->validate([
            'description' => ['nullable', 'string', 'max:10000'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $tutoringSession->description = $validated['description'] ?? null;

        if ($tutoringSession->session_mode === TutoringRequest::SESSION_IN_PERSON) {
            $tutoringSession->location = $validated['location'] ?? null;
        }

        if ($tutoringSession->session_mode === TutoringRequest::SESSION_ONLINE && blank($tutoringSession->meeting_link)) {
            $tutoringSession->meeting_link = 'https://meet.jit.si/ndu-tutoring-' . Str::ulid();
        }

        $tutoringSession->save();

        if (
            $request->has('join_meeting') &&
            $tutoringSession->session_mode === TutoringRequest::SESSION_ONLINE &&
            filled($tutoringSession->meeting_link)
        ) {
            return redirect()->away($tutoringSession->meeting_link);
        }

        return redirect()->back();
    }

    public function markNoShow(TutoringSession $session, Request $request, GamificationService $gamification): RedirectResponse
    {
        $user = $request->user();
        $session = DB::transaction(function () use ($session, $user, $gamification) {
            /** @var TutoringSession|null $locked */
            $locked = TutoringSession::query()->lockForUpdate()->find($session->id);
            abort_if(! $locked, 404);

            $isStudent = (int) $locked->student_user_id === (int) $user->id;
            $isTutor = (int) $locked->tutor_user_id === (int) $user->id;
            abort_unless($isStudent || $isTutor, 403);
            abort_unless(in_array($locked->status, [
                TutoringSession::STATUS_SCHEDULED,
                TutoringSession::STATUS_COMPLETED,
            ], true), 403, 'No-show cannot be reported for this session status.');
            abort_if($locked->no_show_reported_at !== null, 422, 'No-show already reported.');
            $appTz = config('app.timezone');
            abort_unless(
                now($appTz)->gte($locked->starts_at->copy()->timezone($appTz)),
                422,
                'No-show can only be reported after session start time.'
            );

            $noShowUserId = $isStudent
                ? (int) $locked->tutor_user_id
                : (int) $locked->student_user_id;

            abort_if($noShowUserId === (int) $user->id, 422, 'You cannot report yourself as no-show.');

            $locked->no_show_reported_by_user_id = $user->id;
            $locked->no_show_user_id = $noShowUserId;
            $locked->no_show_reported_at = now();

            if (
                $noShowUserId === (int) $locked->tutor_user_id &&
                ! $locked->no_show_xp_penalty_applied
            ) {
                $gamification->deductXp(
                    $noShowUserId,
                    20,
                    'Marked as absent for a scheduled tutoring session',
                    (int) $locked->id
                );
                $locked->no_show_xp_penalty_applied = true;
            }

            $locked->save();

            return $locked;
        });

        $route = (int) $request->user()->id === (int) $session->student_user_id ? 'student.calendar' : 'tutor.calendar';

        return redirect()
            ->route($route, ['week' => $session->starts_at->format('Y-m-d')])
            ->with('status', 'No-show has been reported.');
    }

    public function markNoShowWarningSeen(TutoringSession $session, Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless((int) $session->no_show_user_id === (int) $user->id, 403);
        abort_unless($session->no_show_reported_at !== null, 422);

        if ($session->no_show_warning_seen_at === null) {
            $session->no_show_warning_seen_at = now();
            $session->save();
        }

        return redirect()->back();
    }
}
