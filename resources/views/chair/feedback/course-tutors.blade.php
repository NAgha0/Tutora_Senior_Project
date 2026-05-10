@extends('layouts.app')

@section('title', $course->code . ' — Tutor ratings — Tutora')

@section('content')
    <style>
        .chair-feedback-course-show.tu-page-shell {
            background: #f3f4f6;
        }

        .chair-feedback-course-show .tu-main-shell {
            --ink: var(--color-sidebar-navy, #0f172a);
            --ink-2: rgba(15, 23, 42, 0.78);
            --ink-3: rgba(15, 23, 42, 0.52);
            color: var(--ink);
            background: #f3f4f6;
            border-radius: 16px;
        }

        .chair-feedback-course-show .tu-feedback-stat-banner.tu-stat-card {
            flex-wrap: wrap;
            width: 100%;
            margin-bottom: 12px;
            align-items: center;
            gap: 12px 16px;
            border: 3px solid var(--blue-300);
        }

        .chair-feedback-course-show .tu-course-code-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 13px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            background: var(--blue-50);
            color: var(--blue);
            border: 1px solid #bfdbfe;
            white-space: nowrap;
        }

        .chair-feedback-course-show .tu-course-title-copy {
            min-width: 0;
            flex: 1 1 260px;
        }

        .chair-feedback-course-show .tu-course-title-copy p:first-child {
            font-size: 15px;
            font-weight: 800;
            color: var(--ink);
            margin: 0;
            line-height: 1.3;
        }

        .chair-feedback-course-show .tu-course-title-copy p:last-child {
            font-size: 12px;
            color: var(--ink-2);
            margin: 2px 0 0;
            line-height: 1.45;
        }

        .chair-feedback-course-show .tu-info-note {
            border-radius: 14px;
            border: 1px solid #bfdbfe;
            background: #ffffff;
            color: rgba(15, 23, 42, 0.72);
            padding: 11px 13px;
            font-size: 12px;
            line-height: 1.5;
            display: flex;
            gap: 9px;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .chair-feedback-course-show .tu-info-note i {
            color: var(--blue);
            flex: 0 0 auto;
            margin-top: 1px;
        }

        .chair-feedback-course-show .tu-tutor-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .chair-feedback-course-show .tu-tutor-row.tu-card {
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            min-width: 0;
        }

        .chair-feedback-course-show .tu-tutor-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px 18px;
            flex-wrap: wrap;
        }

        .chair-feedback-course-show .tu-tutor-main {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1 1 220px;
        }

        .chair-feedback-course-show .tu-tutor-avatar {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            background: linear-gradient(135deg, #ffffff, #dbeafe);
            border: 1px solid #bfdbfe;
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            overflow: hidden;
        }

        .chair-feedback-course-show .tu-tutor-name {
            font-size: 15px;
            font-weight: 800;
            color: var(--ink);
            line-height: 1.3;
        }

        .chair-feedback-course-show .tu-tutor-sub {
            font-size: 12px;
            color: var(--ink-3);
            margin-top: 2px;
        }

        .chair-feedback-course-show .tu-tutor-chips {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 8px;
        }

        .chair-feedback-course-show .tu-feedback-chip {
            min-height: 34px;
            padding: 0 13px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            font-weight: 800;
            color: var(--blue);
            background: var(--blue-50);
            border: 1px solid #bfdbfe;
            white-space: nowrap;
        }

        .chair-feedback-course-show .tu-feedback-chip span {
            color: var(--ink);
        }

        .chair-feedback-course-show .tu-overall-line {
            border-radius: 13px;
            background: #f3f4f6;
            border: 1px solid #e2e8f0;
            padding: 10px 12px;
            font-size: 12px;
            color: var(--ink-2);
            line-height: 1.45;
        }

        .chair-feedback-course-show .tu-overall-line strong {
            color: var(--ink);
            font-weight: 800;
        }

        .chair-feedback-course-show .tu-rating-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .chair-feedback-course-show .tu-rating-pill {
            min-width: 0;
            border-radius: 13px;
            border: 1px solid #e2e8f0;
            background: #fff;
            padding: 9px 10px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
            font-size: 12px;
        }

        .chair-feedback-course-show .tu-rating-pill .tu-rating-label {
            min-width: 0;
            color: var(--ink-3);
            font-weight: 700;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .chair-feedback-course-show .tu-rating-pill .tu-rating-value {
            color: var(--ink);
            font-weight: 800;
            white-space: nowrap;
        }

        .chair-feedback-course-show .tu-btn-soft-logout-blue {
            background: #2563eb;
            color: #ffffff;
            border: 1px solid #1d4ed8;
        }

        .chair-feedback-course-show .tu-btn-soft-logout-blue:hover {
            background: #1d4ed8;
            color: #fff;
            box-shadow: 0 8px 18px -12px rgba(30, 58, 138, 0.45);
        }

        @media (max-width: 900px) {
            .chair-feedback-course-show .tu-rating-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .chair-feedback-course-show .tu-rating-grid {
                grid-template-columns: 1fr;
            }

            .chair-feedback-course-show .tu-tutor-chips {
                width: 100%;
                justify-content: flex-start;
            }
        }
    </style>

    @php
$sortedTutorRows = collect($tutorRows)->sortBy(fn ($row) => mb_strtolower(trim(($row['tutor']?->display_name ?? $row['tutor']?->name ?? ''))));
        $courseReviewCount = $sortedTutorRows->sum(fn ($row) => (int) ($row['review_count'] ?? 0));
        $courseAverage = $sortedTutorRows
            ->pluck('avg_overall')
            ->filter(fn ($value) => $value !== null)
            ->avg();
    @endphp

    <div class="tu-page-shell chair-feedback-course-show">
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
                        <h1 class="tu-title">{{ $course->code }} Reviews</h1>
                        <p class="tu-subtitle">
                            Aggregated tutor feedback for {{ $course->title }} in {{ $department->name }}.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('chair.feedback.courses.index') }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> All courses
                    </a>

                    <a href="{{ route('logout') }}" class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                    </a>
                </div>
            </div>

            <div class="tu-card tu-stat-card tu-feedback-stat-banner tu-in tu-d-2">
                <span class="tu-section-icon tu-bg-blue-50">
                    <i data-lucide="star-half" class="w-4 h-4 tu-text-blue"></i>
                </span>

                <span class="tu-course-code-pill">{{ $course->code }}</span>

                <div class="tu-course-title-copy">
                    <p>{{ $course->title }}</p>
                    <p>{{ $department->code ?? '' }} {{ $department->name }}</p>
                </div>

                <div class="tu-stat-copy">
                    <p>Total Reviews</p>
                    <p>{{ $courseReviewCount }}</p>
                </div>

                <div class="tu-stat-copy">
                    <p>Course Average</p>
                    <p>{{ $courseAverage !== null ? number_format($courseAverage, 1) . '/5' : '—' }}</p>
                </div>
            </div>

            <div class="tu-card tu-feedback-list-card tu-in tu-d-6 p-4">
                <div class="overflow-auto tu-scroll rounded-lg border border-slate-200 p-4">
                    @if ($tutorRows->isEmpty())
                        <div class="tu-empty-state py-8">
                            <p>No evaluations yet</p>
                            <p>When students submit tutor evaluations for this course, aggregated averages will appear here.</p>
                        </div>
                    @else
                        <div class="tu-tutor-list">
                            @foreach ($sortedTutorRows as $row)
                                <div class="tu-card tu-tutor-row tu-in tu-d-6">
                                    <div class="tu-tutor-head">
                                        <div class="tu-tutor-main">
                                            <div class="tu-tutor-avatar user-avatar-round">
                                                @if ($row['tutor'])
                                                    @include('profile.partials.avatar-face', ['user' => $row['tutor']])
                                                @else
                                                    <i data-lucide="user" class="w-5 h-5"></i>
                                                @endif
                                            </div>

                                            <div class="min-w-0">
                                                <div class="tu-tutor-name">
                                                    {{ $row['tutor']?->display_name ?? $row['tutor']?->name ?? 'Tutor' }}
                                                </div>
                                                <div class="tu-tutor-sub">
                                                    Tutor feedback summary
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tu-tutor-chips">
                                            <span class="tu-feedback-chip">
                                                <i data-lucide="messages-square" class="w-4 h-4"></i>
                                                <span>{{ $row['review_count'] }}</span>
                                                {{ \Illuminate\Support\Str::plural('review', $row['review_count']) }}
                                            </span>

                                            @if ($row['avg_overall'] !== null)
                                                <span class="tu-feedback-chip">
                                                    <i data-lucide="star" class="w-4 h-4"></i>
                                                    Overall
                                                    <span>{{ number_format($row['avg_overall'], 1) }}/5</span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if ($row['avg_overall'] !== null)
                                        <div class="tu-overall-line">
                                            Composite average:
                                            <strong>{{ number_format($row['avg_overall'], 2) }}/5</strong>
                                            <span>
                                                — mean of all criterion scores per review, then averaged across reviews.
                                            </span>
                                        </div>
                                    @endif

                                    <div class="tu-rating-grid">
                                        @foreach ($row['criteria'] as $field => $val)
                                            @if ($val !== null)
                                                <div class="tu-rating-pill">
                                                    <span class="tu-rating-label">
                                                        {{ \Illuminate\Support\Str::headline(str_replace('_rating', '', $field)) }}
                                                    </span>
                                                    <span class="tu-rating-value">
                                                        {{ number_format($val, 2) }}/5
                                                    </span>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
@endsection