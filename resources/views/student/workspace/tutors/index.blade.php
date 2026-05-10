@extends('layouts.app')

@section('title', 'Student – My Tutors')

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

    .student-tutors-index.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
    }

    .student-tutors-index .tu-main-shell {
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

    .tu-tutor-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    @media (max-width: 1100px) {
        .tu-tutor-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .tu-tutor-grid {
            grid-template-columns: 1fr;
        }
    }

    .tu-tutor-card {
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 24px;
        padding: 24px;
        min-height: 240px;
        box-shadow: 0 14px 35px -28px rgba(15, 23, 42, .45);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .tu-tutor-card:hover {
        transform: translateY(-3px);
        border-color: #bfdbfe;
        box-shadow: 0 18px 42px -30px rgba(37, 99, 235, .45);
    }

    .tu-tutor-avatar {
        width: 58px;
        height: 58px;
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
        font-size: 18px;
        font-weight: 600;
        line-height: 1.25;
        color: var(--ink);
        letter-spacing: -0.02em;
    }

    .tu-tutor-email {
        margin-top: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        word-break: break-word;
    }

    .tu-tutor-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 22px;
    }

    .tu-tutor-btn {
        min-height: 42px;
        padding: 0 17px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease, border-color .22s ease, color .22s ease;
        white-space: nowrap;
    }

    .tu-tutor-btn:hover {
        transform: translateY(-1px);
    }

    .tu-tutor-btn-primary {
        background: #ffffff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .tu-tutor-btn-primary:hover {
        background: #dbeafe;
        border-color: #93c5fd;
        color: #1d4ed8;
        box-shadow: 0 12px 24px -16px rgba(37, 99, 235, .45);
    }

    .tu-tutor-btn-blue {
        background: #f3f4f6;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .tu-tutor-btn-blue:hover {
        background: #f3f4f6;
        border-color: #f9a8d4;
        color: #1d4ed8;
        box-shadow: 0 12px 24px -16px rgba(37, 99, 235, .35);
    }
</style>

<div class="tu-page-shell student-tutors-index">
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
                    <h1 class="tu-title">My Tutors</h1>
                    <p class="tu-subtitle">Tutors linked to you through accepted tutoring relationships.</p>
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

        <div class="tu-card tu-tutors-card tu-in tu-d-2 p-5">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="users" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Tutors</h2>
                        <p>Open tutor workspaces</p>
                    </div>
                </div>
            </div>

            @if($tutors->isEmpty())
                <div class="tu-empty-state">
                    <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                        <i data-lucide="users" class="w-6 h-6 tu-text-blue"></i>
                    </span>
                    <p>No tutors are currently connected to you through accepted tutoring requests.</p>
                </div>
            @else
                <div class="tu-tutor-grid">
                    @foreach ($tutors->sortBy(fn ($tutor) => mb_strtolower(trim(($tutor->display_name ?? '') . ' ' . ($tutor->name ?? '') . ' ' . ($tutor->last_name ?? '')))) as $tutor)
                        <div class="tu-tutor-card">
                            <div class="tu-tutor-avatar user-avatar-round">
                                @include('profile.partials.avatar-face', ['user' => $tutor])
                            </div>

                            <h3 class="tu-tutor-name">{{ $tutor->display_name }}</h3>
                            <p class="tu-tutor-email">{{ $tutor->email }}</p>

                            <div class="tu-tutor-actions">
                                <a href="{{ route('student.workspace.tutors.show', $tutor) }}"
                                   class="tu-tutor-btn tu-tutor-btn-primary">
                                    <i data-lucide="external-link" class="w-4 h-4"></i>
                                    Courses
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
