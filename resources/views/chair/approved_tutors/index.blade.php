@extends('layouts.app')

@section('title', 'Chair Approved Tutors — Tutora')

@section('content')
<style>
  .chair-approved-tutors-index.tu-page-shell { background: #f3f4f6; }

  .chair-approved-tutors-index .tu-main-shell {
    --ink: var(--color-sidebar-navy, #0f172a);
    --ink-2: rgba(15, 23, 42, 0.78);
    --ink-3: rgba(15, 23, 42, 0.52);
    color: var(--ink);
    background: #f3f4f6;
    border-radius: 16px;
  }

  .chair-approved-tutors-index .tu-main-shell .tu-card.tu-blue-stat-border { border: none; }
  .chair-approved-tutors-index .tu-main-shell .tu-card.tu-blue-stat-border:hover { border-color: transparent; }
  .chair-approved-tutors-index .tu-main-shell .tu-card.tu-approved-list-card,
  .chair-approved-tutors-index .tu-main-shell .tu-card.tu-approved-list-card:hover { border: none; }

  .chair-approved-tutors-index .tu-approved-stat-banner.tu-stat-card { flex-wrap: wrap; width: 100%; margin-bottom: 12px; }

  .chair-approved-tutors-index .tu-course-search-wrap {
    margin-left: auto;
    flex: 1 1 220px;
    max-width: 320px;
    min-width: 0;
  }

  @media (max-width: 640px) {
    .chair-approved-tutors-index .tu-course-search-wrap {
      margin-left: 0;
      flex: 1 1 100%;
      max-width: none;
    }
  }

  .chair-approved-tutors-index .tu-course-search-field { position: relative; }
  .chair-approved-tutors-index .tu-course-search-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    width: 16px; height: 16px; color: rgba(15, 23, 42, 0.4); pointer-events: none;
  }

  .chair-approved-tutors-index .tu-course-search-input {
    width: 100%; min-height: 40px; padding: 0 14px 0 40px; border-radius: 999px;
    font-size: 13px; font-weight: 600; border: 1px solid #e2e8f0; background: #fff;
    color: var(--color-sidebar-navy, #0f172a); transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .chair-approved-tutors-index .tu-course-search-input::placeholder { color: rgba(15, 23, 42, 0.45); font-weight: 500; }
  .chair-approved-tutors-index .tu-course-search-input:focus {
    outline: none; border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
  }

  .chair-approved-tutors-index .tu-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
  }

  .chair-approved-tutors-index .tu-toolbar-select {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: var(--ink-2);
  }

  .chair-approved-tutors-index .tu-approved-grid-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .chair-approved-tutors-index .tu-approved-row.tu-card {
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
  }

  .chair-approved-tutors-index .tu-approved-row-select {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
  }

  .chair-approved-tutors-index .tu-approved-name-col {
    flex: 0 0 230px;
    width: 230px;
    min-width: 230px;
    max-width: 230px;
    flex-shrink: 0;
  }

  @media (max-width: 580px) {
    .chair-approved-tutors-index .tu-approved-row.tu-card { align-items: flex-start; flex-direction: column; }
    .chair-approved-tutors-index .tu-approved-name-col {
      flex-basis: 100%;
      width: 100%;
      min-width: 100%;
      max-width: 100%;
    }
  }

  .chair-approved-tutors-index .tu-approved-name {
    font-size: 16px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.35;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .chair-approved-tutors-index .tu-approved-meta {
    font-size: 12px;
    color: var(--ink-2);
    line-height: 1.45;
    margin-top: 2px;
    word-break: break-word;
    overflow-wrap: anywhere;
  }

  .chair-approved-tutors-index .tu-transcript-link {
    color: #2563eb;
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 2px;
  }

  .chair-approved-tutors-index .tu-transcript-link:hover { color: #1d4ed8; }

  .chair-approved-tutors-index .tu-approved-actions-scroll {
    flex: 1 1 auto;
    min-width: 0;
    overflow-x: auto;
    overflow-y: hidden;
    padding: 4px 2px 6px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
  }

  .chair-approved-tutors-index .tu-approved-actions-scroll-inner {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    min-width: 100%;
    width: max-content;
  }

  .chair-approved-tutors-index .tu-course-pill {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    justify-content: flex-start;
    gap: 8px;
    max-width: min(420px, 85vw);
    padding: 7px 12px;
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
    cursor: pointer;
  }

  .chair-approved-tutors-index .tu-course-pill.is-status {
    background: #ecfdf5;
    color: #065f46;
    border-color: #a7f3d0;
  }

  .chair-approved-tutors-index .tu-course-pill-checkbox {
    flex: 0 0 auto;
    margin: 0;
    width: 14px;
    height: 14px;
  }

  .chair-approved-tutors-index .tu-course-pill-label {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .chair-approved-tutors-index .tu-btn-remove {
    flex: 0 0 auto;
    border: 1px solid #fecdd3;
    background: #fff1f2;
    color: #be123c;
    border-radius: 9999px;
    padding: 8px 14px;
    font-size: 12px;
    font-weight: 700;
    transition: background-color .15s ease, border-color .15s ease;
  }

  .chair-approved-tutors-index .tu-btn-remove:hover {
    background: #ffe4e6;
    border-color: #fda4af;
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
</style>

<div class="tu-page-shell chair-approved-tutors-index">
    @include('chair.partials.sidebar')

    <main class="tu-main-shell">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open"
                        class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="tu-title">Approved Tutors</h1>
                    <p class="tu-subtitle">Manage active tutor approvals for your department courses.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('chair.dashboard') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        @if(session('success') || session('error') || $errors->any())
            <div class="tu-inline-alerts">
                @if(session('success'))
                    <div class="tu-in tu-alert-success rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="tu-in tu-alert-error rounded-xl px-4 py-2.5 text-sm font-medium">
                        {{ session('error') }}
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

        <div class="tu-card tu-stat-card tu-blue-stat-border tu-approved-stat-banner tu-in tu-d-2">
            <span class="tu-section-icon tu-bg-blue-50 tu-text-blue">
                <i data-lucide="users" class="w-4 h-4 tu-text-blue"></i>
            </span>
            <div class="tu-stat-copy">
                <p class="tu-text-blue font-medium">Total Approved Tutors</p>
                <p class="text-slate-900">{{ $approvedTutors->count() }}</p>
            </div>

            <div class="tu-course-search-wrap">
                <label class="sr-only" for="tu-approved-search">Search approved tutors</label>
                <div class="tu-course-search-field">
                    <i data-lucide="search" class="tu-course-search-icon"></i>
                    <input type="search"
                           id="tu-approved-search"
                           class="tu-course-search-input"
                           placeholder="Search by tutor or course..."
                           autocomplete="off">
                </div>
            </div>
        </div>

        <form action="{{ route('chair.approvedTutors.bulkRemove') }}" method="POST" id="bulkRemoveForm">
            @csrf
        </form>

        <div class="tu-card tu-approved-list-card tu-in tu-d-6 p-4">
            @if($approvedTutors->isNotEmpty())
                <div class="tu-toolbar">
                    <label class="tu-toolbar-select">
                        <input class="form-check-input" type="checkbox" id="selectAll">
                        Select all tutors
                    </label>

                    <button type="submit"
                            form="bulkRemoveForm"
                            class="tu-btn-soft tu-btn-soft-red inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs"
                            id="bulk-remove-btn">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Remove Selected
                    </button>
                </div>
            @endif

            <div class="overflow-auto tu-scroll rounded-lg border border-slate-200 p-4">
                <div class="tu-approved-grid-list" id="tu-approved-grid">
                    @forelse($approvedTutors->sortBy(fn ($tutor) => mb_strtolower(trim(($tutor->tutor_name ?? '') . ' ' . ($tutor->tutor_last_name ?? '')))) as $tutor)
                        @php
                            $courseSearchText = $tutor->courses
                                ->map(fn($course) => ($course->code ?? '') . ' ' . ($course->title ?? ''))
                                ->implode(' ');
                            $needle = mb_strtolower(trim(
                                ($tutor->tutor_name ?? '') . ' '
                                . ($tutor->tutor_last_name ?? '') . ' '
                                . ($tutor->ndu_no ?? '') . ' '
                                . $courseSearchText
                            ));
                            $fullName = trim(($tutor->tutor_name ?? '') . ' ' . ($tutor->tutor_last_name ?? ''));
                        @endphp
                        <div class="tu-card tu-approved-row tu-approved-grid-item tu-in tu-d-6"
                             data-approved-search="{{ e($needle) }}">
                            <label class="tu-approved-row-select" aria-label="Select all courses for {{ $fullName }}">
                                <input class="form-check-input tutor-master-checkbox"
                                       type="checkbox"
                                       data-tutor-id="{{ $tutor->tutor_user_id }}">
                            </label>

                            <div class="tu-approved-name-col">
                                <div class="tu-approved-name">{{ $fullName }}</div>
                                <div class="tu-approved-meta">
                                    <a class="tu-transcript-link" href="{{ route('chair.students.transcript', $tutor->tutor_user_id) }}">
                                        Transcript
                                    </a>
                                </div>
                                <div class="tu-approved-meta">
                                    Approved: {{ $tutor->approved_at ? \Carbon\Carbon::parse($tutor->approved_at)->format('d M Y') : '—' }}
                                </div>
                            </div>

                            <div class="tu-approved-actions-scroll" role="region"
                                 aria-label="Approved courses for {{ $fullName }}">
                                <div class="tu-approved-actions-scroll-inner">
                                    @foreach($tutor->courses->sortBy(fn ($course) => mb_strtolower(trim(($course->title ?? '') . ' ' . ($course->code ?? '')))) as $course)
                                        <label class="tu-course-pill">
                                            <input class="form-check-input tutor-checkbox tu-course-pill-checkbox"
                                                   type="checkbox"
                                                   name="selected_course_tutors[]"
                                                   value="{{ $course->course_tutor_id }}"
                                                   form="bulkRemoveForm"
                                                   data-tutor-id="{{ $tutor->tutor_user_id }}"
                                                   aria-label="Select {{ $fullName }} for {{ $course->code }} - {{ $course->title }}">
                                            <span class="tu-course-pill-label">{{ $course->code }} - {{ $course->title }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="w-full">
                            <div class="tu-card tu-empty-state border-0 shadow-none">
                                <span class="w-16 h-16 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                                    <i data-lucide="users" class="w-7 h-7 tu-text-blue"></i>
                                </span>
                                <p>No approved tutors found for your department.</p>
                                <p>Approved tutor assignments will appear here.</p>
                            </div>
                        </div>
                    @endforelse

                    @if($approvedTutors->isNotEmpty())
                        <div id="tu-approved-filter-empty" class="w-full hidden">
                            <div class="tu-empty-state py-8">
                                <p>No approved tutors match your search.</p>
                                <p>Try a different tutor, course, or NDU number.</p>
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
    var input = document.getElementById('tu-approved-search');
    var items = document.querySelectorAll('#tu-approved-grid .tu-approved-grid-item');
    var emptyEl = document.getElementById('tu-approved-filter-empty');
    var selectAll = document.getElementById('selectAll');
    var tutorCheckboxes = document.querySelectorAll('.tutor-checkbox');
    var tutorMasterCheckboxes = document.querySelectorAll('.tutor-master-checkbox');

    function getTutorCourseCheckboxes(tutorId) {
        return document.querySelectorAll('.tutor-checkbox[data-tutor-id="' + tutorId + '"]');
    }

    function syncTutorMasterState(tutorId) {
        var master = document.querySelector('.tutor-master-checkbox[data-tutor-id="' + tutorId + '"]');
        if (!master) return;

        var courseCheckboxes = getTutorCourseCheckboxes(tutorId);
        if (!courseCheckboxes.length) {
            master.checked = false;
            master.indeterminate = false;
            return;
        }

        var checkedCount = 0;
        courseCheckboxes.forEach(function (cb) {
            if (cb.checked) checkedCount++;
        });

        master.checked = checkedCount === courseCheckboxes.length;
        master.indeterminate = checkedCount > 0 && checkedCount < courseCheckboxes.length;
    }

    function syncAllTutorMasters() {
        tutorMasterCheckboxes.forEach(function (master) {
            syncTutorMasterState(master.getAttribute('data-tutor-id'));
        });
    }

    function applySearch() {
        if (!input) return;
        var q = (input.value || '').trim().toLowerCase();
        var visible = 0;

        items.forEach(function (el) {
            var hay = (el.getAttribute('data-approved-search') || '').toLowerCase();
            var show = !q || hay.indexOf(q) !== -1;
            el.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visible !== 0 || items.length === 0);
        }
    }

    if (input) {
        input.addEventListener('input', applySearch);
        input.addEventListener('search', applySearch);
        applySearch();
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.tutor-checkbox').forEach(function (cb) {
                cb.checked = selectAll.checked;
            });
            syncAllTutorMasters();
        });
    }

    tutorMasterCheckboxes.forEach(function (master) {
        master.addEventListener('change', function () {
            var tutorId = master.getAttribute('data-tutor-id');
            getTutorCourseCheckboxes(tutorId).forEach(function (cb) {
                cb.checked = master.checked;
            });
            master.indeterminate = false;
        });
    });

    tutorCheckboxes.forEach(function (cb) {
        cb.addEventListener('change', function () {
            var tutorId = cb.getAttribute('data-tutor-id');
            syncTutorMasterState(tutorId);
        });
    });

    syncAllTutorMasters();
})();

document.getElementById('bulk-remove-btn')?.addEventListener('click', async function (event) {
    event.preventDefault();
    var selected = document.querySelectorAll('.tutor-checkbox:checked').length;
    if (selected === 0) {
        window.showToast({
            message: 'Please select at least one tutor-course assignment to remove.',
            variant: 'warning',
        });
        return;
    }
    var confirmed = await window.showConfirmModal({
        title: 'Remove tutor assignments',
        message: 'Remove ' + selected + ' selected tutor-course assignment(s)?',
        confirmText: 'Remove selected',
        cancelText: 'Keep',
        variant: 'danger',
    });
    if (confirmed) {
        document.getElementById('bulkRemoveForm')?.requestSubmit();
    }
});
</script>
@endsection