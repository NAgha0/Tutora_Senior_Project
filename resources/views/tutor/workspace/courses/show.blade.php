@extends('layouts.app')

@section('title', 'Tutor – Course Workspace')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .tu-course-shell {
        min-height: 100vh;
        background: var(--page-bg);
    }

    .tu-course-main {
        max-width: 1500px;
        margin: 0 auto;
        width: 100%;
        padding: 14px 20px 18px;
    }

    .tu-course-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 12px;
    }

    .tu-course-header-group {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tu-course-stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .tu-course-actions-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .tu-course-sub {
        display: inline-flex;
        align-items: center;
        min-height: 28px;
        padding: 0 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        background: var(--blue-50);
        color: var(--blue);
        border: 1px solid #dbeafe;
        margin-top: 2px;
    }

    .tu-overview-card {
        padding: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #fff;
        height: 100%;
    }

    .tu-overview-label {
        font-size: 11px;
        color: var(--ink-3);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        margin-bottom: 6px;
    }

    .tu-overview-value {
        font-size: 14px;
        font-weight: 600;
        color: var(--ink);
        line-height: 1.45;
    }

    .tu-workspace-card {
        padding: 16px;
        min-height: 220px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .tu-workspace-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 28px;
        padding: 0 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        white-space: nowrap;
        border: 1px solid transparent;
        width: fit-content;
    }

    .tu-workspace-chip-blue {
        background: var(--blue-50);
        color: var(--blue);
        border-color: #dbeafe;
    }

    .tu-workspace-chip-blue-accent {
        background: var(--blue-50);
        color: var(--blue-600);
        border-color: #bfdbfe;
    }

    .tu-workspace-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.3;
    }

    .tu-workspace-text {
        font-size: 12.5px;
        color: var(--ink-2);
        line-height: 1.65;
    }

    .tu-workspace-actions {
        margin-top: auto;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tu-action-btn {
        min-height: 40px;
        padding: 0 14px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid transparent;
        box-shadow: 0 1px 2px rgba(15,23,42,.04);
        transition:
            transform .18s ease,
            box-shadow .22s ease,
            background-color .22s ease,
            border-color .22s ease,
            color .22s ease;
    }

    .tu-action-btn:hover {
        transform: translateY(-1px);
    }

    .tu-action-btn-blue {
        background: var(--blue-50);
        color: var(--blue);
        border-color: #cfe0ff;
    }

    .tu-action-btn-blue:hover {
        background: var(--blue-100);
        color: var(--blue-600);
        box-shadow: 0 10px 18px -14px rgba(37,99,235,.35);
    }

    @media (max-width: 1100px) {
        .tu-course-stats,
        .tu-course-actions-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .tu-course-topbar {
            flex-direction: column;
            align-items: flex-start;
        }

        .tu-course-stats,
        .tu-course-actions-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="tu-page-shell tu-course-shell">
    @include('tutor.partials.sidebar')

    <main class="tu-course-main">
        <div class="tu-course-topbar tu-in tu-d-1">
            <div class="tu-course-header-group">
                <button id="tu-drawer-open"
                        class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="tu-stat-icon tu-bg-blue-50">
                    <i data-lucide="folder-kanban" class="w-5 h-5 tu-text-blue"></i>
                </div>

                <div class="min-w-0">
                    <h1 class="tu-title">Course Workspace</h1>
                    <p class="tu-subtitle">Manage materials, announcements, and assignments for this course.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('tutor.workspace.courses.index') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-accent inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <div class="tu-card tu-in tu-d-2 p-4 mb-4">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="folder-open" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Course Overview</h2>
                        <p>Core course information and student connection summary.</p>
                    </div>
                </div>
            </div>

            <div class="tu-stats-grid tu-course-stats">
                <div class="tu-overview-card">
                    <div class="tu-overview-label">Course</div>
                    <div class="tu-overview-value">{{ $course->title }}</div>
                </div>

                <div class="tu-overview-card">
                    <div class="tu-overview-label">Course ID</div>
                    <div class="tu-overview-value">{{ $course->id }}</div>
                </div>

                <div class="tu-overview-card">
                    <div class="tu-overview-label">Connected Students</div>
                    <div class="tu-overview-value">{{ $studentCount }}</div>
                </div>
            </div>
        </div>

        <div class="tu-course-actions-grid">
            <div class="tu-card tu-workspace-card tu-in tu-d-3">
                <span class="tu-workspace-chip tu-workspace-chip-blue">Course Content</span>

                <div class="tu-workspace-title">Materials</div>
                <div class="tu-workspace-text">
                    Upload and manage course materials for your students.
                </div>

                <div class="tu-workspace-actions">
                    <a href="{{ route('tutor.workspace.courses.materials.index', $course) }}" class="tu-action-btn tu-action-btn-blue">
                        <i data-lucide="files" class="w-4 h-4"></i>
                        Manage Materials
                    </a>
                </div>
            </div>

            <div class="tu-card tu-workspace-card tu-in tu-d-4">
                <span class="tu-workspace-chip tu-workspace-chip-blue-accent">Updates</span>

                <div class="tu-workspace-title">Announcements</div>
                <div class="tu-workspace-text">
                    Post announcements and updates for your students.
                </div>

                <div class="tu-workspace-actions">
                    <a href="{{ route('tutor.workspace.courses.announcements.index', $course) }}" class="tu-action-btn tu-action-btn-blue">
                        <i data-lucide="megaphone" class="w-4 h-4"></i>
                        Manage Announcements
                    </a>
                </div>
            </div>

            <div class="tu-card tu-workspace-card tu-in tu-d-5">
                <span class="tu-workspace-chip tu-workspace-chip-blue">Assessment</span>

                <div class="tu-workspace-title">Assignments</div>
                <div class="tu-workspace-text">
                    Create and manage assignments for students in this course.
                </div>

                <div class="tu-workspace-actions">
                    <a href="{{ route('tutor.workspace.courses.assignments.index', $course) }}" class="tu-action-btn tu-action-btn-blue">
                        <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                        Manage Assignments
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
