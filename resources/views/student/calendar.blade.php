@extends('layouts.app')

@section('title', 'Session Calendar — Tutora')

@section('content')
<style>
    html, body { background: #f3f4f6 !important; }

    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background: #f3f4f6;
        z-index: -9999;
    }

    .tutor-calendar-page.tu-page-shell {
        min-height: 100vh;
        background: #f3f4f6 !important;
    }

    .tutor-calendar-page .tu-main-shell {
        --ink: var(--color-sidebar-navy, #0f172a);
        color: var(--ink);
        background: #f3f4f6;
        border-radius: 16px;
    }

    .tu-btn-soft-logout-blue {
        background: #2563eb;
        color: #ffffff;
        border: 1px solid #1d4ed8;
    }

    .tu-btn-soft-logout-blue:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .tu-calendar-card,
    .tu-calendar-card:hover {
        border: none;
    }

    .tu-calendar-card {
        padding: 18px !important;
        max-height: 87vh;
    }

    .tu-calendar-inner {
        width: 100%;
        max-width: 100%;
    }

    .tu-calendar-inner .cal-week-shell {
        max-width: 100% !important;
        margin: 0 !important;
    }

    .tu-calendar-inner .cal-week-top {
        display: none !important;
    }

    .tu-calendar-inner .cal-tg-wrap {
        width: 100%;
    }

    .tu-calendar-inner .cal-tg-head,
    .tu-calendar-inner .cal-tg-body {
        min-width: 100% !important;
        grid-template-columns: 46px repeat(7, minmax(110px, 1fr)) !important;
    }

    .tu-calendar-inner .cal-tg-body {
        height: 455px !important;
    }

    .tu-calendar-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding-bottom: 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid #f3f4f6;
        flex-wrap: wrap;
    }

    .tu-calendar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .tu-calendar-week-label,
    .tu-calendar-week-nav {
        min-height: 34px;
        padding: 0 14px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        font-size: 12px;
        font-weight: 850;
    }

    .tu-calendar-week-label {
        background: #ffffff;
        border: 1px solid #bfdbfe;
        color: #2563eb;
    }

    .tu-calendar-week-nav {
        background: #fff;
        border: 1px solid #dbeafe;
        color: #2563eb;
    }

    .tu-calendar-week-nav:hover {
        background: #ffffff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }
</style>

<div class="tu-page-shell tutor-calendar-page">
    @include('student.partials.sidebar')

    <main class="tu-main-shell">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open"
                        class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="tu-title">Session Calendar</h1>
                    <p class="tu-subtitle">View your scheduled tutoring sessions by week.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('student.dashboard') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    Logout
                </a>
            </div>
        </div>

        <div class="tu-card tu-calendar-card tu-in tu-d-2">
            <div class="tu-calendar-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="calendar-days" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Weekly Calendar</h2>
                        <p>Online sessions appear in blue, in person sessions appear in pink, and cancelled sessions appear in gray.</p>
                    </div>
                </div>

                <div class="tu-calendar-actions">
                    <span class="tu-calendar-week-label">{{ $weekLabel }}</span>
                    <a href="{{ route('student.calendar', ['week' => $prevWeek]) }}" class="tu-calendar-week-nav">← Prev</a>
                    <a href="{{ route('student.calendar', ['week' => $nextWeek]) }}" class="tu-calendar-week-nav">Next →</a>
                </div>
            </div>

            <div class="tu-calendar-inner">
                @include('partials.session-calendar-week', [
                    'days' => $days,
                    'weekLabel' => $weekLabel,
                    'prevWeek' => $prevWeek,
                    'nextWeek' => $nextWeek,
                    'calendarRouteName' => 'student.calendar',
                    'calendarModalCounterpartyLabel' => 'Tutor',
                    'calendarSessionEditable' => false,
                    'calendarSessionUpdateBase' => url('/student/calendar/sessions'),
                ])
            </div>
        </div>
    </main>
    @include('partials.cal-session-modal', [
        'calendarSessionEditable' => false,
        'calendarModalCounterpartyLabel' => 'Tutor',
    ])
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection