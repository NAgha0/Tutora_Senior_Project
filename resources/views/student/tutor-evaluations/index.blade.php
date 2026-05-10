@extends('layouts.app')

@section('title', 'Evaluate Tutors — Tutora')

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

    .student-evaluations-index.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
    }

    .student-evaluations-index .tu-main-shell {
        --ink: var(--color-sidebar-navy, #0f172a);
        --ink-2: rgba(15, 23, 42, 0.72);
        --ink-3: rgba(15, 23, 42, 0.52);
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
        box-shadow: 0 8px 18px -12px rgba(30, 58, 138, 0.45);
    }

    .tu-evaluations-card,
    .tu-evaluations-card:hover {
        border: none;
    }

    .tu-eval-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    @media (max-width: 1100px) {
        .tu-eval-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .tu-eval-grid {
            grid-template-columns: 1fr;
        }
    }

    .tu-eval-card {
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 24px;
        padding: 24px;
        min-height: 270px;
        box-shadow: 0 14px 35px -28px rgba(15, 23, 42, .45);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .tu-eval-card:hover {
        transform: translateY(-3px);
        border-color: #bfdbfe;
        box-shadow: 0 18px 42px -30px rgba(37, 99, 235, .45);
    }

    .tu-eval-top {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 18px;
    }

    .tu-eval-avatar {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid #dbeafe;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        font-size: 13px;
        font-weight: 900;
        overflow: hidden;
        flex-shrink: 0;
    }

    .tu-eval-name {
        font-size: 17px;
        font-weight: 850;
        color: var(--ink);
        line-height: 1.25;
    }

    .tu-eval-course {
        margin-top: 5px;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        line-height: 1.45;
    }

    .tu-eval-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }

    .tu-chip {
        min-height: 30px;
        padding: 0 11px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 800;
        border: 1px solid #bfdbfe;
        background: #ffffff;
        color: #2563eb;
    }

    .tu-chip-blue {
        border-color: #bfdbfe;
        background: #f3f4f6;
        color: #1d4ed8;
    }

    .tu-chip-blue {
        border-color: #bfdbfe;
        background: #ffffff;
        color: #1d4ed8;
    }

    .tu-eval-note {
        background: #f3f4f6;
        border: 1px dashed #dbeafe;
        border-radius: 16px;
        padding: 13px 14px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 18px;
    }

    .tu-eval-btn {
        min-height: 44px;
        width: 100%;
        padding: 0 18px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 850;
        text-decoration: none;
        transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease, border-color .22s ease, color .22s ease;
        white-space: nowrap;
    }

    .tu-eval-btn:hover {
        transform: translateY(-1px);
    }

    .tu-eval-btn-primary {
        background: #2563eb;
        color: #fff;
        border: 1px solid #1d4ed8;
        box-shadow: 0 12px 24px -18px rgba(37, 99, 235, .55);
    }

    .tu-eval-btn-primary:hover {
        background: #1d4ed8;
        color: #fff;
        box-shadow: 0 16px 30px -20px rgba(37, 99, 235, .65);
    }

    .tu-eval-btn-muted {
        background: #e2e8f0;
        color: #64748b;
        border: 1px solid #e2e8f0;
        cursor: not-allowed;
    }

    .tu-alert-blue {
        background: #ffffff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .tu-alert-blue-soft {
        background: #f3f4f6;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }
</style>

<div class="tu-page-shell student-evaluations-index">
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
                    <h1 class="tu-title">Evaluate Tutors</h1>
                    <p class="tu-subtitle">Share anonymous feedback for tutors connected to accepted tutoring requests.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('student.dashboard') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        @if(session('error') || session('success'))
            <div class="tu-inline-alerts">
                @if(session('error'))
                    <div class="tu-in rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2 tu-alert-blue-soft">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="tu-in rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2 tu-alert-blue">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        {{ session('success') }}
                    </div>
                @endif
            </div>
        @endif

        <div class="tu-card tu-evaluations-card tu-in tu-d-2 p-5">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="star" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Evaluations</h2>
                        <p>Submit feedback once per tutor and course relationship.</p>
                    </div>
                </div>

                <span class="tu-chip tu-chip-blue">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    Anonymous
                </span>
            </div>

            @if ($items->isEmpty())
                <div class="tu-empty-state">
                    <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                        <i data-lucide="message-circle-heart" class="w-6 h-6 tu-text-blue"></i>
                    </span>
                    <p>No tutors available for evaluation yet.</p>
                    <p>Tutors will appear here when you have accepted tutoring requests.</p>
                </div>
            @else
                <div class="tu-eval-grid">
                    @foreach ($items as $item)
                        @php($evalTutor = $tutorUsers->get($item->tutor_id))

                        <div class="tu-eval-card">
                            <div class="tu-eval-top">
                                <div class="tu-eval-avatar user-avatar-round">
                                    @if ($evalTutor)
                                        @include('profile.partials.avatar-face', ['user' => $evalTutor])
                                    @else
                                        {{ strtoupper(substr($item->tutor_name ?? 'T', 0, 2)) }}
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <h3 class="tu-eval-name">{{ $evalTutor?->display_name ?? $item->tutor_name }}</h3>
                                    <p class="tu-eval-course">{{ $item->course_code }} — {{ $item->course_title }}</p>
                                </div>
                            </div>

                            <div class="tu-eval-meta">
                                <span class="tu-chip tu-chip-blue">
                                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                    Anonymous
                                </span>

                                @if ($item->evaluation_id)
                                    <span class="tu-chip tu-chip-blue">
                                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                        Submitted
                                    </span>
                                @else
                                    <span class="tu-chip tu-chip-blue">
                                        <i data-lucide="clock-3" class="w-3.5 h-3.5"></i>
                                        Pending
                                    </span>
                                @endif
                            </div>

                            @if ($item->evaluation_id)
                                <div class="tu-eval-note">
                                    You already submitted your feedback for this tutor in this course. Editing is not allowed.
                                </div>

                                <button type="button" class="tu-eval-btn tu-eval-btn-muted">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                    Already Submitted
                                </button>
                            @else
                                <div class="tu-eval-note">
                                    Rate this tutor on teaching quality, clarity, support, communication, and reliability.
                                </div>

                                <a href="{{ route('student.tutor-evaluations.create', ['course' => $item->course_id, 'tutor' => $item->tutor_id]) }}"
                                   class="tu-eval-btn tu-eval-btn-primary">
                                    <i data-lucide="star" class="w-4 h-4"></i>
                                    Evaluate Tutor
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
</div>
@endsection
