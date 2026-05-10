@extends('layouts.app')

@section('title', 'Student Workspace · Tutora')

@section('content')
<style>
  .tutor-student-show .tu-main-shell {
    --ink: var(--color-sidebar-navy, #0f172a);
    --ink-2: rgba(15, 23, 42, 0.78);
    --ink-3: rgba(15, 23, 42, 0.52);
    color: var(--ink);
    background: #f3f4f6;
    border-radius: 16px;
  }

  .tutor-student-show .tu-main-shell .tu-card.tu-student-panel-card,
  .tutor-student-show .tu-main-shell .tu-card.tu-student-panel-card:hover {
    border: none;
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
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), inset 0 1px 0 rgba(255, 255, 255, 0.28);
    transition: transform 0.18s ease, box-shadow 0.22s ease, background-color 0.22s ease, border-color 0.22s ease, color 0.22s ease;
    white-space: nowrap;
  }

  .tu-pill:hover {
    transform: translateY(-1px);
  }

  .tu-pill-success {
    background: #2563eb;
    color: #fff;
    border-color: #1d4ed8;
  }

  .tu-pill-success:hover {
    background: #1d4ed8;
    box-shadow: 0 10px 18px -14px rgba(37, 99, 235, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.2);
  }

  .tu-pill-request {
    background: #e8f0fe;
    color: #1d4ed8;
    border-color: #bfdbfe;
  }

  .tu-pill-request:hover {
    background: #dbeafe;
    box-shadow: 0 10px 18px -14px rgba(30, 64, 175, 0.15), inset 0 1px 0 rgba(255, 255, 255, 0.32);
  }

  .tutor-student-show a.tu-pill-compact {
    min-height: 36px;
    padding: 0 14px;
    font-size: 12px;
  }

  .tutor-student-show .tu-pill-chip {
    min-height: 28px;
    padding: 0 12px;
    font-size: 10px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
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

  .tutor-student-show .tu-workspace-context-card {
    border: 3px solid var(--blue-300);
    border-radius: 16px;
    background: #fff;
  }

  .tutor-student-show .tu-workspace-context-title {
    font-size: 17px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.35;
    margin: 0;
  }

  .tutor-student-show .tu-panel-links {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .tutor-student-show .tu-assignment-item {
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 16px;
    background: #fff;
    margin-bottom: 12px;
  }

  .tutor-student-show .tu-assignment-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.3;
  }

  .tutor-student-show .tu-assignment-text {
    font-size: 13px;
    line-height: 1.6;
    color: var(--ink-2);
    margin-top: 8px;
  }

  .tutor-student-show .tu-assignment-meta {
    font-size: 12px;
    color: var(--ink-2);
    line-height: 1.5;
  }

  .tutor-student-show .tu-review-wrap {
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px solid #e2e8f0;
  }

  .tutor-student-show .tu-review-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: 8px;
  }

  .tutor-student-show .tu-field,
  .tutor-student-show .tu-textarea {
    width: 100%;
    border-radius: 14px !important;
    border: 1px solid #dbeafe !important;
    background: #fff !important;
    font-size: 13px !important;
    color: var(--ink) !important;
    padding: 11px 12px !important;
    box-shadow: none !important;
  }

  .tutor-student-show .tu-field:focus,
  .tutor-student-show .tu-textarea:focus {
    border-color: var(--blue, #2563eb) !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
    outline: none !important;
  }

  .tutor-student-show .tu-score-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px 14px;
    margin-bottom: 8px;
  }

  .tutor-student-show .tu-score-row label {
    font-size: 12px;
    font-weight: 600;
    color: var(--ink-3);
    margin: 0;
  }

  .tutor-student-show .tu-score-row .tu-field {
    max-width: 140px;
  }

  .tutor-student-show .tu-overview-card {
    padding: 14px;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #fff;
    height: 100%;
  }

  .tutor-student-show .tu-overview-label {
    font-size: 11px;
    color: var(--ink-3);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 6px;
  }

  .tutor-student-show .tu-overview-value {
    font-size: 14px;
    font-weight: 600;
    color: var(--ink);
    line-height: 1.45;
  }

</style>

<div class="tu-page-shell tutor-student-show">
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
                    <h1 class="tu-title">Student Workspace</h1>
                    <p class="tu-subtitle">Manage student-specific materials and review assignment submissions.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('tutor.workspace.students.index') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        @if(session('success') || $errors->any())
            <div class="tu-inline-alerts">
                @if(session('success'))
                    <div class="tu-in tu-alert-success rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="tu-in tu-alert-error rounded-xl px-4 py-2.5">
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <div class="tu-card tu-workspace-context-card tu-in tu-d-2 p-4 sm:p-5 flex flex-wrap items-center justify-between gap-4 mb-4">
            <div class="min-w-0 flex-1">
                <p class="tu-workspace-context-title">
                    {{ $student->display_name ?? $student->name }}@if ($selectedCourse) — {{ $selectedCourse->title }}@endif
                </p>
                @if (! $selectedCourse)
                    <p class="text-xs text-slate-500 mt-1 mb-0">Open a course from the Students page to load this workspace.</p>
                @endif
            </div>
        </div>

        @if ($selectedCourse)
            <div class="tu-card tu-student-panel-card tu-in tu-d-3 p-4">

                @include('tutor.workspace.students.partials.grade-detail')

                <div class="tu-card p-4 h-full mb-4">
                    <div class="tu-card-header">
                        <div class="tu-card-header-left">
                            <span class="tu-section-icon tu-bg-blue-50">
                                <i data-lucide="user-round" class="w-4 h-4 tu-text-blue"></i>
                            </span>
                            <div class="tu-card-copy">
                                <h2>Student course</h2>
                                <p>Materials, announcements, and assignments for this student in this course.</p>
                            </div>
                        </div>
                    </div>

                    <div class="tu-panel-links">
                        <a href="{{ route('tutor.workspace.students.courses.materials.index', [$student, $selectedCourse]) }}" class="tu-pill tu-pill-success tu-pill-compact">
                            <i data-lucide="files" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                            Materials
                        </a>
                        <a href="{{ route('tutor.workspace.students.courses.announcements.index', [$student, $selectedCourse]) }}" class="tu-pill tu-pill-success tu-pill-compact">
                            <i data-lucide="megaphone" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                            Announcements
                        </a>
                        <a href="{{ route('tutor.workspace.students.courses.assignments.index', [$student, $selectedCourse]) }}" class="tu-pill tu-pill-success tu-pill-compact">
                            <i data-lucide="clipboard-list" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                            Assignments
                        </a>
                    </div>
                </div>

                <div class="tu-card p-4 h-full">
                    <div class="tu-card-header">
                        <div class="tu-card-header-left">
                            <span class="tu-section-icon tu-bg-blue-50">
                                <i data-lucide="clipboard-check" class="w-4 h-4 tu-text-blue"></i>
                            </span>
                            <div class="tu-card-copy">
                                <h2>Assignments</h2>
                                <p>Review student submissions and save feedback.</p>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs"
                            data-tu-collapsible-toggle
                            data-tu-collapsible-toggle-default="hidden"
                        >
                            Show
                        </button>
                    </div>

                    <div class="overflow-auto tu-scroll rounded-lg border border-slate-200 p-3 bg-slate-50/50 hidden" data-tu-collapsible-body>
                        @forelse($assignments as $assignment)
                            @php $submission = $assignment->submissions->first(); @endphp

                        <div class="tu-assignment-item">
                            <div class="flex items-start justify-between gap-3 flex-wrap">
                                <div>
                                    <div class="tu-assignment-title">{{ $assignment->title }}</div>
                                </div>

                                <span class="tu-pill tu-pill-request tu-pill-chip">Assignment</span>
                            </div>

                            @if ($submission)
                                <div class="flex flex-col gap-1.5 mt-2 mb-2">
                                    <div class="tu-assignment-meta">
                                        Status: {{ str_replace('_', ' ', ucfirst($submission->status)) }}
                                    </div>

                                    @if ($submission->submitted_at)
                                        <div class="tu-assignment-meta">
                                            Submitted {{ $submission->submitted_at->diffForHumans() }}
                                        </div>
                                    @endif

                                    @if (!is_null($submission->score))
                                        @php
                                            $scoreText = (string) $submission->score;
                                            if (is_numeric($submission->score)) {
                                                $scoreText = rtrim(rtrim(number_format((float) $submission->score, 2, '.', ''), '0'), '.');
                                            }
                                            $marksText = null;
                                            if (!is_null($assignment->marks) && is_numeric($assignment->marks)) {
                                                $marksText = rtrim(rtrim(number_format((float) $assignment->marks, 2, '.', ''), '0'), '.');
                                            }
                                        @endphp
                                        <div class="tu-assignment-meta">
                                            Score: {{ $scoreText }}@if($marksText !== null)/{{ $marksText }}@endif
                                        </div>
                                    @endif
                                </div>

                                @if ($submission->submission_text)
                                    <p class="tu-assignment-text mb-2 mt-2">{{ $submission->submission_text }}</p>
                                @endif

                                @if ($submission->attachment_path)
                                    <a href="{{ asset('storage/'.$submission->attachment_path) }}" target="_blank"
                                       class="tu-pill tu-pill-request tu-pill-compact mb-2 inline-flex items-center gap-2">
                                        <i data-lucide="paperclip" class="w-3.5 h-3.5"></i>
                                        Student attachment ({{ $submission->attachment_name ?? 'file' }})
                                    </a>
                                @endif

                                <div class="tu-review-wrap">
                                    <div class="tu-review-label">Review</div>
                                    <button
                                        type="button"
                                        class="tu-pill tu-pill-request tu-pill-compact"
                                        data-tu-review-toggle="{{ $submission->id }}"
                                    >
                                        Edit
                                    </button>

                                    <div class="mt-3 hidden" data-tu-review-body="{{ $submission->id }}">
                                        <form method="POST"
                                            action="{{ route('tutor.workspace.students.courses.submissions.update', [$student, $selectedCourse, $submission]) }}">
                                            @csrf
                                            @method('PATCH')

                                            <textarea name="feedback" rows="3" class="tu-textarea mb-2"
                                                placeholder="Feedback for the student">{{ old('feedback', $submission->feedback) }}</textarea>
                                            @error('feedback')
                                                <div class="text-danger small mb-2">{{ $message }}</div>
                                            @enderror

                                            <div class="tu-score-row">
                                                <label for="tu-score-{{ $submission->id }}">Score</label>
                                                <input id="tu-score-{{ $submission->id }}" type="number" name="score" class="tu-field" step="0.01" min="0"
                                                    value="{{ old('score', $submission->score) }}"
                                                    placeholder="—">
                                            </div>
                                            @error('score')
                                                <div class="text-danger small mb-2">{{ $message }}</div>
                                            @enderror

                                            <button type="submit" class="tu-pill tu-pill-success">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                Save review
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="tu-assignment-meta">No submission yet.</div>
                            @endif
                        </div>

                    @empty
                        <div class="tu-empty-state py-8">
                            <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                                <i data-lucide="clipboard-check" class="w-6 h-6 tu-text-blue"></i>
                            </span>
                            <p>No assignments.</p>
                            <p>Assignments for this course will appear here when available.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

            </div>
        @endif

    </main>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        function initCollapsibles() {
            var toggles = document.querySelectorAll('[data-tu-collapsible-toggle]');
            toggles.forEach(function (toggle) {
                var header = toggle.closest('.tu-card-header');
                if (!header) return;
                var body = header.parentElement && header.parentElement.querySelector('[data-tu-collapsible-body]');
                if (!body) return;

                if (toggle.dataset.tuCollapsibleBound === '1') return;
                toggle.dataset.tuCollapsibleBound = '1';

                var shouldHide = (toggle.getAttribute('data-tu-collapsible-toggle-default') || 'hidden') === 'hidden';
                if (shouldHide) {
                    body.classList.add('hidden');
                    toggle.textContent = 'Show';
                }

                toggle.addEventListener('click', function () {
                    var isHidden = body.classList.contains('hidden');
                    body.classList.toggle('hidden', !isHidden);
                    toggle.textContent = isHidden ? 'Hide' : 'Show';
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCollapsibles);
        } else {
            initCollapsibles();
        }
    })();
</script>

<script>
    (function () {
        function initReviewToggles() {
            var toggles = document.querySelectorAll('[data-tu-review-toggle]');
            toggles.forEach(function (btn) {
                var id = btn.getAttribute('data-tu-review-toggle');
                if (!id) return;
                var body = document.querySelector('[data-tu-review-body="' + id + '"]');
                if (!body) return;

                if (btn.dataset.tuReviewBound === '1') return;
                btn.dataset.tuReviewBound = '1';

                body.classList.add('hidden');
                btn.textContent = 'Edit';

                btn.addEventListener('click', function () {
                    var isHidden = body.classList.contains('hidden');
                    body.classList.toggle('hidden', !isHidden);
                    btn.textContent = isHidden ? 'Hide edit' : 'Edit';
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initReviewToggles);
        } else {
            initReviewToggles();
        }
    })();
</script>
@endsection
