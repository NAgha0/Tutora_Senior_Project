@extends('layouts.app')

@section('title', 'Tutor Students — Tutora')

@section('content')
<style>
  .tutor-students-index.tu-page-shell {
    background: #f3f4f6;
  }

  .tutor-students-index .tu-main-shell {
    --ink: var(--color-sidebar-navy, #0f172a);
    --ink-2: rgba(15, 23, 42, 0.78);
    --ink-3: rgba(15, 23, 42, 0.52);
    color: var(--ink);
    background: #f3f4f6;
    border-radius: 16px;
  }

  .tutor-students-index .tu-students-stat-banner.tu-stat-card {
    flex-wrap: wrap;
    width: 100%;
    margin-bottom: 12px;
  }

  .tutor-students-index .tu-students-stat-banner .tu-course-search-wrap {
    margin-left: auto;
    flex: 1 1 220px;
    max-width: 320px;
    min-width: 0;
  }

  @media (max-width: 640px) {
    .tutor-students-index .tu-students-stat-banner .tu-course-search-wrap {
      margin-left: 0;
      flex: 1 1 100%;
      max-width: none;
    }
  }

  .tutor-students-index .tu-main-shell .tu-card.tu-blue-stat-border {
    border: 3px solid var(--blue-300);
  }

  .tutor-students-index .tu-main-shell .tu-card.tu-blue-stat-border:hover {
    border-color: var(--blue-400);
  }

  .tutor-students-index .tu-main-shell .tu-card.tu-students-list-card,
  .tutor-students-index .tu-main-shell .tu-card.tu-students-list-card:hover {
    border: none;
  }

  .tutor-students-index .tu-course-search-wrap {
    min-width: 0;
    width: 100%;
  }

  .tutor-students-index .tu-course-search-input {
    width: 100%;
    min-height: 40px;
    padding: 0 14px 0 40px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: var(--color-sidebar-navy, #0f172a);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .tutor-students-index .tu-course-search-input::placeholder {
    color: rgba(15, 23, 42, 0.45);
    font-weight: 500;
  }

  .tutor-students-index .tu-course-search-input:focus {
    outline: none;
    border-color: #93c5fd;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
  }

  .tutor-students-index .tu-course-search-field {
    position: relative;
  }

  .tutor-students-index .tu-course-search-field .tu-course-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 16px;
    height: 16px;
    color: rgba(15, 23, 42, 0.4);
    pointer-events: none;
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

  /* List rows: fixed student block + horizontally scrollable course pills */
  .tutor-students-index .tu-students-grid-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .tutor-students-index .tu-student-list-row.tu-card {
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
  }

  /* Fixed width: never grows/shrinks with how many course pills exist */
  .tutor-students-index .tu-student-name-col {
    flex: 0 0 200px;
    width: 200px;
    min-width: 200px;
    max-width: 200px;
    flex-shrink: 0;
  }

  @media (max-width: 520px) {
    .tutor-students-index .tu-student-name-col {
      flex-basis: 148px;
      width: 148px;
      min-width: 148px;
      max-width: 148px;
    }
  }

  .tutor-students-index .tu-student-name-col .tu-course-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.35;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .tutor-students-index .tu-student-name-col .tu-course-meta {
    font-size: 12px;
    color: var(--ink-2);
    line-height: 1.45;
    margin-top: 2px;
    word-break: break-word;
    overflow-wrap: anywhere;
  }

  .tutor-students-index .tu-student-name-col .tu-course-meta.is-placeholder {
    color: var(--ink-3);
  }

  /* Viewport: horizontal scroll; stretch to row height so pills sit on vertical center */
  .tutor-students-index .tu-student-courses-scroll {
    flex: 1 1 auto;
    min-width: 0;
    min-height: 0;
    align-self: stretch;
    display: flex;
    flex-direction: column;
    justify-content: center;
    overflow-x: auto;
    overflow-y: hidden;
    padding: 4px 2px 6px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
  }

  .tutor-students-index .tu-student-courses-scroll::-webkit-scrollbar {
    height: 6px;
  }

  .tutor-students-index .tu-student-courses-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 999px;
  }

  /* Pills anchored to the right of the strip; overflow scrolls left to see earlier links */
  .tutor-students-index .tu-student-courses-scroll-inner {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    align-items: center;
    justify-content: flex-end;
    gap: 0;
    min-width: 100%;
    width: max-content;
    flex: 0 0 auto;
    box-sizing: border-box;
  }

  .tutor-students-index .tu-student-courses-pills {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    flex: 0 0 auto;
  }

  .tutor-students-index a.tu-student-course-pill {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    max-width: min(420px, 85vw);
    padding: 8px 16px;
    border-radius: 9999px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    line-height: 1.35;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    background: var(--blue-50);
    color: var(--blue);
    border: 1px solid #bfdbfe;
    box-shadow: 0 1px 0 rgba(255, 255, 255, 0.6) inset;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
  }

  .tutor-students-index a.tu-student-course-pill:hover {
    background: var(--blue-100);
    border-color: #93c5fd;
    color: var(--blue-600);
    transform: translateY(-1px);
  }

  .tutor-students-index a.tu-student-course-pill:focus-visible {
    outline: none;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.22);
  }

  .tutor-students-index .tu-student-course-pill.is-empty {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    background: #f3f4f6;
    color: var(--ink-3);
    border-color: #e2e8f0;
    font-weight: 600;
    letter-spacing: 0.04em;
  }
</style>

<div class="tu-page-shell tutor-students-index">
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
                    <h1 class="tu-title">My Students</h1>
                    <p class="tu-subtitle">These students are linked to you through accepted tutoring relationships.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('tutor.dashboard') }}"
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

        <div class="tu-card tu-stat-card tu-blue-stat-border tu-students-stat-banner tu-in tu-d-2">
            <span class="tu-section-icon tu-bg-blue-50">
                <i data-lucide="users" class="w-4 h-4 tu-text-blue"></i>
            </span>
            <div class="tu-stat-copy">
                <p>Total Students</p>
                <p>{{ $students->count() }}</p>
            </div>

            <div class="tu-course-search-wrap">
                <label class="sr-only" for="tu-student-search">Search students</label>
                <div class="tu-course-search-field">
                    <i data-lucide="search" class="tu-course-search-icon"></i>
                    <input type="search"
                           id="tu-student-search"
                           class="tu-course-search-input"
                           placeholder="Search by name, major, course, or email…"
                           autocomplete="off">
                </div>
            </div>
        </div>

        <div class="tu-card tu-students-list-card tu-in tu-d-6 p-4">
            <div class="overflow-auto tu-scroll rounded-lg border border-slate-200 p-4">
                <div class="tu-students-grid-list" id="tu-students-grid">
                    @forelse ($students->sortBy(fn ($student) => mb_strtolower(trim(($student->display_name ?? '') . ' ' . ($student->name ?? '') . ' ' . ($student->last_name ?? '')))) as $student)
                        @php
                            $majorLabel = $student->major->name ?? null;
                            $studentCourses = $coursesByStudentId->get($student->id, collect());
                            $courseSearchBits = $studentCourses->map(function ($c) {
                                return trim(
                                    ($c->title ?? '') . ' '
                                    . ($c->code ?? '') . ' '
                                    . ($c->department->name ?? '')
                                );
                            })->implode(' ');
                            $needle = mb_strtolower(trim(
                                ($student->display_name ?? '') . ' '
                                . ($student->email ?? '') . ' '
                                . ($majorLabel ?? '') . ' '
                                . $courseSearchBits
                            ));
                        @endphp
                        <div class="tu-card tu-student-list-row tu-student-grid-item tu-in tu-d-6"
                             data-student-search="{{ e($needle) }}">
                            <div class="tu-student-name-col">
                                <div class="tu-course-title">{{ $student->display_name }}</div>
                                <div class="tu-course-meta {{ $majorLabel ? '' : 'is-placeholder' }}">
                                    {{ $majorLabel ?? 'Major not set' }}
                                </div>
                            </div>

                            <div class="tu-student-courses-scroll" role="region"
                                 aria-label="Courses tutored for {{ $student->display_name }}">
                                <div class="tu-student-courses-scroll-inner">
                                    <div class="tu-student-courses-pills">
                                        @forelse ($studentCourses->sortBy(fn ($course) => mb_strtolower(trim(($course->title ?? '') . ' ' . ($course->code ?? '')))) as $course)
                                            <a href="{{ route('tutor.workspace.students.show', [$student, $course]) }}"
                                               class="tu-student-course-pill"
                                               title="{{ $course->title }}{{ $course->code ? ' (' . $course->code . ')' : '' }}"
                                               aria-label="Open {{ $course->title }} workspace for {{ $student->display_name }}">
                                                {{ mb_strtoupper($course->title) }}
                                            </a>
                                        @empty
                                            <span class="tu-student-course-pill is-empty">No linked courses</span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="w-full">
                            <div class="tu-card tu-empty-state border-0 shadow-none">
                                <span class="w-16 h-16 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                                    <i data-lucide="users" class="w-7 h-7 tu-text-blue"></i>
                                </span>
                                <p>No students are currently connected to you through accepted tutoring requests.</p>
                                <p>Once students are linked to your tutoring relationships, they will appear here.</p>
                            </div>
                        </div>
                    @endforelse

                    @if($students->isNotEmpty())
                        <div id="tu-student-filter-empty" class="w-full hidden">
                            <div class="tu-empty-state py-8">
                                <p>No students match your search.</p>
                                <p>Try a different name, major, course, or email.</p>
                            </div>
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
(function () {
    var input = document.getElementById('tu-student-search');
    if (!input) return;

    var items = document.querySelectorAll('#tu-students-grid .tu-student-grid-item');
    var emptyEl = document.getElementById('tu-student-filter-empty');

    function apply() {
        var q = (input.value || '').trim().toLowerCase();
        var visible = 0;

        items.forEach(function (el) {
            var hay = (el.getAttribute('data-student-search') || '').toLowerCase();
            var show = !q || hay.indexOf(q) !== -1;
            el.classList.toggle('hidden', !show);
            if (show) {
                visible++;
            }
        });

        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visible !== 0 || items.length === 0);
        }
    }

    input.addEventListener('input', apply);
    input.addEventListener('search', apply);
    apply();
})();

(function () {
    function scrollCoursesToEnd() {
        document.querySelectorAll('.tu-student-courses-scroll').forEach(function (el) {
            if (el.scrollWidth > el.clientWidth) {
                el.scrollLeft = el.scrollWidth - el.clientWidth;
            }
        });
    }

    scrollCoursesToEnd();
    window.addEventListener('load', scrollCoursesToEnd);
    requestAnimationFrame(function () {
        requestAnimationFrame(scrollCoursesToEnd);
    });
})();
</script>
@endsection
