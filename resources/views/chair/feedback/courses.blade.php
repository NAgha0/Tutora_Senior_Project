@extends('layouts.app')

@section('title', 'Tutor ratings — Tutora')

@section('content')
    <style>
        .chair-feedback-courses-index.tu-page-shell {
            background: #f3f4f6;
        }

        .chair-feedback-courses-index .tu-main-shell {
            --ink: var(--color-sidebar-navy, #0f172a);
            --ink-2: rgba(15, 23, 42, 0.78);
            --ink-3: rgba(15, 23, 42, 0.52);
            color: var(--ink);
            background: #f3f4f6;
            border-radius: 16px;
        }

        .chair-feedback-courses-index .tu-feedback-stat-banner.tu-stat-card {
            flex-wrap: wrap;
            width: 100%;
            margin-bottom: 12px;
            align-items: center;
            gap: 12px 16px;
        }

        .chair-feedback-courses-index .tu-feedback-stat-banner .tu-course-search-wrap {
            margin-left: auto;
            flex: 1 1 240px;
            max-width: 340px;
            min-width: 0;
        }

        .chair-feedback-courses-index .tu-course-search-input {
            width: 100%;
            min-height: 40px;
            padding: 0 14px 0 40px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: var(--ink);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .chair-feedback-courses-index .tu-course-search-input::placeholder {
            color: rgba(15, 23, 42, 0.45);
            font-weight: 500;
        }

        .chair-feedback-courses-index .tu-course-search-input:focus {
            outline: none;
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .chair-feedback-courses-index .tu-course-search-field {
            position: relative;
        }

        .chair-feedback-courses-index .tu-course-search-field .tu-course-search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(15, 23, 42, 0.4);
            pointer-events: none;
        }

        .chair-feedback-courses-index .tu-feedback-courses-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .chair-feedback-courses-index .tu-feedback-course-row.tu-card {
            padding: 14px 16px;
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px 20px;
            min-width: 0;
        }

        .chair-feedback-courses-index .tu-feedback-course-main {
            flex: 1 1 200px;
            min-width: 0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px 14px;
        }

        .chair-feedback-courses-index .tu-feedback-course-code {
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

        .chair-feedback-courses-index .tu-feedback-course-title-block {
            flex: 1 1 160px;
            min-width: 0;
        }

        .chair-feedback-courses-index .tu-feedback-course-title-block .tu-course-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.35;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .chair-feedback-courses-index .tu-feedback-course-title-block .tu-course-meta {
            font-size: 12px;
            color: var(--ink-2);
            line-height: 1.45;
            margin-top: 2px;
        }

        .chair-feedback-courses-index .tu-feedback-course-metrics {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px 24px;
            flex: 0 1 auto;
        }

        .chair-feedback-courses-index .tu-feedback-metric {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .chair-feedback-courses-index .tu-feedback-metric-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--ink-3);
        }

        .chair-feedback-courses-index .tu-feedback-metric-value {
            font-size: 15px;
            font-weight: 700;
            color: var(--ink);
        }

        .chair-feedback-courses-index .tu-feedback-course-actions {
            flex: 0 0 auto;
            margin-left: auto;
        }

        .chair-feedback-courses-index .tu-feedback-eval-btn {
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

        .chair-feedback-courses-index .tu-feedback-eval-btn:hover {
            background: var(--blue-100);
            border-color: #93c5fd;
            color: var(--blue-600);
            transform: translateY(-1px);
        }

        .chair-feedback-courses-index .tu-feedback-eval-btn:focus-visible {
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.22);
        }

        .chair-feedback-courses-index .tu-inline-alerts {
            margin-bottom: 12px;
        }

        .chair-feedback-courses-index .tu-alert {
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            border: 1px solid;
        }

        .chair-feedback-courses-index .tu-alert-success {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .chair-feedback-courses-index .tu-alert-error {
            background: #fef2f2;
            border-color: #fecdd3;
            color: #9f1239;
        }

        .chair-feedback-courses-index .tu-btn-soft-logout-blue {
            background: #2563eb;
            color: #ffffff;
            border: 1px solid #1d4ed8;
        }

        .chair-feedback-courses-index .tu-btn-soft-logout-blue:hover {
            background: #1d4ed8;
            color: #fff;
            box-shadow: 0 8px 18px -12px rgba(30, 58, 138, 0.45);
        }

        @media (max-width: 640px) {
            .chair-feedback-courses-index .tu-feedback-stat-banner .tu-course-search-wrap,
            .chair-feedback-courses-index .tu-feedback-course-actions {
                margin-left: 0;
                width: 100%;
                max-width: none;
            }

            .chair-feedback-courses-index .tu-feedback-course-actions .tu-feedback-eval-btn {
                width: 100%;
            }
        }
    </style>

    
    <div class="tu-page-shell chair-feedback-courses-index">
        @include('chair.partials.sidebar')

        <main class="tu-main-shell">
            <div class="tu-topbar tu-in tu-d-1">
                <div class="tu-header-group">
                    <button
                        id="tu-drawer-open"
                        class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                        type="button"
                        aria-label="Open menu">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <div class="min-w-0">
                        <h1 class="tu-title">Course Reviews</h1>
                        <p class="tu-subtitle">
                            Open a course to read student evaluations and ratings for tutors in {{ $department->name }}.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('chair.dashboard') }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                    </a>

                    <a href="{{ route('logout') }}" class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                    </a>
                </div>
            </div>

            @if (session('success') || session('error'))
                <div class="tu-inline-alerts">
                    @if (session('success'))
                        <div class="tu-alert tu-alert-success">
                            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="tu-alert tu-alert-error mt-2">
                            <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
                        </div>
                    @endif
                </div>
            @endif

            <div class="tu-card tu-stat-card tu-feedback-stat-banner tu-in tu-d-2">
                <span class="tu-section-icon tu-bg-blue-50">
                    <i data-lucide="messages-square" class="w-4 h-4 tu-text-blue"></i>
                </span>
                <div class="tu-stat-copy">
                    <p>Total Reviews</p>
                    <p>{{ $totalReviews }}</p>
                </div>

                <div class="tu-stat-copy">
                    <p>Department Average</p>
                    <p>{{ $departmentOverallAverage !== null ? number_format($departmentOverallAverage, 1) . '/5' : '—' }}</p>
                </div>

                <div class="tu-course-search-wrap">
                    <label class="sr-only" for="chair-course-search">Search courses</label>
                    <div class="tu-course-search-field">
                        <i data-lucide="search" class="tu-course-search-icon"></i>
                        <input
                            type="search"
                            id="chair-course-search"
                            class="tu-course-search-input"
                            placeholder="Search by name, code, or department..."
                            autocomplete="off">
                    </div>
                </div>
            </div>

            <div class="tu-card tu-feedback-list-card tu-in tu-d-6 p-4">
                <div class="overflow-auto tu-scroll rounded-lg border border-slate-200 p-4">
                    <div class="tu-feedback-courses-list" id="chair-courses-grid">
                        @forelse ($courses->sortBy(fn ($course) => mb_strtolower(trim(($course->title ?? '') . ' ' . ($course->code ?? '')))) as $course)
                            @php
                                $stats = $statsByCourse->get($course->id);
                                $avg = $stats && $stats->avg_overall !== null ? round((float) $stats->avg_overall, 2) : null;
                                $count = $stats ? (int) $stats->review_count : 0;
                                $needle = mb_strtolower(trim(($course->code ?? '') . ' ' . ($course->title ?? '')));
                            @endphp

                            <div class="tu-card tu-feedback-course-row tu-feedback-grid-item tu-in tu-d-6"
                                data-course-search="{{ e($needle) }}">
                                <div class="tu-feedback-course-main">
                                    <span class="tu-feedback-course-code">{{ $course->code }}</span>
                                    <div class="tu-feedback-course-title-block">
                                        <div class="tu-course-title" title="{{ $course->title }}">{{ $course->title }}</div>
                                        <div class="tu-course-meta">{{ $department->code }} {{ $department->name }}</div>
                                    </div>
                                </div>

                                <div class="tu-feedback-course-metrics">
                                    <div class="tu-feedback-metric">
                                        <span class="tu-feedback-metric-label">Reviews</span>
                                        <span class="tu-feedback-metric-value">{{ $count }}</span>
                                    </div>
                                    <div class="tu-feedback-metric">
                                        <span class="tu-feedback-metric-label">Avg. rating</span>
                                        <span class="tu-feedback-metric-value">{{ $avg !== null ? number_format((float) $avg, 2) : '—' }}</span>
                                    </div>
                                </div>

                                <div class="tu-feedback-course-actions">
                                    <a href="{{ route('chair.feedback.courses.show', $course) }}" class="tu-feedback-eval-btn">
                                        <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                                        Evaluations
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="tu-empty-state py-8">
                                <p>No courses in this department.</p>
                                <p>Courses will appear here once they are added to your department.</p>
                            </div>
                        @endforelse

                        @if ($courses->isNotEmpty())
                            <div id="chair-course-filter-empty" class="w-full d-none">
                                <div class="tu-empty-state py-8">
                                    <p>No courses match your search.</p>
                                    <p>Try a different course title or code.</p>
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
        (function() {
            var input = document.getElementById('chair-course-search');
            if (!input) return;

            var items = document.querySelectorAll('#chair-courses-grid .tu-feedback-grid-item');
            var emptyEl = document.getElementById('chair-course-filter-empty');

            function apply() {
                var q = (input.value || '').trim().toLowerCase();
                var visible = 0;

                items.forEach(function(el) {
                    var hay = (el.getAttribute('data-course-search') || '').toLowerCase();
                    var show = !q || hay.indexOf(q) !== -1;
                    el.classList.toggle('d-none', !show);
                    if (show) {
                        visible++;
                    }
                });

                if (emptyEl) {
                    emptyEl.classList.toggle('d-none', visible !== 0 || items.length === 0);
                }
            }

            input.addEventListener('input', apply);
            input.addEventListener('search', apply);
            apply();
        })();
    </script>
@endsection
