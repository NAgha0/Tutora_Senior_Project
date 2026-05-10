@extends('layouts.app')

@section('title', 'Tutor Requests — Tutora')

@section('content')
@php
$pendingCount = $requests->where('status', 'pending')->count();
    $acceptedCount = $requests->where('status', 'accepted')->count();
    $cancelledCount = $requests->where('status', 'cancelled')->count();
    $rejectedCount = $requests->where('status', 'rejected')->count();
@endphp

<style>
    html, body {
        background: #f3f4f6 !important;
    }

    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background: #f3f4f6;
        z-index: -9999;
    }

    .tutor-requests-index.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
    }

  .tutor-requests-index .tu-main-shell {
    --ink: var(--color-sidebar-navy, #0f172a);
    --ink-2: rgba(15, 23, 42, 0.78);
    --ink-3: rgba(15, 23, 42, 0.52);
    color: var(--ink);
    background: #f3f4f6;
    border-radius: 16px;
  }

  /* Match courses/students/feedback stat banner row height (40px content band + 14px padding each side). */
  .tutor-requests-index .tu-stats-grid {
    grid-template-columns: minmax(0, 1fr);
  }

  .tutor-requests-index .tu-stats-summary-card {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    overflow: hidden;
    padding: 0;
  }

  .tutor-requests-index .tu-stat-segment {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    min-height: 72px;
  }

  @media (max-width: 1024px) {
    .tutor-requests-index .tu-stats-summary-card {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 640px) {
    .tutor-requests-index .tu-stats-summary-card {
      grid-template-columns: minmax(0, 1fr);
    }
  }

  .tu-pill {
    min-height:42px;
    padding:0 18px;
    border-radius:999px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    font-size:13px;
    font-weight:700;
    line-height:1;
    border:1px solid transparent;
    box-shadow:0 1px 2px rgba(15,23,42,.04), inset 0 1px 0 rgba(255,255,255,.28);
    transition:transform .18s ease, box-shadow .22s ease, background-color .22s ease, border-color .22s ease, color .22s ease;
    white-space:nowrap;
  }
  .tu-pill:hover { transform:translateY(-1px); }

  .tutor-requests-index .tu-actions .tu-pill-success { background:#ecfdf5 !important; color:#047857 !important; border-color:#a7f3d0 !important; }
  .tu-pill-success:hover { background:#d1fae5; box-shadow:0 10px 18px -14px rgba(4,120,87,.22), inset 0 1px 0 rgba(255,255,255,.2); }

  .tu-pill-warning { background:#fffbeb !important; color:#a16207 !important; border-color:#fde68a !important; }
  .tu-pill-warning:hover { background:#fef3c7; box-shadow:0 10px 18px -14px rgba(161,98,7,.22), inset 0 1px 0 rgba(255,255,255,.32); }

  .tu-pill-neutral { background:#f3f4f6 !important; color:#475569 !important; border-color:#cbd5e1 !important; }
  .tu-pill-neutral:hover { background:#e8edf2; box-shadow:0 10px 18px -14px rgba(97,113,132,.18), inset 0 1px 0 rgba(255,255,255,.32); }

  .tutor-requests-index .tu-actions .tu-pill-danger { background:#fff1f2 !important; color:#be123c !important; border-color:#fecdd3 !important; }
  .tu-pill-danger:hover { background:#ffe4e6; box-shadow:0 10px 18px -14px rgba(190,18,60,.22), inset 0 1px 0 rgba(255,255,255,.2); }
  .tu-pill-status-success { color:#047857; }
  .tu-pill-status-danger { color:#be123c; }

  .tu-pill-request { background:#e8f0fe; color:#1d4ed8; border-color:#bfdbfe; }
  .tu-pill-request:hover { background:#dbeafe; box-shadow:0 10px 18px -14px rgba(30,64,175,.15), inset 0 1px 0 rgba(255,255,255,.32); }

  .tu-requests-student-cell {
    text-align: center;
    vertical-align: middle;
  }

  .tu-requests-student-cell .tu-user {
    justify-content: center;
  }

  .tu-user {
    display:flex;
    align-items:center;
    gap:10px;
    min-width:0;
  }

  .tu-user-avatar {
    width:50px;
    height:50px;
    border-radius:999px;
    flex-shrink:0;
    background:#ffffff;
    border:1px solid #dbeafe;
    overflow:hidden;
    display:flex;
    align-items:center;
    justify-content:center;
  }

  .tu-user-name {
    font-weight:700;
    color:var(--ink);
    line-height:1.2;
    font-size:14px;
  }

  .tu-actions {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:8px;
    flex-wrap:wrap;
  }

  .tu-request-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: flex-end;
    flex-shrink: 0;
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

  .tu-filter-tab:hover {
    background:#f3f4f6;
    border-color:#cbd5e1;
    color:#475569;
  }

  .tu-filter-tab.is-active {
    background: #f3f4f6;
    border-color: #bfdbfe;
    color: #1d4ed8;
  }
  .tu-filter-tab.is-active[data-request-filter="pending"] { background:#fffbeb; border-color:#fde68a; color:#a16207; }
  .tu-filter-tab.is-active[data-request-filter="accepted"] { background:#ecfdf5; border-color:#a7f3d0; color:#047857; }
  .tu-filter-tab.is-active[data-request-filter="cancelled"] { background:#fff1f2; border-color:#fecdd3; color:#be123c; }

  .tu-course-code {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #1d4ed8;
  }

  .tu-requests-status-cell,
  .tu-requests-actions-cell {
    text-align: center;
    vertical-align: middle;
  }

  .tu-requests-actions-cell .tu-actions {
    justify-content: center;
  }

  .tutor-requests-index .tu-table thead th.tu-th-center {
    text-align: center;
  }

  .tu-text-blue-dark {
    color: #1d4ed8;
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

  .tu-status-text-blue {
    font-size: 13px;
    font-weight: 700;
    color: #047857;
    line-height: 1.2;
  }

  .tu-pill.tu-pill-cancel-session {
    background: #fff1f2 !important;
    color: #9f1239 !important;
    border: 1px solid #fda4af !important;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
  }

  .tu-pill.tu-pill-cancel-session:hover {
    background: #fff1f2;
    border-color: #fda4af;
    box-shadow: 0 8px 18px -14px rgba(190, 24, 93, 0.2);
  }

  .tu-status-text {
    display: inline-flex;
    align-items: center;
    font-size: 13px;
    font-weight: 800;
    white-space: nowrap;
  }

  .tutor-requests-index .tu-status-text-warning { color:#a16207 !important; }
  .tutor-requests-index .tu-status-text-success { color:#047857 !important; }
  .tutor-requests-index .tu-status-text-danger { color:#be123c !important; }

  /* Keep the summary card borderless to match the page cards. */
  .tutor-requests-index .tu-main-shell .tu-card.tu-blue-stat-border {
    border: none;
  }
  .tutor-requests-index .tu-main-shell .tu-card.tu-blue-stat-border:hover {
    border-color: transparent;
  }

  .tutor-requests-index .tu-main-shell .tu-card.tu-requests-incoming-card,
  .tutor-requests-index .tu-main-shell .tu-card.tu-requests-incoming-card:hover {
    border: none;
  }
</style>

<div class="tu-page-shell tutor-requests-index">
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
                    <h1 class="tu-title">Tutoring Requests</h1>
                    <p class="tu-subtitle">View and handle tutoring session requests assigned to you.</p>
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

        <div class="tu-stats-grid cols-4">
            <div class="tu-card tu-blue-stat-border tu-stats-summary-card tu-in tu-d-2">
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="inbox" class="w-4 h-4 text-slate-500"></i></span>
                    <div class="tu-stat-copy"><p class="text-slate-800 font-medium">Total Requests</p><p class="text-slate-900">{{ $requests->count() }}</p></div>
                </div>
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="hourglass" class="w-4 h-4 text-yellow-600"></i></span>
                    <div class="tu-stat-copy"><p class="text-yellow-700 font-medium">Pending</p><p class="text-slate-900">{{ $pendingCount }}</p></div>
                </div>
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i></span>
                    <div class="tu-stat-copy"><p class="text-emerald-700 font-medium">Accepted</p><p class="text-slate-900">{{ $acceptedCount }}</p></div>
                </div>
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="x-circle" class="w-4 h-4 text-rose-600"></i></span>
                    <div class="tu-stat-copy"><p class="text-rose-700 font-medium">Rejected</p><p class="text-slate-900">{{ $cancelledCount + $rejectedCount }}</p></div>
                </div>
            </div>
        </div>

        <div class="tu-card tu-requests-incoming-card tu-in tu-d-6 p-4">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="list-checks" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>Incoming Requests</h2>
                        <p>{{ $requests->count() }} tutoring request(s)</p>
                    </div>
                </div>

                <div class="tu-request-filters" id="tu-request-filters" role="tablist" aria-label="Filter requests by status">
                    <button type="button" class="tu-filter-tab is-active" data-request-filter="all" role="tab" aria-selected="true">All</button>
                    <button type="button" class="tu-filter-tab" data-request-filter="pending" role="tab" aria-selected="false">Pending</button>
                    <button type="button" class="tu-filter-tab" data-request-filter="accepted" role="tab" aria-selected="false">Accepted</button>
                    <button type="button" class="tu-filter-tab" data-request-filter="cancelled" role="tab" aria-selected="false">Rejected</button>
                </div>
            </div>

            <div class="overflow-auto tu-scroll rounded-lg border border-slate-200">
                <table class="tu-table" id="tu-requests-table">
                    <thead>
                        <tr>
                            <th class="tu-th-center">Student</th>
                            <th>Course</th>
                            <th>Preferred Time</th>
                            <th>Session</th>
                            <th>Message</th>
                            <th class="tu-th-left">Status</th>
                            <th class="tu-th-left">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($requests as $req)
                            <tr class="tu-request-row" data-request-status="{{ $req->status }}">
                                <td class="tu-requests-student-cell">
                                    @if($req->student)
                                        <div class="tu-user">
                                            <div class="tu-user-avatar">
                                                @include('profile.partials.avatar-face', ['user' => $req->student])
                                            </div>
                                            <div class="min-w-0">
                                                <p class="tu-user-name">{{ $req->student->display_name }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <span class="font-semibold text-[var(--ink-2)]">Unknown</span>
                                    @endif
                                </td>

                                <td>
                                    <p class="tu-course-code">
                                        {{ $req->course->code ?? '' }}
                                    </p>
                                    <p class="text-sm font-semibold text-[var(--ink)] mt-0.5">
                                        {{ $req->course->title ?? '' }}
                                    </p>
                                </td>

                                <td class="text-[var(--ink-2)] font-medium whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($req->preferred_time)->format('M d, H:i') }}
                                </td>

                                <td class="text-[var(--ink-2)] font-medium">
                                    @if (($req->session_mode ?? 'online') === 'in_person')
                                        In person
                                    @else
                                        Online
                                    @endif
                                </td>

                                <td class="text-[var(--ink-2)] max-w-[220px]">
                                    <div class="line-clamp-2">
                                        {{ $req->message ?? '-' }}
                                    </div>
                                </td>

                                <td class="text-left">
                                    @if($req->status==='pending')
                                        <span class="tu-status-text tu-status-text-warning">Pending</span>
                                    @elseif($req->status==='accepted')
                                        @if($req->tutoringSession && $req->tutoringSession->hasPendingCancellation())
                                            <span class="tu-status-text tu-status-text-warning">Cancellation Requested</span>
                                        @else
                                            <span class="tu-status-text tu-status-text-success">Accepted</span>
                                        @endif
                                    @elseif($req->status==='completed')
                                        <span class="tu-status-text tu-status-text-success">Completed</span>
                                    @elseif($req->status==='cancelled')
                                        <span class="tu-status-text tu-status-text-danger">Cancelled</span>
                                    @else
                                        <span class="tu-status-text tu-status-text-danger">Rejected</span>
                                    @endif
                                </td>

                                <td class="text-left">
                                    @if($req->status==='pending')
                                        <div class="tu-actions">
                                            <form method="POST"
                                                  action="{{ route('tutor.requests.accept',$req) }}"
                                                  class="inline">
                                                @csrf
                                                <button class="tu-pill tu-pill-success">
                                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                    Accept
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('tutor.requests.reject',$req) }}"
                                                  class="inline">
                                                @csrf
                                                <button class="tu-pill tu-pill-danger">
                                                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                                    Reject
                                                </button>
                                            </form>
                                        </div>

                                    @elseif($req->status==='accepted')

                                        @if($req->tutoringSession && $req->tutoringSession->hasPendingCancellation())
                                            @php
                                                $cancelMsg = $req->tutoringSession->messages->first();
                                            @endphp

                                            @if ($cancelMsg && (int) auth()->id() !== (int) $cancelMsg->cancellation_requested_by_user_id)
                                                <div class="tu-actions">
                                                    <form method="POST"
                                                          action="{{ route('messages.cancellation.accept', $cancelMsg) }}"
                                                          class="inline">
                                                        @csrf
                                                        <button type="submit" class="tu-pill tu-pill-success" aria-label="Accept cancellation">
                                                            <i data-lucide="check" class="w-4 h-4"></i>
                                                        </button>
                                                    </form>

                                                    <form method="POST"
                                                          action="{{ route('messages.cancellation.dismiss', $cancelMsg) }}"
                                                          class="inline">
                                                        @csrf
                                                        <button type="submit" class="tu-pill tu-pill-danger" aria-label="Dismiss cancellation">
                                                            <i data-lucide="x" class="w-4 h-4"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-[11px] text-[var(--ink-3)] font-medium">Waiting for response...</span>
                                            @endif
                                        @else
                                            <form method="POST"
                                                  action="{{ route('tutor.requests.cancelAccepted',$req) }}"
                                                  data-confirm="Cancel this session?"
                                                  data-confirm-title="Cancel session"
                                                  data-confirm-variant="danger"
                                                  data-confirm-text="Cancel session"
                                                  class="inline">
                                                @csrf
                                                <button type="submit" class="tu-pill tu-pill-cancel-session">
                                                    Cancel
                                                </button>
                                            </form>
                                        @endif

                                    @else
                                        <span class="text-[11px] text-[var(--ink-3)] font-medium">No actions</span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr class="tu-request-row-empty">
                                <td colspan="7">
                                    <div class="tu-empty-state">
                                        <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                                            <i data-lucide="inbox" class="w-6 h-6 tu-text-blue"></i>
                                        </span>
                                        <p>No tutoring requests assigned to you yet.</p>
                                        <p>Once students send requests, they will appear here.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        @if($requests->isNotEmpty())
                            <tr id="tu-requests-filter-empty" class="hidden">
                                <td colspan="7">
                                    <div class="tu-empty-state py-8">
                                        <p>No requests match this filter.</p>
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
    var root = document.getElementById('tu-request-filters');
    if (!root) return;

    var buttons = root.querySelectorAll('[data-request-filter]');
    var rows = document.querySelectorAll('#tu-requests-table tbody tr.tu-request-row');
    var emptyRow = document.getElementById('tu-requests-filter-empty');

    function setActive(filter) {
        buttons.forEach(function (btn) {
            var on = btn.getAttribute('data-request-filter') === filter;
            btn.classList.toggle('is-active', on);
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
        });
    }

    function applyFilter(filter) {
        var visible = 0;
        rows.forEach(function (tr) {
            var st = tr.getAttribute('data-request-status') || '';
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
            var filter = btn.getAttribute('data-request-filter') || 'all';
            setActive(filter);
            applyFilter(filter);
        });
    });

    setActive('all');
    applyFilter('all');
})();
</script>
@endsection