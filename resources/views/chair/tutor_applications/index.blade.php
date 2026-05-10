@extends('layouts.app')

@section('title', 'Tutor Applications - Chair')

@section('content')
@php
$pendingCount = $applications->where('status', 'pending')->count();
    $approvedCount = $applications->where('status', 'approved')->count();
    $rejectedCount = $applications->where('status', 'rejected')->count();
@endphp

<style>
  .chair-applications-index .tu-main-shell {
    --ink: var(--color-sidebar-navy, #0f172a);
    --ink-2: rgba(15, 23, 42, 0.78);
    --ink-3: rgba(15, 23, 42, 0.52);
    color: var(--ink);
    background: #f3f4f6;
    border-radius: 16px;
  }

  .chair-applications-index .tu-stats-grid {
    grid-template-columns: minmax(0, 1fr);
  }

  .chair-applications-index .tu-stats-summary-card {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    overflow: hidden;
    padding: 0;
  }

  .chair-applications-index .tu-stat-segment {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    min-height: 72px;
  }

  @media (max-width: 1024px) {
    .chair-applications-index .tu-stats-summary-card {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .chair-applications-index .tu-stat-segment:nth-child(3) {
      border-left: none;
    }
  }

  @media (max-width: 640px) {
    .chair-applications-index .tu-stats-summary-card {
      grid-template-columns: minmax(0, 1fr);
    }

    .chair-applications-index .tu-stat-segment + .tu-stat-segment {
      border-left: none;
    }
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
    box-shadow: 0 1px 2px rgba(15, 23, 42, .04), inset 0 1px 0 rgba(255, 255, 255, .28);
    transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease, border-color .22s ease, color .22s ease;
    white-space: nowrap;
  }

  .tu-pill:hover { transform: translateY(-1px); }
  .chair-applications-index .tu-actions .tu-pill-success { background: #ecfdf5 !important; color: #047857 !important; border-color: #a7f3d0 !important; }
  .tu-pill-success:hover { background: #d1fae5; box-shadow: 0 10px 18px -14px rgba(4, 120, 87, .24), inset 0 1px 0 rgba(255, 255, 255, .2); }
  .chair-applications-index .tu-actions .tu-pill-danger { background: #fff1f2 !important; color: #be123c !important; border-color: #fecdd3 !important; }
  .tu-pill-danger:hover { background: #ffe4e6; box-shadow: 0 10px 18px -14px rgba(190, 18, 60, .24), inset 0 1px 0 rgba(255, 255, 255, .2); }
  .tu-pill-warning { background: #fffbeb; color: #a16207; border-color: #fde68a; }
  .tu-pill-neutral { background: #f1f5f9 !important; color: #334155 !important; border-color: #cbd5e1 !important; }
  .tu-status-text { display: inline-flex; align-items: center; font-size: 13px; font-weight: 800; white-space: nowrap; }
  .chair-applications-index .tu-status-text-warning { color: #a16207 !important; }
  .chair-applications-index .tu-status-text-success { color: #065f46 !important; }
  .chair-applications-index .tu-status-text-danger { color: #9f1239 !important; }

  .tu-user {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
  }

  .tu-user-avatar {
    width: 50px;
    height: 50px;
    border-radius: 999px;
    flex-shrink: 0;
    background: #ffffff;
    border: 1px solid #dbeafe;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .tu-user-name {
    font-weight: 700;
    color: var(--ink);
    line-height: 1.2;
    font-size: 14px;
  }

  .tu-user-sub {
    font-size: 11px;
    color: var(--ink-2);
    margin-top: 2px;
  }

  .tu-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
  }

  .tu-filter-tab {
    min-height: 36px;
    padding: 0 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: rgba(15, 23, 42, 0.55);
    transition: background-color .15s ease, border-color .15s ease, color .15s ease;
  }

  .tu-filter-tab:hover {
    background: #f3f4f6;
    border-color: #cbd5e1;
    color: var(--color-sidebar-navy, #0f172a);
  }

  .tu-filter-tab.is-active {
    background: #f3f4f6;
    border-color: #bfdbfe;
    color: #1d4ed8;
  }
  .tu-filter-tab.is-active[data-application-filter="pending"] { background: #fffbeb; border-color: #fcd34d; color: #a16207; }
  .tu-filter-tab.is-active[data-application-filter="approved"] { background: #ecfdf5; border-color: #6ee7b7; color: #047857; }
  .tu-filter-tab.is-active[data-application-filter="rejected"] { background: #fff1f2; border-color: #fda4af; color: #be123c; }

  .tu-applications-status-cell,
  .tu-applications-actions-cell {
    text-align: center;
    vertical-align: middle;
  }

  .chair-applications-index .tu-main-shell .tu-card.tu-blue-stat-border {
    border: none;
  }

  .chair-applications-index .tu-main-shell .tu-card.tu-blue-stat-border:hover {
    border-color: transparent;
  }

  .chair-applications-index .tu-main-shell .tu-card.tu-applications-list-card,
  .chair-applications-index .tu-main-shell .tu-card.tu-applications-list-card:hover {
    border: none;
  }
</style>

<div class="tu-page-shell chair-applications-index">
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
                    <h1 class="tu-title">Tutor Applications</h1>
                    <p class="tu-subtitle">{{ $course->code }} - {{ $course->title }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('chair.courses.index') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs"
                   style="background:#2563eb;color:#ffffff;border:1px solid #1d4ed8;">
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
                    <div class="tu-in tu-alert-error rounded-xl px-4 py-2.5 text-sm font-medium flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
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

        <div class="tu-stats-grid cols-4">
            <div class="tu-card tu-blue-stat-border tu-stats-summary-card tu-in tu-d-2">
                <div class="tu-stat-segment bg-white">
                <span class="tu-section-icon bg-transparent text-yellow-600">
                    <i data-lucide="inbox" class="w-4 h-4 text-yellow-600"></i>
                </span>
                <div class="tu-stat-copy">
                    <p class="text-yellow-700 font-medium">Total Applications</p>
                    <p class="text-yellow-700">{{ $applications->count() }}</p>
                </div>
                </div>

                <div class="tu-stat-segment bg-white">
                <span class="tu-section-icon bg-transparent text-yellow-600">
                    <i data-lucide="hourglass" class="w-4 h-4 text-yellow-600"></i>
                </span>
                <div class="tu-stat-copy">
                    <p class="text-yellow-700 font-medium">Pending</p>
                    <p class="text-yellow-700">{{ $pendingCount }}</p>
                </div>
                </div>

                <div class="tu-stat-segment bg-white">
                <span class="tu-section-icon bg-transparent text-emerald-600">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                </span>
                <div class="tu-stat-copy">
                    <p class="text-emerald-700 font-medium">Approved</p>
                    <p class="text-emerald-700">{{ $approvedCount }}</p>
                </div>
                </div>

                <div class="tu-stat-segment bg-white">
                <span class="tu-section-icon bg-transparent text-rose-600">
                    <i data-lucide="x-circle" class="w-4 h-4 text-rose-600"></i>
                </span>
                <div class="tu-stat-copy">
                    <p class="text-rose-700 font-medium">Rejected</p>
                    <p class="text-rose-700">{{ $rejectedCount }}</p>
                </div>
                </div>
            </div>
        </div>

        <div class="tu-card tu-applications-list-card tu-in tu-d-6 p-4">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="list-checks" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Applications</h2>
                        <p>{{ $applications->count() }} application(s)</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 justify-end" id="tu-application-filters" role="tablist" aria-label="Filter applications by status">
                    <button type="button" class="tu-filter-tab is-active" data-application-filter="all" role="tab" aria-selected="true">All</button>
                    <button type="button" class="tu-filter-tab" data-application-filter="pending" role="tab" aria-selected="false">Pending</button>
                    <button type="button" class="tu-filter-tab" data-application-filter="approved" role="tab" aria-selected="false">Approved</button>
                    <button type="button" class="tu-filter-tab" data-application-filter="rejected" role="tab" aria-selected="false">Rejected</button>
                </div>
            </div>

            <div class="overflow-auto tu-scroll rounded-lg border border-slate-200">
                <table class="tu-table" id="tu-applications-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>NDU #</th>
                            <th>Message</th>
                            <th class="tu-th-center">Status</th>
                            <th class="tu-th-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($applications as $app)
                            @php
                                $student = $app->student;
                                $studentName = trim(($student->name ?? '') . ' ' . ($student->last_name ?? ''));
                                $studentName = $studentName !== '' ? $studentName : ($student->display_name ?? 'Unknown');
                            @endphp
                            <tr class="tu-application-row" data-application-status="{{ $app->status }}">
                                <td>
                                    <div class="tu-user">
                                        <div class="tu-user-avatar">
                                            @if($student)
                                                @include('profile.partials.avatar-face', ['user' => $student])
                                            @else
                                                <i data-lucide="user" class="w-5 h-5 text-slate-400"></i>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="tu-user-name">{{ $studentName }}</p>
                                            <p class="tu-user-sub">Student</p>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if($student)
                                        <a href="{{ route('chair.students.transcript', $student) }}"
                                           class="text-sm font-semibold tu-text-blue">
                                            {{ $student->ndu_no ?? '-' }}
                                        </a>
                                    @else
                                        <span class="text-sm font-semibold text-slate-400">-</span>
                                    @endif
                                </td>

                                <td class="text-[var(--ink-2)] max-w-[280px]">
                                    <div class="line-clamp-2">{{ $app->message ?? '-' }}</div>
                                </td>

                                <td class="tu-applications-status-cell">
                                    @if($app->status === 'pending')
                                        <span class="tu-status-text tu-status-text-warning">Pending</span>
                                    @elseif($app->status === 'approved')
                                        <span class="tu-status-text tu-status-text-success">Approved</span>
                                    @else
                                        <span class="tu-status-text tu-status-text-danger">Rejected</span>
                                    @endif
                                </td>

                                <td class="tu-applications-actions-cell">
                                    @if($app->status === 'pending')
                                        <div class="tu-actions">
                                            <form method="POST" action="{{ route('chair.tutorApplications.approve', $app->id) }}" class="inline">
                                                @csrf
                                                <button class="tu-pill tu-pill-success active:scale-[0.98]">
                                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                    Approve
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('chair.tutorApplications.reject', $app->id) }}" class="inline">
                                                @csrf
                                                <button class="tu-pill tu-pill-danger active:scale-[0.98]">
                                                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-[var(--ink-3)] font-medium">No actions</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="tu-application-row-empty">
                                <td colspan="5">
                                    <div class="tu-empty-state">
                                        <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                                            <i data-lucide="inbox" class="w-6 h-6 tu-text-blue"></i>
                                        </span>
                                        <p>No tutor applications for this course yet.</p>
                                        <p>Once students apply, they will appear here.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        @if($applications->isNotEmpty())
                            <tr id="tu-applications-filter-empty" class="hidden">
                                <td colspan="5">
                                    <div class="tu-empty-state py-8">
                                        <p>No applications match this filter.</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var root = document.getElementById('tu-application-filters');
    if (!root) return;

    var buttons = root.querySelectorAll('[data-application-filter]');
    var rows = document.querySelectorAll('#tu-applications-table tbody tr.tu-application-row');
    var emptyRow = document.getElementById('tu-applications-filter-empty');

    function setActive(filter) {
        buttons.forEach(function (btn) {
            var on = btn.getAttribute('data-application-filter') === filter;
            btn.classList.toggle('is-active', on);
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
        });
    }

    function applyFilter(filter) {
        var visible = 0;
        rows.forEach(function (tr) {
            var st = tr.getAttribute('data-application-status') || '';
            var show = filter === 'all' || st === filter;
            tr.classList.toggle('hidden', !show);
            if (show) visible++;
        });
        if (emptyRow) {
            emptyRow.classList.toggle('hidden', visible !== 0);
        }
    }

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = btn.getAttribute('data-application-filter') || 'all';
            setActive(filter);
            applyFilter(filter);
        });
    });

    setActive('all');
    applyFilter('all');
})();
</script>
@endsection
