@extends('layouts.app')

@section('title', 'Student – Tutor Courses')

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

    .student-tutor-courses.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
    }

    .student-tutor-courses .tu-main-shell {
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

    .tu-tutor-profile-wrap {
        margin-bottom: 18px;
    }

    .tu-tutor-courses-card,
    .tu-tutor-courses-card:hover {
        border: none;
    }

    .tu-course-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    @media (max-width: 900px) {
        .tu-course-grid {
            grid-template-columns: 1fr;
        }
    }

    .tu-course-card {
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 24px;
        padding: 28px;
        min-height: 190px;
        box-shadow: 0 14px 35px -28px rgba(15, 23, 42, .45);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .tu-course-card:hover {
        transform: translateY(-3px);
        border-color: #bfdbfe;
        box-shadow: 0 18px 42px -30px rgba(37, 99, 235, .45);
    }

    .tu-course-title {
        font-size: 20px;
        font-weight: 850;
        line-height: 1.25;
        color: var(--ink);
        letter-spacing: -0.03em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .tu-course-meta {
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 8px;
    }

    .tu-course-actions {
        margin-top: 24px;
    }

    .tu-course-btn {
        min-height: 44px;
        padding: 0 20px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease, border-color .22s ease, color .22s ease;
        white-space: nowrap;
    }

    .tu-course-btn:hover {
        transform: translateY(-1px);
    }

    .tu-course-btn-view {
        background: #ffffff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .tu-course-btn-view:hover {
        background: #dbeafe;
        border-color: #93c5fd;
        color: #1d4ed8;
        box-shadow: 0 12px 24px -16px rgba(37, 99, 235, .45);
    }
</style>

<div class="tu-page-shell student-tutor-courses">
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
                    <h1 class="tu-title">Tutor Courses</h1>
                    <p class="tu-subtitle">Courses you are taking with this tutor.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('student.workspace.tutors.index') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <div class="tu-tutor-profile-wrap tu-in tu-d-2">
            @include('profile.partials.card', [
                'user' => $tutor,
                'canEdit' => false,
                'profileBadges' => $profileBadges ?? collect(),
                'equippedAvatarFrameClass' => $equippedAvatarFrameClass ?? null,
            ])
        </div>

        <div class="tu-card tu-tutor-courses-card tu-in tu-d-3 p-5">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="book-open" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Courses</h2>
                        <p>Open shared workspaces connected to this tutor relationship.</p>
                    </div>
                </div>
            </div>

            @if($courses->isEmpty())
                <div class="tu-empty-state">
                    <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                        <i data-lucide="book-x" class="w-6 h-6 tu-text-blue"></i>
                    </span>
                    <p>No accepted courses were found with this tutor.</p>
                </div>
            @else
                <div class="tu-course-grid">
                    @foreach ($courses->sortBy(fn ($course) => mb_strtolower(trim(($course->title ?? '') . ' ' . ($course->code ?? '')))) as $course)
                        <div class="tu-course-card">
                            <h3 class="tu-course-title">{{ $course->title }}</h3>

                            @if($course->department)
                                <p class="tu-course-meta">{{ $course->department->name }}</p>
                            @else
                                <p class="tu-course-meta">Department information unavailable</p>
                            @endif

                            <div class="tu-course-actions">
                                <a href="{{ route('student.workspace.courses.show', $course) }}"
                                   class="tu-course-btn tu-course-btn-view">
                                    <i data-lucide="external-link" class="w-4 h-4"></i>
                                    Open Course Page
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
</div>
@endsection