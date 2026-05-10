@extends('layouts.app')

@section('title', 'Tutor Availability — Tutora')

@section('content')
@php
    $oldStart = old('start_time');
    $oldEnd = old('end_time');

    $parseTimeParts = function ($time) {
        if (!$time || !preg_match('/^\d{2}:\d{2}$/', $time)) {
            return ['hour' => '', 'minute' => '', 'period' => ''];
        }
        [$h, $m] = explode(':', $time);
        $h = (int) $h; $m = (int) $m;
        $period = $h >= 12 ? 'pm' : 'am';
        $displayHour = $h % 12; if ($displayHour === 0) $displayHour = 12;
        return [
            'hour' => str_pad((string) $displayHour, 2, '0', STR_PAD_LEFT),
            'minute' => str_pad((string) $m, 2, '0', STR_PAD_LEFT),
            'period' => $period,
        ];
    };

    $startParts = $parseTimeParts($oldStart);
    $endParts = $parseTimeParts($oldEnd);
    $oldDays = array_map('strval', old('day_of_week', []));
    $incomingRequestsBadge = isset($data) ? ($data['incomingRequestsCount'] ?? null) : null;
@endphp

<style>
  .tutor-availability-index.tu-page-shell {
    background: #f3f4f6;
  }

  .tutor-availability-index .tu-main-shell {
    --ink: var(--color-sidebar-navy, #0f172a);
    --ink-2: rgba(15, 23, 42, 0.78);
    --ink-3: rgba(15, 23, 42, 0.52);
    color: var(--ink);
    background: #f3f4f6;
    border-radius: 16px;
  }

  .tutor-availability-index .tu-main-shell .tu-card.tu-blue-stat-border {
    border: 3px solid var(--blue-300);
  }

  .tutor-availability-index .tu-main-shell .tu-card.tu-blue-stat-border:hover {
    border-color: var(--blue-400);
  }

  .tutor-availability-index .tu-main-shell .tu-card.tu-availability-slots-card,
  .tutor-availability-index .tu-main-shell .tu-card.tu-availability-slots-card:hover {
    border: none;
  }

  /* Space the summary + filter card from the add/list card below. */
  .tutor-availability-index .tu-main-shell > .tu-card.tu-blue-stat-border.tu-avail-summary-card {
    margin-bottom: 1.5rem;
  }

  .tu-avail-summary-card .tu-avail-summary-head {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
  }

  .tu-avail-summary-card .tu-stat-copy p:first-child {
    font-size: 11px;
    color: var(--ink-3);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }

  .tu-avail-summary-card .tu-avail-count-main {
    font-size: 20px;
    font-weight: 800;
    line-height: 1.1;
    color: var(--blue-700, #1d4ed8);
    margin-top: 2px;
    display: inline-block;
    text-shadow: 0 1px 0 rgba(255, 255, 255, 0.75);
  }

  .tutor-availability-index .tu-avail-summary-card {
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    box-shadow: 0 10px 28px -18px rgba(30, 64, 175, 0.35);
  }

  .tu-btn-soft-logout-blue {
    background: #2563eb;
    color: #ffffff;
    border: 1px solid #1d4ed8;
  }

  .tu-btn-soft-logout-blue:hover {
    background: #1d4ed8;
    color: #fff;
    box-shadow: 0 8px 18px -12px rgba(30, 58, 138, 0.45);
  }

  .tu-select, .tu-input {
    width:100%; font-size:13px; border:1px solid #e2e8f0; background:#fff;
    border-radius:11px; padding:9px 11px; color:var(--ink); font-weight:500;
    transition:border-color .2s, box-shadow .2s, background-color .2s;
    appearance:none; -webkit-appearance:none;
  }
  .tu-select {
    background-image:url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat:no-repeat;
    background-position:right 10px center;
    background-size:14px;
    padding-right:32px;
  }
  .tu-select:hover, .tu-input:hover { border-color:#cbd5e1; }
  .tu-select:focus, .tu-input:focus {
    outline:none;
    border-color:var(--blue);
    box-shadow:0 0 0 3px rgba(37,99,235,.15);
    background-color:#fff;
  }

  .tu-cta {
    transition:transform .2s, box-shadow .25s, background-color .2s;
    background:linear-gradient(135deg, var(--blue) 0%, var(--blue-600) 100%);
  }
  .tu-cta:hover {
    transform:translateY(-1.5px);
    box-shadow:0 12px 24px -10px rgba(37,99,235,.55);
  }

  .tutor-availability-index .tu-avail-slots-toolbar #tu-avail-filter-clear {
    color: #1e3a8a;
    border-color: #bfdbfe;
    background: #eff6ff;
  }
  .tutor-availability-index .tu-avail-slots-toolbar #tu-avail-filter-clear:hover {
    color: #1e40af;
    border-color: #93c5fd;
    background: #dbeafe;
  }

  .tu-badge { display:inline-flex; align-items:center; padding:3px 9px; border-radius:999px; font-size:10.5px; font-weight:700; letter-spacing:.02em; }
  .tu-badge-weekly { background:var(--blue-50); color:var(--blue); }
  .tu-badge-specific { background:#dbeafe; color:#1d4ed8; }

  .tu-day-check {
    display:flex; align-items:center; gap:7px; padding:8px 10px; border-radius:11px;
    border:1.5px solid #e2e8f0; background:#fff; font-size:12.5px; color:var(--ink-2); font-weight:500;
    cursor:pointer; transition:all .2s; user-select:none;
  }
  .tu-day-check:hover { border-color:var(--blue-400); background:var(--blue-50); color:var(--blue); transform:translateY(-1px); }
  .tu-day-check input { accent-color:var(--blue); width:14px; height:14px; cursor:pointer; }
  .tu-day-check:has(input:checked) { background:var(--blue-50); border-color:var(--blue); color:var(--blue); font-weight:600; }

  .tutor-availability-index .tu-availability-slots-card {
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    box-shadow: 0 16px 30px -26px rgba(15, 23, 42, 0.45);
  }

  .tutor-availability-index #tu-availability-slots-table thead th {
    background: #eff6ff;
    color: #1e3a8a;
  }

  .tutor-availability-index #tu-availability-slots-table tbody tr:nth-child(odd) {
    background: #fcfdff;
  }

  .tutor-availability-index #tu-availability-slots-table tbody tr:hover {
    background: #f0f7ff;
  }

  .tutor-availability-index .tu-empty-state {
    color: #1e3a8a;
  }

  .tutor-availability-index .tu-avail-slot-row button[data-confirm-variant="danger"] {
    color: #b91c1c;
    border-color: #fecaca;
    background: #fff5f5;
  }

  .tutor-availability-index .tu-avail-slot-row button[data-confirm-variant="danger"]:hover {
    color: #991b1b;
    border-color: #fca5a5;
    background: #fee2e2;
  }

  .tutor-availability-index .tu-start-time-label {
    color: #166534;
  }

  .tutor-availability-index .tu-end-time-label {
    color: #b91c1c;
  }

  .tutor-availability-index .tu-start-time-grid .tu-select {
    border-color: #86efac;
    background-color: #f0fdf4;
  }

  .tutor-availability-index .tu-start-time-grid .tu-select:hover {
    border-color: #4ade80;
    background-color: #dcfce7;
  }

  .tutor-availability-index .tu-start-time-grid .tu-select:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
    background-color: #ffffff;
  }

  .tutor-availability-index .tu-end-time-grid .tu-select {
    border-color: #fca5a5;
    background-color: #fef2f2;
  }

  .tutor-availability-index .tu-end-time-grid .tu-select:hover {
    border-color: #f87171;
    background-color: #fee2e2;
  }

  .tutor-availability-index .tu-end-time-grid .tu-select:focus {
    border-color: #ef4444;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
    background-color: #ffffff;
  }
</style>

<div class="tu-page-shell tutor-availability-index">
    @include('tutor.partials.sidebar')

    <main class="tu-main-shell">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open"
                        class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="tu-title">Tutor Availability</h1>
                    <p class="tu-subtitle">Set when you are available for tutoring sessions.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('tutor.dashboard') }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>
                <a href="{{ route('logout') }}" class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        @if (session('success') || $errors->any())
            <div class="tu-inline-alerts">
                @if (session('success'))
                    <div class="tu-in tu-alert-success rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        {{ session('success') }}
                    </div>
                @endif
            </div>
        @endif

        <div class="tu-card tu-blue-stat-border tu-in tu-d-2 tu-avail-summary-card p-4 lg:p-5">
            <div class="flex flex-col xl:flex-row xl:items-start xl:justify-between gap-5">
                <div class="tu-avail-summary-head shrink-0">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="clock" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-stat-copy min-w-0">
                        <p>Total availability slots</p>
                        <span class="tu-avail-count-main">{{ $availabilities->count() }}</span>
                    </div>
                </div>

                <div class="tu-avail-slots-toolbar flex flex-row flex-wrap items-end gap-3 flex-1 min-w-0 justify-end">
                    <label for="tu-avail-filter-date" class="sr-only">Day on calendar</label>
                    <input type="date" id="tu-avail-filter-date" class="tu-input w-auto min-w-[10.5rem] max-w-[11.5rem]" autocomplete="off" title="Day on calendar">
                    <button type="button" id="tu-avail-filter-clear" class="tu-btn-soft inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs text-slate-600 border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300 rounded-xl font-semibold shrink-0">
                        <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> Clear filter
                    </button>
                </div>
            </div>
        </div>

        <div id="tu-availability-slots-card" class="tu-card tu-availability-slots-card tu-in tu-d-3 p-0 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 lg:divide-x divide-slate-100">
                <div class="lg:col-span-3 p-4 lg:p-5 border-b lg:border-b-0 border-slate-200">
                    <div class="tu-card-header !mb-0 !pb-0 border-0">
                        <div class="tu-card-header-left">
                            <span class="tu-section-icon tu-bg-blue-50">
                                <i data-lucide="calendar-plus" class="w-4 h-4 tu-text-blue"></i>
                            </span>
                            <div class="tu-card-copy">
                                <h2>Add availability</h2>
                                <p>Create one-time or recurring slots.</p>
                            </div>
                        </div>
                    </div>

                    <form id="availability-form" method="POST" action="{{ route('tutor.availability.store') }}" class="flex flex-col gap-3.5 mt-4">
                        @csrf

                        <div>
                            <label class="block text-[11px] font-semibold text-[var(--ink)] mb-1.5 uppercase tracking-wide">Availability type</label>
                            <select id="type" name="type" class="tu-select @error('type') border-rose-200 @enderror" required>
                                <option value="specific" {{ old('type', 'specific') === 'specific' ? 'selected' : '' }}>Specific date</option>
                                <option value="weekly" {{ old('type') === 'weekly' ? 'selected' : '' }}>Weekly repeat</option>
                            </select>
                            @error('type')<p class="text-[11px] text-rose-700 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div id="specific-date-group">
                            <label class="block text-[11px] font-semibold text-[var(--ink)] mb-1.5 uppercase tracking-wide">Date</label>
                            <input type="date" id="available_date" name="available_date" value="{{ old('available_date') }}" class="tu-input @error('available_date') border-rose-200 @enderror">
                            @error('available_date')<p class="text-[11px] text-rose-700 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div id="day-of-week-group" class="hidden">
                            <label class="block text-[11px] font-semibold text-[var(--ink)] mb-1.5 uppercase tracking-wide">Days of week</label>
                            <div class="grid grid-cols-1 gap-2">
                                @foreach ($daysOfWeek as $value => $label)
                                    <label class="tu-day-check">
                                        <input type="checkbox" name="day_of_week[]" id="day_{{ $value }}" value="{{ $value }}"
                                            {{ in_array((string) $value, $oldDays, true) ? 'checked' : '' }}>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('day_of_week')<p class="text-[11px] text-rose-700 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="tu-start-time-label block text-[11px] font-semibold mb-1.5 uppercase tracking-wide">Start time</label>
                            <input type="hidden" name="start_time" id="start_time" value="{{ $oldStart }}">
                            <div class="tu-start-time-grid grid grid-cols-3 gap-2">
                                <select id="start_hour" class="tu-select">
                                    <option value="" disabled {{ $startParts['hour'] === '' ? 'selected' : '' }} hidden>Hour</option>
                                    @foreach (['01','02','03','04','05','06','07','08','09','10','11','12'] as $hour)
                                        <option value="{{ $hour }}" {{ $startParts['hour'] === $hour ? 'selected' : '' }}>{{ $hour }}</option>
                                    @endforeach
                                </select>
                                <select id="start_minute" class="tu-select">
                                    <option value="" disabled {{ $startParts['minute'] === '' ? 'selected' : '' }} hidden>Min</option>
                                    @foreach (['00','15','30','45'] as $minute)
                                        <option value="{{ $minute }}" {{ $startParts['minute'] === $minute ? 'selected' : '' }}>{{ $minute }}</option>
                                    @endforeach
                                </select>
                                <select id="start_period" class="tu-select">
                                    <option value="" disabled {{ $startParts['period'] === '' ? 'selected' : '' }} hidden>AM/PM</option>
                                    <option value="am" {{ $startParts['period'] === 'am' ? 'selected' : '' }}>AM</option>
                                    <option value="pm" {{ $startParts['period'] === 'pm' ? 'selected' : '' }}>PM</option>
                                </select>
                            </div>
                            @error('start_time')<p class="text-[11px] text-rose-700 mt-1">{{ $message }}</p>@enderror
                            <p id="availability-start-client-error" class="hidden mt-1 text-[11px] font-semibold text-rose-700"></p>
                        </div>

                        <div>
                            <label class="tu-end-time-label block text-[11px] font-semibold mb-1.5 uppercase tracking-wide">End time</label>
                            <input type="hidden" name="end_time" id="end_time" value="{{ $oldEnd }}">
                            <div class="tu-end-time-grid grid grid-cols-3 gap-2">
                                <select id="end_hour" class="tu-select">
                                    <option value="" disabled {{ $endParts['hour'] === '' ? 'selected' : '' }} hidden>Hour</option>
                                    @foreach (['01','02','03','04','05','06','07','08','09','10','11','12'] as $hour)
                                        <option value="{{ $hour }}" {{ $endParts['hour'] === $hour ? 'selected' : '' }}>{{ $hour }}</option>
                                    @endforeach
                                </select>
                                <select id="end_minute" class="tu-select">
                                    <option value="" disabled hidden>Min</option>
                                </select>
                                <select id="end_period" class="tu-select">
                                    <option value="" disabled {{ $endParts['period'] === '' ? 'selected' : '' }} hidden>AM/PM</option>
                                    <option value="am" {{ $endParts['period'] === 'am' ? 'selected' : '' }}>AM</option>
                                    <option value="pm" {{ $endParts['period'] === 'pm' ? 'selected' : '' }}>PM</option>
                                </select>
                            </div>
                            @error('end_time')<p class="text-[11px] text-rose-700 mt-1">{{ $message }}</p>@enderror
                            <p id="availability-end-client-error" class="hidden mt-1 text-[11px] font-semibold text-rose-700"></p>
                        </div>

                        <button type="submit" class="tu-cta text-white inline-flex items-center justify-center gap-2 py-3 rounded-xl text-sm font-semibold mt-1">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i> Add slot
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-9 p-4 lg:p-5 flex flex-col min-h-0 min-w-0">
                    <div class="tu-card-header !mb-0 !pb-3">
                        <div class="tu-card-header-left">
                            <span class="tu-section-icon tu-bg-blue-50">
                                <i data-lucide="list-checks" class="w-4 h-4 tu-text-blue"></i>
                            </span>
                            <div class="tu-card-copy">
                                <h2>My availability slots</h2>
                                <p>{{ $availabilities->count() }} slot(s) on your calendar.</p>
                            </div>
                        </div>
                    </div>

                    @if ($availabilities->isEmpty())
                        <div class="flex-1 flex flex-col items-center justify-center text-center py-10 rounded-lg border border-slate-200 bg-white/60">
                            <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3">
                                <i data-lucide="calendar-x" class="w-6 h-6 tu-text-blue"></i>
                            </span>
                            <p class="text-sm font-semibold text-[var(--ink)]">No availability slots added yet.</p>
                            <p class="text-xs text-[var(--ink-2)] mt-1 max-w-sm">Use the form on the left to create your first slot.</p>
                        </div>
                    @else
                <div class="overflow-auto tu-scroll flex-1 rounded-lg border border-slate-200 max-h-[min(520px,70vh)]">
                    <table class="tu-table" id="tu-availability-slots-table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Date / day</th>
                                <th>Start</th>
                                <th>End</th>
                                <th >Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($availabilities as $availability)
                                @php
                                    $specificYmd = $availability->type === 'specific' && $availability->available_date
                                        ? \Carbon\Carbon::parse($availability->available_date)->format('Y-m-d')
                                        : '';
                                    $dow = $availability->day_of_week !== null ? (int) $availability->day_of_week : '';
                                    $startFmt = \Carbon\Carbon::parse($availability->start_time)->format('h:i A');
                                    $endFmt = \Carbon\Carbon::parse($availability->end_time)->format('h:i A');
                                @endphp
                                <tr class="tu-avail-slot-row"
                                    data-slot-type="{{ $availability->type }}"
                                    data-specific-date="{{ $specificYmd }}"
                                    data-day-of-week="{{ $dow }}">
                                    <td>
                                        @if ($availability->type === 'weekly')
                                            <span class="tu-badge tu-badge-weekly">{{ $availability->type_label }}</span>
                                        @else
                                            <span class="tu-badge tu-badge-specific">{{ $availability->type_label }}</span>
                                        @endif
                                    </td>
                                    <td class="font-semibold text-[var(--ink)]">
                                        @if ($availability->type === 'weekly')
                                            Every {{ $availability->day_name }}
                                        @else
                                            {{ \Carbon\Carbon::parse($availability->available_date)->format('M d, Y') }}
                                        @endif
                                    </td>
                                    <td class="text-[var(--ink-2)] font-medium">{{ $startFmt }}</td>
                                    <td class="text-[var(--ink-2)] font-medium">{{ $endFmt }}</td>
                                    <td>
                                        <div class="flex items-center justify-center gap-1.5">
                                            <form method="POST" action="{{ route('tutor.availability.destroy', $availability) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="tu-btn-soft inline-flex items-center gap-1 px-2.5 py-1.5 text-[11px] text-slate-600 border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300"
                                                    data-confirm="Delete this availability slot?"
                                                    data-confirm-title="Delete availability"
                                                    data-confirm-variant="danger"
                                                    data-confirm-text="Delete">
                                                    <i data-lucide="trash-2" class="w-3 h-3"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="tu-avail-filter-empty" class="hidden">
                                <td colspan="5">
                                    <div class="tu-empty-state py-8">
                                        <p>No slots on this date.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

@section('scripts')
<script>
    const typeSelect = document.getElementById('type');
    const specificDateGroup = document.getElementById('specific-date-group');
    const dayOfWeekGroup = document.getElementById('day-of-week-group');
    const availableDateInput = document.getElementById('available_date');

    const startHourEl = document.getElementById('start_hour');
    const startMinuteEl = document.getElementById('start_minute');
    const startPeriodEl = document.getElementById('start_period');
    const startHiddenEl = document.getElementById('start_time');

    const endHourEl = document.getElementById('end_hour');
    const endMinuteEl = document.getElementById('end_minute');
    const endPeriodEl = document.getElementById('end_period');
    const endHiddenEl = document.getElementById('end_time');

    const oldEndMinute = @json($endParts['minute']);
    const startClientError = document.getElementById('availability-start-client-error');
    const endClientError = document.getElementById('availability-end-client-error');

    function setClientError(element, message) {
        if (!element) return;
        element.textContent = message || '';
        element.classList.toggle('hidden', !message);
    }

    function toggleAvailabilityFields() {
        if (typeSelect.value === 'weekly') {
            specificDateGroup.classList.add('hidden');
            dayOfWeekGroup.classList.remove('hidden');
            availableDateInput.value = '';
        } else {
            specificDateGroup.classList.remove('hidden');
            dayOfWeekGroup.classList.add('hidden');
        }
    }

    function convertTo24Hour(hour, minute, period) {
        if (!hour || !minute || !period) return '';
        let h = parseInt(hour, 10);
        if (period === 'am') {
            if (h === 12) h = 0;
        } else if (period === 'pm') {
            if (h !== 12) h += 12;
        }
        return String(h).padStart(2, '0') + ':' + minute;
    }

    function allowedEndMinutes(startMinute) {
        if (startMinute === '00' || startMinute === '30') return ['00', '30'];
        if (startMinute === '15' || startMinute === '45') return ['15', '45'];
        return ['00', '15', '30', '45'];
    }

    function updateStartHidden() {
        startHiddenEl.value = convertTo24Hour(startHourEl.value, startMinuteEl.value, startPeriodEl.value);
    }

    function updateEndHidden() {
        endHiddenEl.value = convertTo24Hour(endHourEl.value, endMinuteEl.value, endPeriodEl.value);
    }

    function rebuildEndMinuteOptions(preserveCurrent = true) {
        const currentEndMinute = preserveCurrent ? endMinuteEl.value : '';
        const allowed = allowedEndMinutes(startMinuteEl.value);

        endMinuteEl.innerHTML = '';

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = 'Min';
        placeholder.disabled = true;
        placeholder.hidden = true;
        if (!currentEndMinute || !allowed.includes(currentEndMinute)) {
            placeholder.selected = true;
        }
        endMinuteEl.appendChild(placeholder);

        allowed.forEach(minute => {
            const option = document.createElement('option');
            option.value = minute;
            option.textContent = minute;
            if (currentEndMinute === minute) option.selected = true;
            endMinuteEl.appendChild(option);
        });

        if (endMinuteEl.value && !allowed.includes(endMinuteEl.value)) {
            endMinuteEl.value = '';
        }
    }

    function isClosedStartTime(hour, period) {
        if (!hour || !period) return false;
        const h = parseInt(hour, 10);
        if (period !== 'am') return false;
        return h === 12 || (h >= 1 && h <= 5);
    }

    function updateClosedHoursUI() {
        const period = startPeriodEl.value;
        Array.from(startHourEl.options).forEach(opt => {
            if (!opt.value) return;
            const closed = isClosedStartTime(opt.value, period);
            opt.disabled = closed;
        });

        if (isClosedStartTime(startHourEl.value, period)) {
            startHourEl.value = '';
            updateStartHidden();
            rebuildEndMinuteOptions(false);
            updateEndHidden();
        }
    }

    function parseDateInput(value) {
        if (!value || !/^\d{4}-\d{2}-\d{2}$/.test(value)) return null;
        const [y, m, d] = value.split('-').map(v => parseInt(v, 10));
        if (!y || !m || !d) return null;
        return { y, m, d };
    }

    function validateBeforeSubmit() {
        const type = typeSelect.value;
        setClientError(startClientError, '');
        setClientError(endClientError, '');

        if (isClosedStartTime(startHourEl.value, startPeriodEl.value)) {
            setClientError(startClientError, 'Availability cannot start between 12:00 AM and 6:00 AM (Beirut time).');
            return false;
        }

        if (type === 'specific') {
            const dateParts = parseDateInput(availableDateInput.value);
            const start24 = startHiddenEl.value;
            const end24 = endHiddenEl.value;

            if (dateParts && start24) {
                const [sh, sm] = start24.split(':').map(v => parseInt(v, 10));
                const startLocal = new Date(dateParts.y, dateParts.m - 1, dateParts.d, sh, sm, 0, 0);
                if (startLocal.getTime() <= Date.now()) {
                    setClientError(startClientError, 'Start time must be in the future for a specific date slot (Beirut time).');
                    return false;
                }
            }

            if (dateParts && end24) {
                const [eh, em] = end24.split(':').map(v => parseInt(v, 10));
                const endLocal = new Date(dateParts.y, dateParts.m - 1, dateParts.d, eh, em, 0, 0);
                if (endLocal.getTime() <= Date.now()) {
                    setClientError(endClientError, 'End time must be in the future for a specific date slot (Beirut time).');
                    return false;
                }
            }
        }

        return true;
    }

    toggleAvailabilityFields();
    typeSelect.addEventListener('change', toggleAvailabilityFields);

    startHourEl.addEventListener('change', updateStartHidden);
    startMinuteEl.addEventListener('change', function() {
        rebuildEndMinuteOptions(false);
        updateStartHidden();
        updateEndHidden();
    });
    startPeriodEl.addEventListener('change', function() {
        updateClosedHoursUI();
        updateStartHidden();
    });

    endHourEl.addEventListener('change', updateEndHidden);
    endMinuteEl.addEventListener('change', updateEndHidden);
    endPeriodEl.addEventListener('change', updateEndHidden);

    rebuildEndMinuteOptions(true);

    if (oldEndMinute && allowedEndMinutes(startMinuteEl.value).includes(oldEndMinute)) {
        endMinuteEl.value = oldEndMinute;
    }

    updateStartHidden();
    updateEndHidden();
    updateClosedHoursUI();

    document.getElementById('availability-form').addEventListener('submit', function(e) {
        updateStartHidden();
        updateEndHidden();
        if (!validateBeforeSubmit()) {
            e.preventDefault();
        }
    });

    (function () {
        var table = document.getElementById('tu-availability-slots-table');
        var rows = table ? Array.prototype.slice.call(table.querySelectorAll('tbody tr.tu-avail-slot-row')) : [];
        var dateInput = document.getElementById('tu-avail-filter-date');
        var clearBtn = document.getElementById('tu-avail-filter-clear');
        var emptyRow = document.getElementById('tu-avail-filter-empty');

        if (!dateInput) return;

        function weekdayFromYmd(ymd) {
            if (!ymd || !/^\d{4}-\d{2}-\d{2}$/.test(ymd)) return null;
            var p = ymd.split('-');
            var y = parseInt(p[0], 10);
            var m = parseInt(p[1], 10) - 1;
            var d = parseInt(p[2], 10);
            if (!y || m < 0 || !d) return null;
            return new Date(y, m, d).getDay();
        }

        function applySlotFilters() {
            var ymd = dateInput && dateInput.value ? dateInput.value : '';
            var wd = weekdayFromYmd(ymd);
            var visible = 0;

            rows.forEach(function (tr) {
                var ok = true;
                if (ymd) {
                    var st = tr.getAttribute('data-slot-type') || '';
                    if (st === 'specific') {
                        ok = (tr.getAttribute('data-specific-date') || '') === ymd;
                    } else if (st === 'weekly') {
                        ok = String(tr.getAttribute('data-day-of-week')) === String(wd);
                    } else {
                        ok = false;
                    }
                }
                tr.classList.toggle('hidden', !ok);
                if (ok) visible++;
            });

            if (emptyRow) {
                emptyRow.classList.toggle('hidden', visible !== 0);
            }
        }

        if (dateInput) {
            dateInput.addEventListener('change', applySlotFilters);
            dateInput.addEventListener('input', applySlotFilters);
        }
        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                if (dateInput) dateInput.value = '';
                applySlotFilters();
            });
        }

        applySlotFilters();
    })();
</script>
@endsection
