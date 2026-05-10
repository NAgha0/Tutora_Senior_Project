@extends('layouts.app')

@section('title', 'Student – ' . $course->title)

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

    .student-course-show.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
    }

    .student-course-show .tu-main-shell {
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

    .tu-course-shell {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 18px;
    }

    .tu-content-card,
    .tu-content-card:hover {
        border: none;
    }

    .tu-overview-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    @media (max-width: 900px) {
        .tu-overview-grid {
            grid-template-columns: 1fr;
        }
    }

    .tu-overview-item {
        background: #f3f4f6;
        border: 1px solid #f3f4f6;
        border-radius: 18px;
        padding: 16px;
    }

    .tu-overview-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 6px;
    }

    .tu-overview-value {
        font-size: 15px;
        font-weight: 800;
        color: var(--ink);
        line-height: 1.35;
    }

    .tu-section-list {
        display: grid;
        gap: 12px;
    }

    .tu-item-card {
        background: #fff;
        border: 1px solid #f3f4f6;
        border-radius: 18px;
        padding: 16px;
        transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
    }

    .tu-item-card:hover {
        transform: translateY(-2px);
        border-color: #bfdbfe;
        box-shadow: 0 14px 28px -24px rgba(37, 99, 235, .45);
    }

    .tu-item-title {
        font-size: 15px;
        font-weight: 800;
        color: var(--ink);
        line-height: 1.35;
    }

    .tu-item-meta {
        font-size: 12px;
        color: var(--ink-3);
        font-weight: 600;
        margin-top: 4px;
    }

    .tu-item-body {
        font-size: 13px;
        color: var(--ink-2);
        line-height: 1.55;
        margin-top: 10px;
    }

    .tu-pill {
        min-height: 40px;
        padding: 0 16px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 12px;
        font-weight: 800;
        line-height: 1;
        text-decoration: none;
        border: 1px solid #bfdbfe;
        background: #ffffff;
        color: #2563eb;
        transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease, border-color .22s ease, color .22s ease;
        white-space: nowrap;
    }

    .tu-pill:hover {
        transform: translateY(-1px);
        background: #dbeafe;
        color: #1d4ed8;
        border-color: #93c5fd;
        box-shadow: 0 12px 24px -18px rgba(37, 99, 235, .45);
    }

    .tu-form-control {
        width: 100%;
        border-radius: 14px !important;
        border: 1px solid #e2e8f0 !important;
        background: #fff;
        padding: 10px 12px;
        font-size: 13px !important;
        color: var(--ink);
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .tu-form-control:focus {
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .08);
    }

    .tu-submission-box {
        margin-top: 14px;
        border-radius: 16px;
        border: 1px solid #dbeafe;
        background: #f3f4f6;
        padding: 14px;
    }

    .tu-submission-title {
        font-size: 13px;
        font-weight: 800;
        color: var(--ink);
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

    .tu-empty-soft {
        color: #94a3b8;
        font-size: 13px;
        font-weight: 600;
        padding: 14px 0;
    }
</style>

<div class="tu-page-shell student-course-show">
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
                    <h1 class="tu-title">{{ $course->title }}</h1>
                    <p class="tu-subtitle">Shared course content, assignments, grades, and announcements.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('student.workspace.courses.index') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        @if(session('success') || $errors->has('assignment'))
            <div class="tu-inline-alerts">
                @if(session('success'))
                    <div class="tu-in rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2 tu-alert-blue">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->has('assignment'))
                    <div class="tu-in rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2 tu-alert-blue-soft">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        {{ $errors->first('assignment') }}
                    </div>
                @endif
            </div>
        @endif

        <div class="tu-course-shell">

            @include('student.workspace.courses.partials.grade-form', [
                'course' => $course,
                'studentCourseGrade' => $studentCourseGrade,
                'finalLetterOptions' => $finalLetterOptions,
            ])

            <div class="tu-card tu-content-card tu-in tu-d-2 p-5">
                <div class="tu-card-header">
                    <div class="tu-card-header-left">
                        <span class="tu-section-icon tu-bg-blue-50">
                            <i data-lucide="book-open" class="w-4 h-4 tu-text-blue"></i>
                        </span>
                        <div class="tu-card-copy">
                            <h2>Course Overview</h2>
                            <p>Basic course information and connected tutoring summary.</p>
                        </div>
                    </div>
                </div>

                <div class="tu-overview-grid">
                    <div class="tu-overview-item">
                        <p class="tu-overview-label">Course</p>
                        <p class="tu-overview-value">{{ $course->title }}</p>
                    </div>

                    <div class="tu-overview-item">
                        <p class="tu-overview-label">Course ID</p>
                        <p class="tu-overview-value">{{ $course->id }}</p>
                    </div>

                    <div class="tu-overview-item">
                        <p class="tu-overview-label">Connected Tutors</p>
                        <p class="tu-overview-value">{{ $tutorCount }}</p>
                    </div>
                </div>
            </div>

            <div class="tu-card tu-content-card tu-in tu-d-3 p-5">
                <div class="tu-card-header">
                    <div class="tu-card-header-left">
                        <span class="tu-section-icon tu-bg-blue-50">
                            <i data-lucide="files" class="w-4 h-4 tu-text-blue"></i>
                        </span>
                        <div class="tu-card-copy">
                            <h2>Materials</h2>
                            <p>Files and study resources shared by your tutor.</p>
                        </div>
                    </div>
                </div>

                <div class="tu-section-list">
                    @forelse($materials as $material)
                        <div class="tu-item-card">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="tu-item-title">{{ $material->title }}</p>
                                    <p class="tu-item-meta">Posted {{ $material->created_at->diffForHumans() }}</p>
                                </div>

                                @if($material->attachment_path)
                                    <a href="{{ asset('storage/'.$material->attachment_path) }}" target="_blank" class="tu-pill">
                                        <i data-lucide="paperclip" class="w-3.5 h-3.5"></i>
                                        Open Attachment
                                    </a>
                                @endif
                            </div>

                            @if($material->description)
                                <p class="tu-item-body">{{ $material->description }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="tu-empty-soft">No materials available yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="tu-card tu-content-card tu-in tu-d-4 p-5">
                <div class="tu-card-header">
                    <div class="tu-card-header-left">
                        <span class="tu-section-icon tu-bg-blue-50">
                            <i data-lucide="megaphone" class="w-4 h-4 tu-text-blue"></i>
                        </span>
                        <div class="tu-card-copy">
                            <h2>Announcements</h2>
                            <p>Recent updates posted for this course.</p>
                        </div>
                    </div>
                </div>

                <div class="tu-section-list">
                    @forelse($announcements as $a)
                        <div class="tu-item-card">
                            <p class="tu-item-title">{{ $a->title }}</p>
                            <p class="tu-item-meta">Posted {{ $a->created_at->diffForHumans() }}</p>
                            <p class="tu-item-body">{{ $a->body }}</p>
                        </div>
                    @empty
                        <div class="tu-empty-soft">No announcements yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="tu-card tu-content-card tu-in tu-d-5 p-5">
                <div class="tu-card-header">
                    <div class="tu-card-header-left">
                        <span class="tu-section-icon tu-bg-blue-50">
                            <i data-lucide="clipboard-list" class="w-4 h-4 tu-text-blue"></i>
                        </span>
                        <div class="tu-card-copy">
                            <h2>Assignments</h2>
                            <p>One submission per assignment. View tutor feedback when it is graded.</p>
                        </div>
                    </div>
                </div>

                <div class="tu-section-list">
                    @forelse($assignments as $assignment)
                        @php $submission = $assignment->submissions->first(); @endphp

                        <div class="tu-item-card">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="tu-item-title">{{ $assignment->title }}</p>
                                    <p class="tu-item-meta">Posted {{ $assignment->created_at->diffForHumans() }}</p>
                                </div>

                                @if($assignment->attachment_path)
                                    <a href="{{ asset('storage/'.$assignment->attachment_path) }}" target="_blank" class="tu-pill">
                                        <i data-lucide="paperclip" class="w-3.5 h-3.5"></i>
                                        Open assignment attachment
                                    </a>
                                @endif
                            </div>

                            <p class="tu-item-body">{{ $assignment->instructions }}</p>

                            @if($submission)
                                <div class="tu-submission-box">
                                    <p class="tu-submission-title">Your submission</p>

                                    <p class="tu-item-meta">
                                        Status: {{ str_replace('_', ' ', ucfirst($submission->status)) }}
                                        @if($submission->submitted_at)
                                            · Submitted {{ $submission->submitted_at->diffForHumans() }}
                                        @endif
                                    </p>

                                    @if($submission->submission_text)
                                        <p class="tu-item-body">{{ $submission->submission_text }}</p>
                                    @endif

                                    @if($submission->attachment_path)
                                        <a href="{{ asset('storage/'.$submission->attachment_path) }}" target="_blank" class="tu-pill">
                                            <i data-lucide="paperclip" class="w-3.5 h-3.5"></i>
                                            Your attachment ({{ $submission->attachment_name ?? 'file' }})
                                        </a>
                                    @endif

                                    @if($submission->feedback || $submission->score !== null)
                                        <div class="mt-3">
                                            @if($submission->score !== null)
                                                <p class="tu-item-meta">Score: {{ $submission->score }}</p>
                                            @endif

                                            @if($submission->feedback)
                                                <p class="tu-submission-title mt-2">Feedback</p>
                                                <p class="tu-item-body">{{ $submission->feedback }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5">
                                    <p class="text-[12px] font-semibold text-slate-800">Submission locked</p>
                                    <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">
                                        You have already submitted this assignment. You cannot submit again or edit your work here.
                                        @if($submission->attachment_path)
                                            Download your uploaded file using the link above if you need a copy.
                                        @else
                                            Your answer was submitted as text only.
                                        @endif
                                    </p>
                                </div>
                            @else
                            <form method="POST" enctype="multipart/form-data" class="mt-4"
                                  action="{{ route('student.workspace.assignments.submit', $assignment) }}">
                                @csrf

                                <textarea name="submission_text" rows="3" class="tu-form-control mb-2"
                                          placeholder="Your answer...">{{ old('submission_text') }}</textarea>
                                @error('submission_text')
                                    <div class="text-[12px] text-blue-700 font-semibold mb-2">{{ $message }}</div>
                                @enderror

                                <input type="file" name="attachment" class="tu-file-input mb-3 @error('attachment') tu-file-input--error @enderror">
                                @error('attachment')
                                    <div class="text-[12px] text-blue-700 font-semibold mb-2">{{ $message }}</div>
                                @enderror

                                <button class="tu-pill" type="submit">
                                    <i data-lucide="file-pen-line" class="w-3.5 h-3.5"></i>
                                    Submit assignment
                                </button>
                            </form>
                            @endif
                        </div>

                    @empty
                        <div class="tu-empty-soft">No assignments yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
