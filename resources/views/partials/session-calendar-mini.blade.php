{{-- Expects $sessionCalendarDates: list of Y-m-d strings for days with scheduled sessions. --}}
@php
    $monthStart = now()->startOfMonth();
    $daysInMonth = $monthStart->daysInMonth;
    $pad = $monthStart->dayOfWeek;
    $dates = collect($sessionCalendarDates ?? []);
@endphp
<style>
    .mini-cal-weekdays {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 2px;
        margin-bottom: 6px;
        font-size: 9px;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        text-align: center;
    }

    .mini-cal-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
    }

    .mini-cal-cell {
        min-height: 30px;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 600;
        color: #334155;
        position: relative;
    }

    .mini-cal-cell.mini-cal-empty {
        visibility: hidden;
        min-height: 0;
    }

    .mini-cal-cell.mini-cal-today {
        background: #ffffff;
        color: var(--blue, #1a56db);
        box-shadow: inset 0 0 0 1px rgba(26, 86, 219, 0.25);
    }

    .mini-cal-cell.mini-cal-sess:not(.mini-cal-today) {
        background: #f3f4f6;
    }

    .mini-cal-dot {
        display: inline-block;
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: var(--blue, #1a56db);
        margin-top: 2px;
        flex-shrink: 0;
    }
</style>
<div class="mini-cal-weekdays">
    <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
</div>
<div class="mini-cal-grid">
    @for ($i = 0; $i < $pad; $i++)
        <div class="mini-cal-cell mini-cal-empty"></div>
    @endfor
    @for ($d = 1; $d <= $daysInMonth; $d++)
        @php
            $cellDate = $monthStart->copy()->day($d);
            $dateStr = $cellDate->format('Y-m-d');
            $isToday = $cellDate->isToday();
            $hasSession = $dates->containsStrict($dateStr);
        @endphp
        <div class="mini-cal-cell {{ $isToday ? 'mini-cal-today' : '' }} {{ $hasSession ? 'mini-cal-sess' : '' }}">
            <span>{{ $d }}</span>
            @if ($hasSession)
                <span class="mini-cal-dot" title="Scheduled session"></span>
            @endif
        </div>
    @endfor
</div>
