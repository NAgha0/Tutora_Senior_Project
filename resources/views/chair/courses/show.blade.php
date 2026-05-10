@extends('layouts.app')

@section('title', $course->code . ' — Course overview · Tutora')

@section('content')
<style>
  .chair-course-show.tu-page-shell { background: #f3f4f6; }
  .chair-course-show .tu-main-shell { background: #f3f4f6; border-radius: 16px; }
  .chair-course-show .tu-btn-soft-logout-blue { background: #2563eb; color: #ffffff; border: 1px solid #1d4ed8; }
  .chair-course-show .tu-btn-soft-logout-blue:hover { background: #1d4ed8; color: #fff; box-shadow: 0 8px 18px -12px rgba(30, 58, 138, 0.45); }
  .chair-course-show .tu-overview-stat.tu-stat-card {
    width: 100%;
    margin-bottom: 16px;
    border: 3px solid #93c5fd;
    border-radius: 18px;
    background: #fff;
    box-shadow: none;
    padding: 10px 14px;
  }
  .chair-course-show .tu-course-code { color: var(--blue-600); }
  .chair-course-show .tu-course-meta { font-size: 12px; color: var(--ink-2); line-height: 1.45; }
  .chair-course-show .tu-list-card { border: 2px solid #e2e8f0; }
  .chair-course-show .tu-list-card:hover { border-color: #e2e8f0; }
  .chair-course-show .tu-table-wrap { border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; }
  .chair-course-show .tu-table td.tu-name { font-weight: 700; color: var(--ink); }
  .chair-course-show .tu-overview-grid { display: flex; gap: 18px; align-items: center; justify-content: space-between; flex-wrap: wrap; }
  .chair-course-show .tu-overview-left { min-width: 260px; flex: 1 1 420px; display: flex; align-items: center; gap: 8px; }
  .chair-course-show .tu-overview-right { min-width: 320px; flex: 0 1 520px; margin-left: auto; }
  .chair-course-show .tu-overview-counts {
    margin-top: 0;
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    align-items: center;
  }
  .chair-course-show .tu-overview-metric {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 130px;
    padding-right: 10px;
  }
  .chair-course-show .tu-overview-metric + .tu-overview-metric { padding-left: 20px; }
  .chair-course-show .tu-overview-metric-label {
    font-size: 11px;
    line-height: 1.1;
    font-weight: 700;
    letter-spacing: 0.05em;
    color: #64748b;
    text-transform: uppercase;
  }
  .chair-course-show .tu-overview-metric-value {
    font-size: 30px;
    line-height: 1;
    font-weight: 800;
    color: #0f172a;
  }
  .chair-course-show .tu-overview-controls {
    display: flex;
    gap: 10px;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
  }
  .chair-course-show .tu-overview-search-label { display: none; }
  .chair-course-show .tu-overview-search-wrap {
    position: relative;
    width: 100%;
    max-width: 320px;
    min-width: 240px;
  }
  .chair-course-show .tu-overview-search-wrap i,
  .chair-course-show .tu-overview-search-wrap svg {
    position: absolute;
    left: 12px;
    top: 50%;
    width: 14px;
    height: 14px;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
    z-index: 1;
  }
  .chair-course-show .tu-overview-search-input {
    width: 100%;
    border: 1px solid #cbd5e1;
    border-radius: 999px;
    padding: 9px 14px 9px 34px;
    font-size: 12px;
    color: var(--ink);
    background: #f3f4f6;
    outline: none;
  }
  .chair-course-show .tu-overview-search-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.16); }
  @media (max-width: 860px) {
    .chair-course-show .tu-overview-right { width: 100%; flex: 1 1 100%; }
    .chair-course-show .tu-overview-controls { justify-content: flex-start; }
  }
</style>

<div class="tu-page-shell chair-course-show">
  @include('chair.partials.sidebar')

  <main class="tu-main-shell">
    <div class="tu-topbar tu-in tu-d-1">
      <div class="tu-header-group">
        <button id="tu-drawer-open" class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0" aria-label="Open menu">
          <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
        <div class="min-w-0">
          <h1 class="tu-title">Course Overview</h1>
          <p class="tu-subtitle">{{ $course->code }} — {{ $course->title }}</p>
        </div>
      </div>

      <div class="flex items-center gap-2 shrink-0">
        <a href="{{ route('chair.courses.index') }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
          <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Courses
        </a>
        <a href="{{ route('logout') }}" class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
          <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
        </a>
      </div>
    </div>

    @php
      $approvedTutorCount = $approvedCourseTutors->count();
      $activeStudentCount = $activeWorkspacePairs->pluck('student_user_id')->filter()->unique()->count();
    @endphp
    <div class="tu-card tu-stat-card tu-overview-stat tu-in tu-d-2">
      <span class="tu-section-icon tu-bg-blue-50">
        <i data-lucide="book-open" class="w-4 h-4 tu-text-blue"></i>
      </span>
      <div class="tu-stat-copy min-w-0 w-full">
        <div class="tu-overview-grid">
          <div class="tu-overview-left">
            <div class="tu-overview-counts">
              <div class="tu-overview-metric">
                <span class="tu-overview-metric-label">Total Tutors</span>
                <span class="tu-overview-metric-value">{{ $approvedTutorCount }}</span>
              </div>
              <div class="tu-overview-metric">
                <span class="tu-overview-metric-label">Total Students</span>
                <span class="tu-overview-metric-value">{{ $activeStudentCount }}</span>
              </div>
            </div>
          </div>
          <div class="tu-overview-right">
            <div class="tu-overview-controls">
              <label for="course-overview-search" class="tu-overview-search-label">Search for tutor or student</label>
              <div class="tu-overview-search-wrap">
                <i data-lucide="search" class="w-3.5 h-3.5"></i>
                <input
                  id="course-overview-search"
                  type="search"
                  class="tu-overview-search-input"
                  placeholder="Search by tutor or student name..."
                  autocomplete="off"
                >
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="tu-card tu-list-card tu-in tu-d-3 p-4 mb-3">
      <div class="tu-card-header">
        <div class="tu-card-header-left">
          <span class="tu-section-icon tu-bg-blue-50">
            <i data-lucide="users" class="w-4 h-4 tu-text-blue"></i>
          </span>
          <div class="tu-card-copy">
            <h2>Approved Tutors</h2>
            <p>Tutors approved for this course (chair approval record).</p>
          </div>
        </div>
      </div>
      <div class="tu-table-wrap">
        <div class="overflow-auto tu-scroll">
          <table class="tu-table">
            <thead>
              <tr>
                <th>Tutor</th>
                <th style="width:510px;">NDU #</th>
                <th style="width:450px;">Approved</th>
              </tr>
            </thead>
            <tbody>
              @forelse($approvedCourseTutors->sortBy(fn ($ct) => mb_strtolower(trim(($ct->tutor->name ?? '') . ' ' . ($ct->tutor->last_name ?? '')))) as $ct)
                <tr>
                  <td class="tu-name">{{ $ct->tutor->name }} {{ $ct->tutor->last_name ?? '' }}</td>
                  <td>{{ $ct->tutor->ndu_no ?? '—' }}</td>
                  <td>{{ $ct->approved_at ? $ct->approved_at->format('M j, Y g:i a') : '—' }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="3">
                    <div class="tu-empty-state py-10">
                      <span class="w-16 h-16 rounded-2xl tu-bg-blue-50 inline-flex items-center justify-center mb-3">
                        <i data-lucide="user-x" class="w-7 h-7 tu-text-blue"></i>
                      </span>
                      <p>No approved tutors for this course yet.</p>
                      <p>Once approvals happen, tutors will appear here.</p>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="tu-card tu-list-card tu-in tu-d-4 p-4">
      <div class="tu-card-header">
        <div class="tu-card-header-left">
          <span class="tu-section-icon tu-bg-blue-50">
            <i data-lucide="folder-open" class="w-4 h-4 tu-text-blue"></i>
          </span>
          <div class="tu-card-copy">
            <h2>Active Workspace Pairs</h2>
            <p>Students and tutors who currently have shared workspace access for this course.</p>
          </div>
        </div>
      </div>
      <div class="tu-table-wrap">
        <div class="overflow-auto tu-scroll">
          <table class="tu-table">
            <thead>
              <tr>
                <th>Student</th>
                <th>Tutor</th>
                <th>Course</th>
                <th style="width:220px;">In Workspace Since</th>
              </tr>
            </thead>
            <tbody>
              @forelse($activeWorkspacePairs->sortBy(fn ($pair) => mb_strtolower(trim(($pair->student->name ?? '') . ' ' . ($pair->student->last_name ?? '') . ' ' . ($pair->tutor->name ?? '') . ' ' . ($pair->tutor->last_name ?? '')))) as $pair)
                @php
                  $since = $pair->accepted_at ?? $pair->created_at;
                @endphp
                <tr>
                  <td class="tu-name">{{ $pair->student->name }} {{ $pair->student->last_name ?? '' }}</td>
                  <td>{{ $pair->tutor->name }} {{ $pair->tutor->last_name ?? '' }}</td>
                  <td>{{ $pair->course->code }}</td>
                  <td>{{ $since->format('M j, Y g:i a') }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="4">
                    <div class="tu-empty-state py-10">
                      <span class="w-16 h-16 rounded-2xl tu-bg-blue-50 inline-flex items-center justify-center mb-3">
                        <i data-lucide="users" class="w-7 h-7 tu-text-blue"></i>
                      </span>
                      <p>No active workspace pairs for this course yet.</p>
                      <p>Pairs will appear here when workspace access is active.</p>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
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
  var searchInput = document.getElementById('course-overview-search');
  if (!searchInput) return;

  var tableBodies = Array.prototype.slice.call(document.querySelectorAll('.tu-table tbody'));
  if (!tableBodies.length) return;

  function filterRows() {
    var query = (searchInput.value || '').toLowerCase().trim();
    tableBodies.forEach(function (tbody) {
      var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
      rows.forEach(function (row) {
        if (row.querySelector('.tu-empty-state')) return;
        var text = (row.textContent || '').toLowerCase();
        row.style.display = !query || text.indexOf(query) !== -1 ? '' : 'none';
      });
    });
  }

  searchInput.addEventListener('input', filterRows);
})();
</script>
@endsection
