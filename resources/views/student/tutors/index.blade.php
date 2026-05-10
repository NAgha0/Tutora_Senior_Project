@extends('layouts.app')

@section('title', 'Student – Tutors for ' . $course->code)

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

    .student-course-tutors.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
    }

    .student-course-tutors .tu-main-shell {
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

    .tu-tutors-card,
    .tu-tutors-card:hover {
        border: none;
    }

    .tu-course-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 32px;
        padding: 0 12px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #bfdbfe;
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
        margin-top: 8px;
    }

    .tu-tutor-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    @media (max-width: 1200px) {
        .tu-tutor-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 900px) {
        .tu-tutor-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .tu-tutor-grid {
            grid-template-columns: 1fr;
        }
    }

    .tu-tutor-card {
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 24px;
        padding: 24px;
        min-height: 250px;
        box-shadow: 0 14px 35px -28px rgba(15, 23, 42, .45);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .tu-tutor-card:hover {
        transform: translateY(-3px);
        border-color: #bfdbfe;
        box-shadow: 0 18px 42px -30px rgba(37, 99, 235, .45);
        color: inherit;
    }

    .tu-tutor-avatar {
        width: 76px;
        height: 76px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #dbeafe;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 16px;
    }

    .tu-tutor-name {
        font-size: 17px;
        font-weight: 600;
        color: var(--ink);
        line-height: 1.25;
    }

    .tu-tutor-email {
        margin-top: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        word-break: break-word;
    }

    .tu-tutor-action {
        margin-top: auto;
        min-height: 42px;
        padding: 0 17px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        background: #ffffff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
        transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease, border-color .22s ease, color .22s ease;
    }

    .tu-tutor-card:hover .tu-tutor-action {
        background: #dbeafe;
        border-color: #93c5fd;
        color: #1d4ed8;
        box-shadow: 0 12px 24px -16px rgba(37, 99, 235, .45);
    }

    .tu-info-empty {
        text-align: center;
        padding: 48px 16px;
    }
</style>

<div class="tu-page-shell student-course-tutors">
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
                    <h1 class="tu-title">Available Tutors</h1>
                    <p class="tu-subtitle">
                        @if ($isApprovedTutorForCourse ?? false)
                            You cannot request tutoring for a course you are an approved tutor in.
                        @else
                            Select a tutor to view available time slots and request a session.
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('student.courses.index') }}"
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

        <div class="tu-card tu-tutors-card tu-in tu-d-2 p-5">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="users" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Tutors for {{ $course->code }}</h2>
                        <p>Open a tutor schedule to request a session.</p>
                    </div>
                </div>
            </div>

            @if ($isApprovedTutorForCourse ?? false)
                <div class="tu-empty-state tu-info-empty">
                    <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                        <i data-lucide="alert-circle" class="w-6 h-6 tu-text-blue"></i>
                    </span>
                    <p>You are an approved tutor for this course, so requesting tutoring here is not available.</p>
                </div>
            @elseif ($tutors->isEmpty())
                <div class="tu-empty-state tu-info-empty">
                    <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                        <i data-lucide="users" class="w-6 h-6 tu-text-blue"></i>
                    </span>
                    <p>No tutors are currently assigned to this course.</p>
                </div>
            @else
                <div class="tu-tutor-grid">
                    @foreach ($tutors->sortBy(fn ($tutor) => mb_strtolower(trim(($tutor->display_name ?? '') . ' ' . ($tutor->name ?? '') . ' ' . ($tutor->last_name ?? '')))) as $tutor)
                        <a href="{{ route('student.courses.tutorSchedule', [$course, $tutor]) }}" class="tu-tutor-card">
                            <div class="tu-tutor-avatar user-avatar-round">
                                @include('profile.partials.avatar-face', ['user' => $tutor])
                            </div>

                            <h3 class="tu-tutor-name">{{ $tutor->display_name }}</h3>
                            <p class="tu-tutor-email">{{ $tutor->email }}</p>

                            <span class="tu-tutor-action">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                                View Schedule
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
</div>
@endsection