@extends('layouts.app')

@section('title', 'Feedback — Tutora')

@section('content')
@php
$totalReviews = $courses->sum('evaluations_count');
@endphp

<style>
  .tutor-feedback-courses-index.tu-page-shell {
    background: #f3f4f6;
  }

  .tutor-feedback-courses-index .tu-main-shell {
    --ink: var(--color-sidebar-navy, #0f172a);
    --ink-2: rgba(15, 23, 42, 0.78);
    --ink-3: rgba(15, 23, 42, 0.52);
    color: var(--ink);
    background: #f3f4f6;
    border-radius: 16px;
  }

  .tutor-feedback-courses-index .tu-feedback-stat-banner.tu-stat-card {
    flex-wrap: wrap;
    width: 100%;
    margin-bottom: 12px;
    align-items: center;
    gap: 12px 16px;
  }

  .tutor-feedback-courses-index .tu-feedback-stat-banner .tu-course-search-wrap {
    margin-left: auto;
    flex: 1 1 220px;
    max-width: 320px;
    min-width: 0;
  }

  @media (max-width: 640px) {
    .tutor-feedback-courses-index .tu-feedback-stat-banner .tu-course-search-wrap {
      margin-left: 0;
      flex: 1 1 100%;
      max-width: none;
    }
  }

  .tutor-feedback-courses-index .tu-main-shell .tu-card.tu-blue-stat-border {
    border: 3px solid var(--blue-300);
  }

  .tutor-feedback-courses-index .tu-main-shell .tu-card.tu-blue-stat-border:hover {
    border-color: var(--blue-400);
  }

  .tutor-feedback-courses-index .tu-main-shell .tu-card.tu-feedback-list-card,
  .tutor-feedback-courses-index .tu-main-shell .tu-card.tu-feedback-list-card:hover {
    border: none;
  }

  .tutor-feedback-courses-index .tu-course-search-input {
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

  .tutor-feedback-courses-index .tu-course-search-input::placeholder {
    color: rgba(15, 23, 42, 0.45);
    font-weight: 500;
  }

  .tutor-feedback-courses-index .tu-course-search-input:focus {
    outline: none;
    border-color: #93c5fd;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
  }

  .tutor-feedback-courses-index .tu-course-search-field {
    position: relative;
  }

  .tutor-feedback-courses-index .tu-course-search-field .tu-course-search-icon {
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

  .tutor-feedback-courses-index .tu-feedback-courses-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .tutor-feedback-courses-index .tu-feedback-course-row.tu-card {
    padding: 14px 16px;
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px 20px;
    min-width: 0;
  }

  .tutor-feedback-courses-index .tu-feedback-course-main {
    flex: 1 1 200px;
    min-width: 0;
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px 14px;
  }

  .tutor-feedback-courses-index .tu-feedback-course-code {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    background: var(--blue-50);
    color: var(--blue);
    border: 1px solid #bfdbfe;
  }

  .tutor-feedback-courses-index .tu-feedback-course-title-block {
    flex: 1 1 160px;
    min-width: 0;
  }

  .tutor-feedback-courses-index .tu-feedback-course-title-block .tu-course-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.35;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .tutor-feedback-courses-index .tu-feedback-course-title-block .tu-course-meta {
    font-size: 12px;
    color: var(--ink-2);
    line-height: 1.45;
    margin-top: 2px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .tutor-feedback-courses-index .tu-feedback-course-title-block .tu-course-meta.is-placeholder {
    color: var(--ink-3);
  }

  .tutor-feedback-courses-index .tu-feedback-course-metrics {
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    align-items: center;
    gap: 16px 24px;
    flex: 0 1 auto;
  }

  .tutor-feedback-courses-index .tu-feedback-metric {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
  }

  .tutor-feedback-courses-index .tu-feedback-metric-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--ink-3);
  }

  .tutor-feedback-courses-index .tu-feedback-metric-value {
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
  }

  .tutor-feedback-courses-index .tu-feedback-course-actions {
    flex: 0 0 auto;
    margin-left: auto;
  }

  @media (max-width: 640px) {
    .tutor-feedback-courses-index .tu-feedback-course-actions {
      margin-left: 0;
      width: 100%;
    }

    .tutor-feedback-courses-index .tu-feedback-course-actions .tu-feedback-eval-btn {
      width: 100%;
      justify-content: center;
    }
  }

  .tutor-feedback-courses-index .tu-feedback-eval-btn {
    min-height: 40px;
    padding: 0 22px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    background: var(--blue-50);
    color: var(--blue);
    border: 1px solid #bfdbfe;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.15s ease;
    white-space: nowrap;
  }

  .tutor-feedback-courses-index .tu-feedback-eval-btn:hover {
    background: var(--blue-100);
    border-color: #93c5fd;
    color: var(--blue-600);
    transform: translateY(-1px);
  }

  .tutor-feedback-courses-index .tu-feedback-eval-btn:focus-visible {
    outline: none;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.22);
  }
</style>

<div class="tu-page-shell tutor-feedback-courses-index">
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
                    <h1 class="tu-title">Course Reviews</h1>
                    <p class="tu-subtitle">Open a course to read student evaluations and ratings from your tutoring sessions.</p>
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

        <div class="tu-card tu-stat-card tu-blue-stat-border tu-feedback-stat-banner tu-in tu-d-2">
            <span class="tu-section-icon tu-bg-blue-50">
                <i data-lucide="messages-square" class="w-4 h-4 tu-text-blue"></i>
            </span>
            <div class="tu-stat-copy">
                <p>Total Reviews</p>
                <p>{{ $totalReviews }}</p>
            </div>

            <div class="tu-course-search-wrap">
                <label class="sr-only" for="tu-feedback-course-search">Search courses</label>
                <div class="tu-course-search-field">
                    <i data-lucide="search" class="tu-course-search-icon"></i>
                    <input type="search"
                           id="tu-feedback-course-search"
                           class="tu-course-search-input"
                           placeholder="Search by name, code, or department…"
                           autocomplete="off">
                </div>
            </div>
        </div>

        <div class="tu-card tu-feedback-list-card tu-in tu-d-6 p-4">
            <div class="overflow-auto tu-scroll rounded-lg border border-slate-200 p-4">
                <div class="tu-feedback-courses-list" id="tu-feedback-courses-grid">
                    @forelse ($courses->sortBy(fn ($course) => mb_strtolower(trim(($course->title ?? '') . ' ' . ($course->code ?? '')))) as $course)
                        @php
                            $dept = $course->department;
                            $deptLabel = $dept
                                ? trim(($dept->code ?? '') . ' ' . ($dept->name ?? ''))
                                : '';
                            $needle = mb_strtolower(trim(
                                ($course->code ?? '') . ' '
                                . ($course->title ?? '') . ' '
                                . $deptLabel
                            ));
                            $avg = $course->average_rating;
                        @endphp
                        <div class="tu-card tu-feedback-course-row tu-feedback-grid-item tu-in tu-d-6"
                             data-course-search="{{ e($needle) }}">
                            <div class="tu-feedback-course-main">
                                <span class="tu-feedback-course-code">{{ $course->code }}</span>
                                <div class="tu-feedback-course-title-block">
                                    <div class="tu-course-title" title="{{ $course->title }}">{{ $course->title }}</div>
                                    <div class="tu-course-meta {{ $deptLabel ? '' : 'is-placeholder' }}">
                                        {{ $deptLabel ?: 'Department not set' }}
                                    </div>
                                </div>
                            </div>

                            <div class="tu-feedback-course-metrics">
                                <div class="tu-feedback-metric">
                                    <span class="tu-feedback-metric-label">Reviews</span>
                                    <span class="tu-feedback-metric-value">{{ $course->evaluations_count }}</span>
                                </div>
                                <div class="tu-feedback-metric">
                                    <span class="tu-feedback-metric-label">Avg. rating</span>
                                    <span class="tu-feedback-metric-value">{{ $avg !== null ? number_format((float) $avg, 2) : '—' }}</span>
                                </div>
                            </div>

                            <div class="tu-feedback-course-actions">
                                <a href="{{ route('tutor.feedback.course', $course->id) }}"
                                   class="tu-feedback-eval-btn">
                                    <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                                    Evaluations
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="w-full">
                            <div class="tu-card tu-empty-state border-0 shadow-none">
                                <span class="w-16 h-16 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                                    <i data-lucide="book-x" class="w-7 h-7 tu-text-blue"></i>
                                </span>
                                <p>No courses yet.</p>
                                <p>When you tutor courses and students leave feedback, those courses will appear here.</p>
                            </div>
                        </div>
                    @endforelse

                    @if($courses->isNotEmpty())
                        <div id="tu-feedback-filter-empty" class="w-full hidden">
                            <div class="tu-empty-state py-8">
                                <p>No courses match your search.</p>
                                <p>Try a different course name, code, or department.</p>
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
    var searchInput = document.getElementById('tu-feedback-course-search');
    if (!searchInput) return;

    var items = document.querySelectorAll('#tu-feedback-courses-grid .tu-feedback-grid-item');
    var emptyEl = document.getElementById('tu-feedback-filter-empty');

    function apply() {
        var q = (searchInput.value || '').trim().toLowerCase();
        var visible = 0;

        items.forEach(function (el) {
            var hay = (el.getAttribute('data-course-search') || '').toLowerCase();
            var show = !q || hay.indexOf(q) !== -1;
            el.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visible !== 0 || items.length === 0);
        }
    }

    searchInput.addEventListener('input', apply);
    searchInput.addEventListener('search', apply);
    apply();
})();
</script>
@endsection
