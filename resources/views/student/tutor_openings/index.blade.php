@extends('layouts.app')

@section('title', 'Student – Course Openings')

@section('content')
<style>
    html, body {
        background: #f3f4f6 !important;
    }

    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background: #f3f4f6;
        z-index: -9999;
    }

    .student-openings-index.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
    }

    .student-openings-index .tu-main-shell {
        --ink: var(--color-sidebar-navy, #0f172a);
        --ink-2: rgba(15, 23, 42, 0.78);
        --ink-3: rgba(15, 23, 42, 0.52);
        color: var(--ink);
        background: #f3f4f6;
        border-radius: 16px;
    }

    .student-openings-index .tu-card.tu-openings-card,
    .student-openings-index .tu-card.tu-openings-card:hover {
        border: none;
    }

    .tu-course-code {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--color-sidebar-navy, #0f172a);
    }

    .tu-course-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink);
        margin-top: 2px;
        line-height: 1.35;
    }

    .tu-course-dept {
        font-size: 11px;
        color: var(--ink-3);
        margin-top: 3px;
        font-weight: 600;
    }

    .tu-message-box {
        min-width: 260px;
    }

    .tu-message-box textarea {
        width: 100%;
        min-height: 74px;
        resize: vertical;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        background: #fff;
        padding: 10px 12px;
        font-size: 12px;
        color: var(--ink);
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .tu-message-box textarea:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .08);
    }

    .tu-pill {
        min-height: 42px;
        padding: 0 18px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        line-height: 1;
        border: 1px solid transparent;
        box-shadow: 0 1px 2px rgba(15,23,42,.04), inset 0 1px 0 rgba(255,255,255,.28);
        transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease, border-color .22s ease, color .22s ease;
        white-space: nowrap;
    }

    .tu-pill:hover {
        transform: translateY(-1px);
    }

    .tu-pill-apply {
        background: #2563eb;
        color: #fff;
        border-color: #1d4ed8;
    }

    .tu-pill-apply:hover {
        background: #1d4ed8;
        color: #fff;
        box-shadow: 0 10px 18px -14px rgba(37,99,235,.35), inset 0 1px 0 rgba(255,255,255,.2);
    }

    .tu-status {
        display: inline-flex;
        align-items: center;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .tu-status-open,
    .tu-status-pending { color: #2563eb !important; }

    .tu-status-approved,
    .tu-status-accepted,
    .tu-status-completed { color: #065f46 !important; }

    .tu-status-rejected,
    .tu-status-cancelled { color: #9f1239 !important; }

    .tu-actions {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        flex-wrap: wrap;
    }

    .tu-openings-table-wrap {
        overflow: auto;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
    }

    .student-openings-index .tu-table thead th {
        white-space: nowrap;
    }

    .student-openings-index .tu-table tbody td {
        vertical-align: middle;
    }

    .tu-description {
        max-width: 360px;
        color: var(--ink-2);
        font-size: 13px;
        line-height: 1.5;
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

    .student-openings-index .tu-main-shell .tu-card.tu-blue-stat-border {
        border: none;
    }

    .student-openings-index .tu-main-shell .tu-card.tu-blue-stat-border:hover {
        border-color: transparent;
    }
</style>

<div class="tu-page-shell student-openings-index">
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
                    <h1 class="tu-title">Course Openings</h1>
                    <p class="tu-subtitle">Review open tutor requests and apply to courses where you want to tutor.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('student.dashboard') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                @auth
                    <a href="{{ route('logout') }}"
                       class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                    </a>
                @endauth
            </div>
        </div>

        @if(session('success') || session('error'))
            <div class="tu-inline-alerts">
                @if(session('success'))
                    <div class="tu-in tu-alert-success rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="tu-in tu-alert-error rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        @endif

        <div class="tu-card tu-stat-card tu-blue-stat-border tu-in tu-d-2 mb-4">
            <span class="tu-section-icon tu-bg-blue-50">
                <i data-lucide="book-open" class="w-4 h-4 tu-text-blue"></i>
            </span>

            <div class="tu-stat-copy">
                <p>Total Course Openings</p>
                <p>{{ $openings->count() }}</p>
            </div>
        </div>

        <div class="tu-card tu-openings-card tu-in tu-d-2 p-4">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="list-checks" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Applications</h2>
                        <p>Apply to open courses.</p>
                    </div>
                </div>
            </div>

            <div class="tu-openings-table-wrap tu-scroll">
                <table class="tu-table">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Department</th>
                            <th>Description</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th class="tu-th-left">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($openings as $opening)
                            @php
                                $course = $opening->course;
                                $app = $myApplications[$opening->id] ?? null;
                            @endphp
                            @continue(!$course)

                            <tr>
                                <td>
                                    <p class="tu-course-code">{{ $course->code }}</p>
                                    <p class="tu-course-title">{{ $course->title }}</p>
                                </td>

                                <td>
                                    <p class="text-sm font-semibold text-[var(--ink)]">
                                        {{ $course->department->name ?? '—' }}
                                    </p>
                                </td>

                                <td>
                                    <p class="tu-description line-clamp-2">
                                        {{ $course->description ?: 'No course description available.' }}
                                    </p>
                                </td>

                                <td>
                                    @if (!$app)
                                        <form method="POST" action="{{ route('student.tutorOpenings.apply', $opening->id) }}" class="tu-message-box">
                                            @csrf
                                            <textarea
                                                name="message"
                                                rows="3"
                                                placeholder="Optional message to chairperson..."
                                            ></textarea>
                                    @else
                                        <span class="text-[13px] text-[var(--ink-3)] font-medium">Already submitted</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($app)
                                        <span class="tu-status tu-status-{{ $app->status }}">
                                            {{ ucfirst($app->status) }}
                                        </span>
                                    @else
                                        <span class="tu-status tu-status-pending">
                                            Open
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if (!$app)
                                            <button class="tu-pill tu-pill-apply">
                                                <i data-lucide="send" class="w-3.5 h-3.5"></i>
                                                Apply
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[11px] text-[var(--ink-3)] font-medium">No actions</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="tu-empty-state">
                                        <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                                            <i data-lucide="inbox" class="w-6 h-6 tu-text-blue"></i>
                                        </span>
                                        <p>No active tutor requests right now.</p>
                                        <p>When a course needs tutors, it will appear here.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection