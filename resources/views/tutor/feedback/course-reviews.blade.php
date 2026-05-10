@extends('layouts.app')

@section('title', 'Feedback — Tutora')

@section('content')
@php
$course->loadMissing('department');
    $dept = $course->department;
    $deptLabel = $dept
        ? trim(($dept->code ?? '') . ' ' . ($dept->name ?? ''))
        : '';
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

  .tutor-feedback-courses-index .tu-feedback-review-row.tu-card {
    padding: 14px 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    min-width: 0;
  }

  .tutor-feedback-courses-index .tu-feedback-review-top {
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
  }

  .tutor-feedback-courses-index .tu-feedback-review-identity {
    min-width: 0;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    flex: 1 1 200px;
  }

  .tutor-feedback-courses-index .tu-feedback-review-avatar {
    width: 40px;
    height: 40px;
    border-radius: 999px;
    background: var(--blue-50);
    color: var(--blue);
    border: 1px solid #bfdbfe;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 12px;
    font-weight: 800;
  }

  .tutor-feedback-courses-index .tu-feedback-review-name {
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.35;
  }

  .tutor-feedback-courses-index .tu-feedback-review-date {
    font-size: 12px;
    color: var(--ink-2);
    margin-top: 2px;
    display: flex;
    align-items: center;
    gap: 5px;
  }

  .tutor-feedback-courses-index .tu-feedback-review-avg {
    flex: 0 0 auto;
    display: flex;
    flex-direction: column;
    gap: 2px;
    align-items: flex-end;
    text-align: right;
  }

  .tutor-feedback-courses-index .tu-feedback-review-avg-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--ink-3);
  }

  .tutor-feedback-courses-index .tu-feedback-review-avg-value {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 34px;
    padding: 0 12px;
    border-radius: 999px;
    background: var(--blue-50);
    color: var(--blue);
    border: 1px solid #bfdbfe;
    font-size: 13px;
    font-weight: 700;
  }

  @media (max-width: 640px) {
    .tutor-feedback-courses-index .tu-feedback-review-avg {
      align-items: flex-start;
      text-align: left;
      width: 100%;
    }
  }

  .tutor-feedback-courses-index .tu-feedback-rating-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px 10px;
  }

  @media (min-width: 900px) {
    .tutor-feedback-courses-index .tu-feedback-rating-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  .tutor-feedback-courses-index .tu-feedback-rating-pill {
    min-height: 36px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 0 10px;
    font-size: 11px;
  }

  .tutor-feedback-courses-index .tu-feedback-rating-pill-label {
    color: var(--ink-2);
    font-weight: 600;
  }

  .tutor-feedback-courses-index .tu-feedback-rating-pill-value {
    color: var(--blue);
    font-weight: 800;
    background: var(--blue-50);
    border: 1px solid #bfdbfe;
    border-radius: 999px;
    min-height: 24px;
    padding: 0 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
  }

  .tutor-feedback-courses-index .tu-feedback-comment-box {
    margin-top: 4px;
    padding-top: 12px;
    border-top: 1px solid #e2e8f0;
  }

  .tutor-feedback-courses-index .tu-feedback-comment-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--ink-3);
    margin-bottom: 6px;
  }

  .tutor-feedback-courses-index .tu-feedback-comment-text {
    font-size: 13px;
    color: var(--ink);
    line-height: 1.55;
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
                    <p class="tu-subtitle">{{ $course->code }} · {{ $course->title }}@if($deptLabel) · {{ $deptLabel }} @endif</p>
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
                <label class="sr-only" for="tu-feedback-review-search">Search reviews</label>
                <div class="tu-course-search-field">
                    <i data-lucide="search" class="tu-course-search-icon"></i>
                    <input type="search"
                           id="tu-feedback-review-search"
                           class="tu-course-search-input"
                           placeholder="Search by comment, date, or rating…"
                           autocomplete="off">
                </div>
            </div>
        </div>

        <div class="tu-card tu-feedback-list-card tu-in tu-d-6 p-4">
            <div class="overflow-auto tu-scroll rounded-lg border border-slate-200 p-4">
                <div class="tu-feedback-courses-list" id="tu-feedback-reviews-grid">
                    @forelse ($evaluations as $evaluation)
                        @php
                            $ratingFields = ['knowledge_rating', 'clarity_rating', 'helpfulness_rating', 'communication_rating', 'punctuality_rating', 'method_rating', 'professionalism_rating', 'preparedness_rating', 'satisfaction_rating'];
                            $needleParts = [
                                'anonymous',
                                $evaluation->created_at->format('M d, Y'),
                                (string) ($evaluation->comment ?? ''),
                            ];
                            foreach ($ratingFields as $f) {
                                if (isset($evaluation->$f)) {
                                    $needleParts[] = (string) $evaluation->$f;
                                    $needleParts[] = \Illuminate\Support\Str::headline(str_replace('_rating', '', $f));
                                }
                            }
                            $needle = mb_strtolower(implode(' ', $needleParts));
                        @endphp
                        <div class="tu-card tu-feedback-review-row tu-feedback-grid-item tu-in tu-d-6"
                             data-review-search="{{ e($needle) }}">
                            <div class="tu-feedback-review-top">
                                <div class="tu-feedback-review-identity">
                                    <div class="tu-feedback-review-avatar">A</div>
                                    <div class="min-w-0">
                                        <div class="tu-feedback-review-name">Anonymous</div>
                                        <div class="tu-feedback-review-date">
                                            <i data-lucide="calendar-days" class="w-3.5 h-3.5 shrink-0"></i>
                                            {{ $evaluation->created_at->format('M d, Y') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="tu-feedback-review-avg">
                                    <span class="tu-feedback-review-avg-label">Student avg</span>
                                    <span class="tu-feedback-review-avg-value">
                                        <i data-lucide="star" class="w-3.5 h-3.5"></i>
                                        @if(isset($studentAverages[$evaluation->student_user_id]))
                                            {{ number_format((float) $studentAverages[$evaluation->student_user_id], 1) }}/5
                                        @else
                                            —/5
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="tu-feedback-rating-grid">
                                @foreach ($ratingFields as $field)
                                    @if (isset($evaluation->$field))
                                        <div class="tu-feedback-rating-pill">
                                            <span class="tu-feedback-rating-pill-label">{{ \Illuminate\Support\Str::headline(str_replace('_rating', '', $field)) }}</span>
                                            <span class="tu-feedback-rating-pill-value">{{ $evaluation->$field }}/5</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            @if ($evaluation->comment)
                                <div class="tu-feedback-comment-box">
                                    <div class="tu-feedback-comment-label">Comment</div>
                                    <div class="tu-feedback-comment-text">{{ $evaluation->comment }}</div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="w-full">
                            <div class="tu-card tu-empty-state border-0 shadow-none">
                                <span class="w-16 h-16 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                                    <i data-lucide="book-x" class="w-7 h-7 tu-text-blue"></i>
                                </span>
                                <p>No evaluations yet.</p>
                                <p>When students submit feedback for this course, their evaluations will appear here.</p>
                            </div>
                        </div>
                    @endforelse

                    @if($evaluations->isNotEmpty())
                        <div id="tu-feedback-review-filter-empty" class="w-full hidden">
                            <div class="tu-empty-state py-8">
                                <p>No reviews match your search.</p>
                                <p>Try a different keyword, date, or rating.</p>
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
    var searchInput = document.getElementById('tu-feedback-review-search');
    if (!searchInput) return;

    var items = document.querySelectorAll('#tu-feedback-reviews-grid .tu-feedback-grid-item');
    var emptyEl = document.getElementById('tu-feedback-review-filter-empty');

    function apply() {
        var q = (searchInput.value || '').trim().toLowerCase();
        var visible = 0;

        items.forEach(function (el) {
            var hay = (el.getAttribute('data-review-search') || '').toLowerCase();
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
