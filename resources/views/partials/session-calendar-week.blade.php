{{--
    Expects: $days (collection of { date: Carbon, sessions }), $weekLabel, $prevWeek, $nextWeek, $calendarRouteName
    Optional: $calendarSessionEditable, $calendarSessionUpdateBase (tutor)
--}}
@php
    $calendarSessionEditable = $calendarSessionEditable ?? false;
    $calendarSessionUpdateBase = $calendarSessionUpdateBase ?? '';
    $calendarModalCounterpartyLabel = $calendarModalCounterpartyLabel ?? 'Tutor';
    $g0 = 6 * 60;
    $g1 = 24 * 60;
    $totalM = $g1 - $g0;
    $calTz = config('app.timezone');
    $calViewerId = (int) (auth()->id() ?? 0);
@endphp

<style>
    .cal-week-shell {
        max-width: 1040px;
        margin: 0 auto;
    }

    .cal-week-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }

    .cal-page-title {
        font-size: 20px;
        font-weight: 850;
        color: var(--text, #0f172a);
        letter-spacing: -0.03em;
    }

    .cal-week-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .cal-week-label {
        min-height: 32px;
        padding: 0 12px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #bfdbfe;
        color: #2563eb;
        font-size: 12px;
        font-weight: 800;
    }

    .cal-week-nav {
        min-height: 32px;
        padding: 0 12px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        background: #fff;
        border: 1px solid #dbeafe;
        color: #2563eb;
        font-size: 12px;
        font-weight: 800;
        transition: background-color .18s ease, border-color .18s ease, transform .18s ease;
    }

    .cal-week-nav:hover {
        background: #ffffff;
        border-color: #bfdbfe;
        color: #1d4ed8;
        transform: translateY(-1px);
    }

    .cal-tg-wrap {
        background: var(--surface, #fff);
        border-radius: 18px;
        border: 1px solid var(--border, #f3f4f6);
        box-shadow: 0 14px 35px -30px rgba(15, 23, 42, .45);
        overflow-x: auto;
        max-width: 100%;
    }

    .cal-tg-head,
    .cal-tg-body {
        display: grid;
        grid-template-columns: 42px repeat(7, minmax(82px, 1fr));
        min-width: 760px;
    }

    .cal-tg-head {
        border-bottom: 1px solid var(--border, #f3f4f6);
        background: #f3f4f6;
    }

    .cal-tg-corner {
        min-height: 38px;
    }

    .cal-tg-dayhead {
        padding: 8px 5px;
        text-align: center;
        font-size: 9px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: .04em;
        border-left: 1px solid #e2e8f0;
    }

    .cal-tg-dayhead span {
        display: block;
        font-size: 12px;
        font-weight: 900;
        color: var(--text, #0f172a);
        text-transform: none;
        letter-spacing: 0;
        margin-top: 2px;
    }

    .cal-tg-body {
        height: 460px;
    }

    .cal-tg-ruler {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
        border-right: 1px solid var(--border, #f3f4f6);
        background: #f3f4f6;
    }

    .cal-tg-ruler-slot {
        flex: 1 1 0;
        min-height: 0;
        display: flex;
        align-items: flex-start;
        justify-content: flex-end;
        padding: 2px 5px 0 0;
        font-size: 9px;
        font-weight: 700;
        color: #94a3b8;
        line-height: 1;
        border-top: 1px solid #e2e8f0;
    }

    .cal-tg-ruler-slot:first-child {
        border-top: none;
    }

    .cal-tg-col {
        position: relative;
        height: 100%;
        min-height: 0;
        border-left: 1px solid #e2e8f0;
        background: repeating-linear-gradient(
            to bottom,
            #fff 0px,
            #fff 24px,
            #f3f4f6 24px,
            #f3f4f6 25px
        );
        background-size: 100% 25px;
    }

    .cal-tg-block {
        position: absolute;
        left: 3px;
        right: 3px;
        width: auto;
        height: auto;
        min-height: 18px;
        max-height: none;
        display: block;
        box-sizing: border-box;
        padding: 3px 5px;
        font-size: 9px;
        line-height: 1.15;
        overflow: hidden;
        z-index: 1;
        cursor: pointer;
        text-align: left;
        color: inherit;
        border-radius: 7px;
        border: 1px solid transparent;
        transition: transform .16s ease, box-shadow .18s ease, filter .18s ease;
    }

    .cal-tg-block:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px -14px rgba(15, 23, 42, .45);
        filter: saturate(1.05);
    }

    .cal-tg-block > * {
        margin: 0;
        pointer-events: none;
    }

    .cal-tg-block > * + * {
        margin-top: 1px;
    }

    .cal-tg-block:focus {
        outline: 2px solid var(--blue, #2563eb);
        outline-offset: 1px;
    }

    .cal-tg-block--sess-online {
        background: #2563eb;
        border-color: #1d4ed8;
    }

    .cal-tg-block--sess-inperson {
        background: #db2777;
        border-color: #be185d;
    }

    .cal-tg-block--no-show-warning {
        background: #fef9c3;
        border-color: #fde047;
    }

    .cal-tg-block--sess-cancelled {
        background: #64748b;
        border-color: #475569;
    }

    .cal-tg-b-course {
        font-weight: 850;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cal-tg-b-time {
        font-weight: 750;
        color: rgba(255, 255, 255, .95);
        white-space: nowrap;
    }

    .cal-tg-b-meta {
        color: rgba(255, 255, 255, .82);
        word-break: break-word;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cal-tg-block--no-show-warning .cal-tg-b-course,
    .cal-tg-block--no-show-warning .cal-tg-b-time,
    .cal-tg-block--no-show-warning .cal-tg-b-meta {
        color: #713f12;
    }

    @media (max-width: 760px) {
        .cal-week-shell {
            max-width: 100%;
        }

        .cal-tg-body {
            height: 420px;
        }
    }
</style>

<div class="cal-week-shell">
    <div class="cal-week-top">
        <h1 class="cal-page-title mb-0">Session Calendar</h1>

        <div class="cal-week-actions">
            <span class="cal-week-label">{{ $weekLabel }}</span>
            <a href="{{ route($calendarRouteName, ['week' => $prevWeek]) }}" class="cal-week-nav">← Prev</a>
            <a href="{{ route($calendarRouteName, ['week' => $nextWeek]) }}" class="cal-week-nav">Next →</a>
        </div>
    </div>

    <div class="cal-tg-wrap">
        <div class="cal-tg-head">
            <div class="cal-tg-corner"></div>

            @foreach ($days as $day)
                <div class="cal-tg-dayhead">
                    {{ $day['date']->format('D') }}
                    <span>{{ $day['date']->format('M j') }}</span>
                </div>
            @endforeach
        </div>

        <div class="cal-tg-body">
            <div class="cal-tg-ruler">
                @for ($h = 6; $h < 24; $h++)
                    <div class="cal-tg-ruler-slot">
                        {{ \Carbon\Carbon::createFromTime($h, 0)->format('g A') }}
                    </div>
                @endfor
            </div>

            @foreach ($days as $day)
                <div class="cal-tg-col">
                    @foreach ($day['sessions'] as $session)
                        @php
                            $startM = $session->starts_at->hour * 60 + $session->starts_at->minute;
                            $durationM = max(1, $session->starts_at->diffInMinutes($session->ends_at));
                            $endM = $startM + $durationM;

                            $ds = max($startM, $g0);
                            $de = min($endM, $g1);
                            $sessionVisible = $ds < $de;

                            if ($sessionVisible) {
                                $topPct = (($ds - $g0) / $totalM) * 100;
                                $heightPct = max(2, (($de - $ds) / $totalM) * 100);
                                $bottomPct = 100 - $topPct - $heightPct;
                                $blockStyle = 'top: ' . $topPct . '%; bottom: ' . $bottomPct . '%;';

                                $modeRaw = (string) ($session->session_mode ?? '');
                                $modeLower = strtolower(trim(str_replace(['-', ' '], '_', $modeRaw)));
                                $isInPersonMode = in_array($modeLower, [
                                    'in_person',
                                    'inperson',
                                    'onsite',
                                ], true);
                                $isNoShowTarget = (int) ($session->no_show_user_id ?? 0) === $calViewerId;
                                $isNoShowReported = $session->no_show_reported_at !== null;
                                $viewerReportedNoShow = $isNoShowReported
                                    && (int) ($session->no_show_reported_by_user_id ?? 0) === $calViewerId;
                                $viewerIsStudent = (int) ($session->student_user_id ?? 0) === $calViewerId;
                                $noShowTargetRole = (int) ($session->no_show_user_id ?? 0) === (int) ($session->tutor_user_id ?? 0)
                                    ? 'tutor'
                                    : ((int) ($session->no_show_user_id ?? 0) === (int) ($session->student_user_id ?? 0)
                                        ? 'student'
                                        : '');
                                $tutorMarkedNoShowForViewer = $viewerIsStudent
                                    && $isNoShowReported
                                    && (int) ($session->no_show_user_id ?? 0) === (int) ($session->tutor_user_id ?? 0);
                                $tutorPenaltyAppliesToViewer = $isNoShowTarget
                                    && (int) ($session->no_show_user_id ?? 0) === (int) ($session->tutor_user_id ?? 0)
                                    && (bool) ($session->no_show_xp_penalty_applied ?? false);

                                $isCancelledSession = $session->status === \App\Models\TutoringSession::STATUS_CANCELLED;

                                if ($isCancelledSession) {
                                    $sessVisualClass = 'cal-tg-block--sess-cancelled';
                                } elseif ($isNoShowTarget || $viewerReportedNoShow) {
                                    $sessVisualClass = 'cal-tg-block--no-show-warning';
                                } else {
                                    $sessVisualClass = $isInPersonMode
                                        ? 'cal-tg-block--sess-inperson'
                                        : 'cal-tg-block--sess-online';
                                }

                                $modeLabel = $isInPersonMode
                                    ? 'In person'
                                    : (($modeLower === 'online' || $modeRaw === '')
                                        ? ($modeRaw === '' ? '—' : 'Online')
                                        : ($modeRaw !== '' ? $modeRaw : '—'));

                                $st = $session->effectiveStatus();
                                $statusLabel = $st !== '' ? str_replace('_', ' ', ucfirst($st)) : '—';

                                $startsCal = $session->starts_at->timezone($calTz);
                                $endsCal = $session->ends_at->timezone($calTz);

                                $descAttr = e($session->description ?? '');
                                $descAttr = str_replace(["\r\n", "\r", "\n"], '&#10;', $descAttr);

                                $calPartyName = $calendarModalCounterpartyLabel === 'Student'
                                    ? trim((string) ($session->student?->name ?? '').' '.(string) ($session->student?->last_name ?? ''))
                                    : trim((string) ($session->tutor?->name ?? '').' '.(string) ($session->tutor?->last_name ?? ''));
                                $calPartyName = $calPartyName !== '' ? $calPartyName : '—';

                                $reportWindowOpen = now($calTz)->gte(
                                    $session->starts_at->copy()->timezone($calTz)
                                );
                                $sessionPassed = $reportWindowOpen;
                                $canReportNoShowStatus = in_array($session->status, [
                                    \App\Models\TutoringSession::STATUS_SCHEDULED,
                                    \App\Models\TutoringSession::STATUS_COMPLETED,
                                ], true);
                                $canReportNoShow = $canReportNoShowStatus
                                    && $reportWindowOpen
                                    && $session->no_show_reported_at === null
                                    && in_array($calViewerId, [(int) $session->student_user_id, (int) $session->tutor_user_id], true);
                            }
                        @endphp

                        @if ($sessionVisible)
                            <div class="cal-tg-block {{ $sessVisualClass }}"
                                style="{{ $blockStyle }}"
                                tabindex="0"
                                role="button"
                                data-bs-toggle="modal"
                                data-bs-target="#calSessionModal"
                                data-session-id="{{ $session->id }}"
                                data-course-code="{{ e($session->course->code ?? '') }}"
                                data-course-title="{{ e($session->course->title ?? '') }}"
                                data-counterparty-name="{{ e($calPartyName) }}"
                                data-session-date="{{ e($startsCal->format('l, M j, Y')) }}"
                                data-start-time="{{ e($startsCal->format('g:i A')) }}"
                                data-end-time="{{ e($endsCal->format('g:i A')) }}"
                                data-starts-at-iso="{{ e($startsCal->toIso8601String()) }}"
                                data-session-passed="{{ $sessionPassed ? '1' : '0' }}"
                                data-is-cancelled="{{ $isCancelledSession ? '1' : '0' }}"
                                data-session-mode="{{ e($modeLabel) }}"
                                data-session-mode-raw="{{ e($modeRaw) }}"
                                data-status="{{ e($statusLabel) }}"
                                data-meeting-link="{{ e($session->meeting_link ?? '') }}"
                                data-description="{{ $descAttr }}"
                                data-location="{{ e($session->location ?? '') }}"
                                data-can-report-no-show="{{ $canReportNoShow ? '1' : '0' }}"
                                data-no-show-reported="{{ $isNoShowReported ? '1' : '0' }}"
                                data-no-show-target-for-viewer="{{ $isNoShowTarget ? '1' : '0' }}"
                                data-no-show-target-role="{{ $noShowTargetRole }}"
                                data-tutor-no-show-for-viewer="{{ $tutorMarkedNoShowForViewer ? '1' : '0' }}"
                                data-no-show-penalty-for-viewer="{{ $tutorPenaltyAppliesToViewer ? '1' : '0' }}"
                                data-no-show-url="{{ route('sessions.no-show', ['session' => $session->id]) }}">

                                <div class="cal-tg-b-course">
                                    {{ $session->course->code ?? '—' }} — {{ $session->course->title ?? '—' }}
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</div>
