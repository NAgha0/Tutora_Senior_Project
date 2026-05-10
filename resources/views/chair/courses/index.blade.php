@extends('layouts.app')

@section('title', 'Department Courses — Tutora')

@section('content')
@php
$activeCount = $courses->filter(fn ($course) => $course->tutorRequest && (int) $course->tutorRequest->is_active === 1)->count();
@endphp

<style>
  .chair-courses-index.tu-page-shell { background: #f3f4f6; }
  .chair-courses-index .tu-main-shell { background: #f3f4f6; border-radius: 16px; }
  .chair-courses-index .tu-courses-stat-banner.tu-stat-card { flex-wrap: wrap; width: 100%; margin-bottom: 12px; }
  .chair-courses-index .tu-filter-wrap { margin-left: auto; flex: 1 1 420px; min-width: 0; display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 8px; }
  .chair-courses-index .tu-filter-chip { min-height: 36px; border-radius: 999px; border: 1px solid #cbd5e1; background: #f3f4f6; color: #475569; font-size: 12px; font-weight: 700; padding: 0 14px; transition: all .2s ease; }
  .chair-courses-index .tu-filter-chip.is-active { background: #f3f4f6; border-color: #bfdbfe; color: #1d4ed8; }
  .chair-courses-index .tu-filter-chip:hover { background: #f1f5f9; border-color: #94a3b8; color: #334155; }
  .chair-courses-index .tu-filter-chip.is-active[data-status-filter="active"] { background: #ecfdf5; border-color: #6ee7b7; color: #047857; }
  .chair-courses-index .tu-filter-chip.is-active[data-status-filter="inactive"] { background: #fff1f2; border-color: #fda4af; color: #be123c; }
  .chair-courses-index .tu-course-search-wrap { flex: 1 1 220px; max-width: 320px; min-width: 180px; }
  .chair-courses-index .tu-course-search-field { position: relative; }
  .chair-courses-index .tu-course-search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: rgba(15, 23, 42, 0.4); pointer-events: none; }
  .chair-courses-index .tu-course-search-input { width: 100%; min-height: 40px; padding: 0 14px 0 40px; border-radius: 999px; font-size: 13px; font-weight: 600; border: 1px solid #e2e8f0; background: #fff; color: var(--ink); transition: border-color .15s ease, box-shadow .15s ease; }
  .chair-courses-index .tu-course-search-input:focus { outline: none; border-color: var(--blue-300); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12); }
  .chair-courses-index .tu-course-card { padding: 14px 16px; min-height: 0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; }
  .chair-courses-index .tu-course-card-main { flex: 1 1 240px; min-width: 0; }
  .chair-courses-index .tu-course-title { font-size: 16px; font-weight: 700; color: var(--ink); line-height: 1.35; }
  .chair-courses-index .tu-course-meta { font-size: 12px; color: var(--ink-2); line-height: 1.5; }
  .chair-courses-index .tu-course-badges { margin-top: 7px; display: flex; flex-wrap: wrap; gap: 8px; }
  .chair-courses-index .tu-badge { display: inline-flex; align-items: center; gap: 5px; border-radius: 999px; font-size: 11px; font-weight: 700; line-height: 1; padding: 7px 11px; border: 1px solid #dbeafe; background: var(--blue-50); color: var(--blue-600); }
  .chair-courses-index .tu-badge-muted { background: #f3f4f6; border-color: #e2e8f0; color: #475569; }
  .chair-courses-index .tu-course-actions-scroll { flex: 1 1 auto; min-width: 0; max-width: 100%; display: flex; justify-content: flex-end; }
  .chair-courses-index .tu-course-quick-actions { flex: 0 1 auto; display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; flex-wrap: wrap; width: auto; max-width: 100%; }
  .chair-courses-index .tu-course-icon-wrap { position: relative; display: inline-flex; }
  .chair-courses-index .tu-course-icon-btn { width: 40px; height: 40px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #c4dbff; background: #f0f7ff; color: #3b82f6; text-decoration: none; transition: all 0.16s ease; }
  .chair-courses-index .tu-course-icon-btn:hover { background: #dbeafe; border-color: #93c5fd; color: #2563eb; transform: translateY(-1px); }
  .chair-courses-index .tu-course-icon-btn-stop { border-color: #c4dbff; background: #f0f7ff; color: #2563eb; }
  .chair-courses-index .tu-course-icon-btn-stop:hover { background: #dbeafe; border-color: #93c5fd; color: #1d4ed8; }
  .chair-courses-index .tu-course-icon-btn-materials { border-color: #c4dbff; background: #f0f7ff; color: #2563eb; }
  .chair-courses-index .tu-course-icon-btn-materials:hover { background: #dbeafe; border-color: #93c5fd; color: #1d4ed8; }
  .chair-courses-index .tu-course-icon-tip { position: absolute; left: 50%; bottom: calc(100% + 8px); transform: translateX(-50%) translateY(2px); padding: 5px 9px; border-radius: 8px; font-size: 11px; font-weight: 700; background: #0f172a; color: #f3f4f6; white-space: nowrap; pointer-events: none; opacity: 0; visibility: hidden; transition: opacity .16s ease, transform .16s ease, visibility .16s ease; z-index: 30; }
  .chair-courses-index .tu-course-icon-tip::after { content: ''; position: absolute; left: 50%; top: 100%; margin-left: -5px; border: 5px solid transparent; border-top-color: #0f172a; }
  .chair-courses-index .tu-course-icon-wrap:hover .tu-course-icon-tip, .chair-courses-index .tu-course-icon-wrap:focus-within .tu-course-icon-tip { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
  .chair-courses-index .tu-action-pill { min-height: 40px; border-radius: 999px; border: 1px solid #3b82f6; background: linear-gradient(135deg, #2563eb, #3b82f6); color: #fff; display: inline-flex; align-items: center; gap: 6px; padding: 0 14px; font-size: 12px; font-weight: 700; transition: transform .16s ease, box-shadow .16s ease; }
  .chair-courses-index .tu-action-pill:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 8px 18px -10px rgba(37, 99, 235, 0.5); }
  .chair-courses-index .tu-request-toggle { border: 1px solid #c4dbff; border-radius: 999px; min-height: 32px; padding: 0 10px; display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; transition: all .15s ease; }
  .chair-courses-index .tu-request-toggle.is-active { background: #ecfdf5; border-color: #86efac; color: #065f46; }
  .chair-courses-index .tu-request-toggle.is-inactive { background: #fff1f2; border-color: #fda4af; color: #9f1239; }
  .chair-courses-index .tu-request-toggle:hover { transform: translateY(-1px); }
  .chair-courses-index .tu-btn-soft-logout-blue { background: #2563eb; color: #ffffff; border: 1px solid #1d4ed8; }
  .chair-courses-index .tu-btn-soft-logout-blue:hover { background: #1d4ed8; color: #fff; box-shadow: 0 8px 18px -12px rgba(30, 58, 138, 0.45); }
  .tu-courses-list { display: flex; flex-direction: column; gap: 12px; }
  
  @media (max-width: 640px) {
    .chair-courses-index .tu-filter-wrap { margin-left: 0; flex: 1 1 100%; justify-content: flex-start; }
    .chair-courses-index .tu-course-search-wrap { flex: 1 1 100%; max-width: none; }
  }
</style>

<div class="tu-page-shell chair-courses-index">
  @include('chair.partials.sidebar')

  <main class="tu-main-shell">
    <div class="tu-topbar tu-in tu-d-1">
      <div class="tu-header-group">
        <button id="tu-drawer-open" class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0" aria-label="Open menu">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
        <div class="min-w-0">
          <h1 class="tu-title">Department Courses</h1>
          <p class="tu-subtitle">Manage tutor requests by course. Active requests show overview and tutor workflow actions.</p>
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
          <div class="tu-in tu-alert-success rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
            {{ session('success') }}
          </div>
        @endif
        @if (session('error'))
          <div class="tu-in tu-alert-error rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4"></i>
            {{ session('error') }}
          </div>
        @endif
      </div>
    @endif

    <div class="tu-card tu-stat-card tu-courses-stat-banner tu-in tu-d-2">
      <span class="tu-section-icon bg-transparent">
        <i data-lucide="book-open" class="w-4 h-4 text-slate-500"></i>
      </span>
      <div class="tu-stat-copy">
        <p class="text-slate-800 font-medium">Total Courses</p>
        <p class="text-slate-900">{{ $courses->count() }}</p>
      </div>
      <div class="tu-stat-copy">
        <p class="text-emerald-700 font-medium">Active Requests</p>
        <p class="text-slate-900">{{ $activeCount }}</p>
      </div>

      <div class="tu-filter-wrap">
        <button type="button" class="tu-filter-chip is-active" data-status-filter="all">All</button>
        <button type="button" class="tu-filter-chip" data-status-filter="active">Active</button>
        <button type="button" class="tu-filter-chip" data-status-filter="inactive">Inactive</button>
        <div class="tu-course-search-wrap">
          <label class="sr-only" for="chair-course-search">Search courses</label>
          <div class="tu-course-search-field">
            <i data-lucide="search" class="tu-course-search-icon w-4 h-4"></i>
            <input type="search" id="chair-course-search" class="tu-course-search-input" placeholder="Search by course code or name..." autocomplete="off">
          </div>
        </div>
      </div>
    </div>

    <div class="tu-card tu-courses-list-card tu-in tu-d-6 p-4">
      <div class="rounded-lg border border-slate-200 p-4">
        <div class="tu-courses-list" id="chair-courses-grid">
          @forelse ($courses->sortBy(fn ($course) => mb_strtolower(trim(($course->title ?? '') . ' ' . ($course->code ?? '')))) as $course)
            @php
              $active = $course->tutorRequest && (int) $course->tutorRequest->is_active === 1;
              $hasApprovedTutor = (int) ($course->approved_tutors_count ?? 0) > 0;
              $needle = mb_strtolower(trim(($course->code ?? '') . ' ' . ($course->title ?? '')));
            @endphp
            <div class="tu-card tu-course-card tu-course-grid-item tu-in tu-d-6 tutora-slide-up" data-course-search="{{ e($needle) }}" data-course-status="{{ $active ? 'active' : 'inactive' }}">
              <div class="tu-course-card-main">
                <div class="tu-course-title">{{ $course->title }}</div>
                <div class="tu-course-meta">{{ $course->code }} · {{ $course->department->name ?? 'Department' }}</div>
                <div class="tu-course-badges">
                  <form method="POST" action="{{ $active ? route('chair.courses.stopRequestTutors', $course) : route('chair.courses.requestTutors', $course) }}">
                    @csrf
                    @if ($active)
                      @method('DELETE')
                    @endif
                    <button type="submit" class="tu-request-toggle {{ $active ? 'is-active' : 'is-inactive' }}" title="{{ $active ? 'Click to stop requesting tutors' : 'Click to start requesting tutors' }}">
                      <i data-lucide="{{ $active ? 'megaphone' : 'pause-circle' }}" class="w-3 h-3"></i>
                      {{ $active ? 'Requesting' : 'Inactive' }}
                    </button>
                  </form>
                </div>
              </div>

              <div class="tu-course-actions-scroll">
                <div class="tu-course-quick-actions" role="toolbar" aria-label="Course actions">
                  @if ($active)
                    <div class="tu-course-icon-wrap">
                      <a href="{{ route('chair.courses.show', $course) }}" class="tu-course-icon-btn" aria-label="Open course overview" title="Open course overview">
                        <i data-lucide="layout-grid" class="w-[18px] h-[18px]"></i>
                      </a>
                      <span class="tu-course-icon-tip">Overview</span>
                    </div>
                  @endif
                  @if ($hasApprovedTutor)
                    <div class="tu-course-icon-wrap">
                      <a href="{{ route('chair.uploadedMaterials', $course->id) }}" class="tu-course-icon-btn tu-course-icon-btn-materials" aria-label="View uploaded materials" title="View uploaded materials">
                        <i data-lucide="folder-open" class="w-[18px] h-[18px]"></i>
                      </a>
                      <span class="tu-course-icon-tip">Material</span>
                    </div>
                  @endif
                </div>
              </div>
            </div>
          @empty
            <div class="w-full">
              <div class="tu-card tu-empty-state border-0 shadow-none">
                <span class="w-16 h-16 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                  <i data-lucide="book-x" class="w-7 h-7 tu-text-blue"></i>
                </span>
                <p>No courses found</p>
                <p>Department courses will appear here once they are assigned.</p>
              </div>
            </div>
          @endforelse

          @if ($courses->isNotEmpty())
            <div id="chair-course-filter-empty" class="w-full hidden">
              <div class="tu-empty-state py-8">
                <p>No courses match your filters.</p>
                <p>Try changing status or search text.</p>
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
  var drawer = document.getElementById('tu-drawer');
  var backdrop = document.getElementById('tu-drawer-backdrop');
  var openBtn = document.getElementById('tu-drawer-open');
  var closeBtn = document.getElementById('tu-drawer-close');
  if (!drawer || !backdrop || !openBtn || !closeBtn) return;

  function setDrawer(open) {
    drawer.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
  }

  openBtn.addEventListener('click', function () { setDrawer(true); });
  closeBtn.addEventListener('click', function () { setDrawer(false); });
  backdrop.addEventListener('click', function () { setDrawer(false); });
})();

(function () {
  var root = document.querySelector('.chair-courses-index');
  if (!root) return;

  var input = root.querySelector('#chair-course-search');
  var chips = root.querySelectorAll('[data-status-filter]');
  var items = root.querySelectorAll('#chair-courses-grid .tu-course-grid-item');
  var emptyEl = document.getElementById('chair-course-filter-empty');
  if (!input || !items.length) return;

  var selectedStatus = 'all';
  var itemList = Array.prototype.slice.call(items);

  function applyFilters() {
    var q = (input.value || '').trim().toLowerCase();
    var visible = 0;

    itemList.forEach(function (el) {
      var hay = (el.getAttribute('data-course-search') || '').toLowerCase();
      var status = el.getAttribute('data-course-status') || 'inactive';
      var matchesSearch = !q || hay.indexOf(q) !== -1;
      var matchesStatus = selectedStatus === 'all' || status === selectedStatus;
      var show = matchesSearch && matchesStatus;
      el.classList.toggle('hidden', !show);
      el.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    if (emptyEl) {
      emptyEl.classList.toggle('hidden', visible !== 0 || itemList.length === 0);
      emptyEl.style.display = (visible !== 0 || itemList.length === 0) ? 'none' : '';
    }
  }

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      selectedStatus = chip.getAttribute('data-status-filter') || 'all';
      chips.forEach(function (btn) { btn.classList.toggle('is-active', btn === chip); });
      applyFilters();
    });
  });

  input.addEventListener('input', applyFilters);
  input.addEventListener('search', applyFilters);
  applyFilters();
})();
</script>
@endsection