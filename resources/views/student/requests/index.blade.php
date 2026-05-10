@extends('layouts.app')

@section('title', 'Student – My Tutoring Requests')

@section('content')
<style>
    html, body { background: #f3f4f6 !important; }

    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background: #f3f4f6;
        z-index: -9999;
    }

    .student-requests-index.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: #f3f4f6 !important;
    }

    .student-requests-index .tu-main-shell {
        --ink: var(--color-sidebar-navy, #0f172a);
        --ink-2: rgba(15, 23, 42, 0.78);
        --ink-3: rgba(15, 23, 42, 0.52);
        color: var(--ink);
        background: #f3f4f6;
        border-radius: 16px;
    }

    .student-requests-index .tu-card.tu-requests-card,
    .student-requests-index .tu-card.tu-requests-card:hover {
        border: none;
    }

    .student-requests-index .tu-stats-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .student-requests-index .tu-stats-summary-card {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0;
        overflow: hidden;
        padding: 0;
    }

    .student-requests-index .tu-stat-segment {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        min-height: 72px;
    }

    .tu-course-code {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #2563eb;
    }

    .tu-course-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink);
        margin-top: 2px;
        line-height: 1.35;
    }

    .tu-user {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .tu-user-avatar {
        width: 48px;
        height: 48px;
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

    .tu-message {
        max-width: 230px;
        font-size: 13px;
        color: var(--ink-2);
        line-height: 1.45;
    }

    .tu-date {
        font-size: 13px;
        color: var(--ink-2);
        font-weight: 600;
        white-space: nowrap;
    }

    .tu-status {
        display: inline-flex;
        align-items: center;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        white-space: nowrap;
    }

    .tu-status-pending { color: #a16207 !important; }
    .tu-status-accepted { color: #047857 !important; }
    .tu-status-completed { color: #047857 !important; }
    .tu-status-rejected,
    .tu-status-cancelled { color: #be123c !important; }
    .tu-status-cancellation { color: #a16207 !important; }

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
            box-shadow: 0 1px 2px rgba(15,23,42,.04), inset 0 1px 0 rgba(255,255,255,.28);
            transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease, border-color .22s ease, color .22s ease;
            white-space: nowrap;
        }

        .tu-pill:hover { transform: translateY(-1px); }

        .tu-pill-cancel {
            background: #fff1f2;
            color: #9f1239;
            border-color: #fda4af;
        }

        .tu-pill-cancel:hover {
            background: #fff1f2;
            color: #9f1239;
            box-shadow: 0 10px 18px -14px rgba(190,24,93,.28);
        }

    .tu-pill-warning {
        background: #fff1f2;
        color: #9f1239;
        border-color: #fda4af;
    }

    .tu-pill-warning:hover {
        background: #fff1f2;
        color: #9f1239;
        box-shadow: 0 10px 18px -14px rgba(190,24,93,.28);
    }

    .student-requests-index .tu-actions .tu-pill-success { background: #ecfdf5 !important; color: #047857 !important; border-color: #a7f3d0 !important; }

    .tu-pill-success:hover {
        background: #d1fae5;
        color: #065f46;
        box-shadow: 0 10px 18px -14px rgba(5,150,105,.28);
    }

    .student-requests-index .tu-actions .tu-pill-danger { background: #fff1f2 !important; color: #be123c !important; border-color: #fecdd3 !important; }

    .tu-pill-danger:hover {
        background: #ffe4e6;
        color: #9f1239;
        box-shadow: 0 10px 18px -14px rgba(190,24,93,.28);
    }

    .tu-actions {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        flex-wrap: wrap;
    }

    .tu-requests-table-wrap {
        overflow: auto;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
    }

    .student-requests-index .tu-table thead th {
        white-space: nowrap;
    }

    .student-requests-index .tu-table tbody td {
        vertical-align: middle;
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

    .student-requests-index .tu-main-shell .tu-card.tu-blue-stat-border {
    border: none;
}

    .student-requests-index .tu-main-shell .tu-card.tu-blue-stat-border:hover {
        border-color: transparent;
    }

    .student-requests-index .tu-filter-tab {
        min-height: 42px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #64748b;
        font-size: 13px;
        font-weight: 800;
        padding: 0 18px;
        transition: all .15s ease;
    }

    .student-requests-index .tu-filter-tab:hover {
        background: #f3f4f6;
        border-color: #cbd5e1;
        color: #475569;
    }

    .student-requests-index .tu-filter-tab.is-active {
        background: #f3f4f6;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .student-requests-index .tu-filter-tab.is-active[data-request-filter="pending"] {
        background: #fffbeb;
        border-color: #fcd34d;
        color: #a16207;
    }

    .student-requests-index .tu-filter-tab.is-active[data-request-filter="accepted"] {
        background: #ecfdf5;
        border-color: #6ee7b7;
        color: #047857;
    }

    .student-requests-index .tu-filter-tab.is-active[data-request-filter="cancelled"] {
        background: #fff1f2;
        border-color: #fda4af;
        color: #be123c;
    }

    @media (max-width: 1024px) {
        .student-requests-index .tu-stats-summary-card {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .student-requests-index .tu-stats-summary-card {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>

<div class="tu-page-shell student-requests-index">
    @include('student.partials.sidebar')

    <main class="tu-main-shell">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open"
                        class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="tu-title">My Tutoring Requests</h1>
                    <p class="tu-subtitle">Track your tutoring session requests and their current status.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('student.dashboard') }}"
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
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @php
            $totalRequests = $requests->count();
            $pendingRequests = $requests->where('status', 'pending')->count();
            $acceptedRequests = $requests->where('status', 'accepted')->count();
            $closedRequests = $requests->filter(fn ($request) => in_array($request->status, ['rejected', 'cancelled']))->count();
        @endphp

        <div class="tu-stats-grid cols-4">
            <div class="tu-card tu-blue-stat-border tu-stats-summary-card tu-in tu-d-2">
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="inbox" class="w-4 h-4 text-slate-500"></i></span>
                    <div class="tu-stat-copy"><p class="text-slate-800 font-medium">Total Requests</p><p class="text-slate-900">{{ $totalRequests }}</p></div>
                </div>
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="hourglass" class="w-4 h-4 text-yellow-600"></i></span>
                    <div class="tu-stat-copy"><p class="text-yellow-700 font-medium">Pending</p><p class="text-slate-900">{{ $pendingRequests }}</p></div>
                </div>
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i></span>
                    <div class="tu-stat-copy"><p class="text-emerald-700 font-medium">Accepted</p><p class="text-slate-900">{{ $acceptedRequests }}</p></div>
                </div>
                <div class="tu-stat-segment bg-white">
                    <span class="tu-section-icon bg-transparent"><i data-lucide="x-circle" class="w-4 h-4 text-rose-600"></i></span>
                    <div class="tu-stat-copy"><p class="text-rose-700 font-medium">Rejected</p><p class="text-slate-900">{{ $closedRequests }}</p></div>
                </div>
            </div>
        </div>

        <div class="tu-card tu-requests-card tu-in tu-d-2 p-4">
            <div class="tu-card-header">
                <div class="tu-card-header-left">
                    <span class="tu-section-icon tu-bg-blue-50">
                        <i data-lucide="list-checks" class="w-4 h-4 tu-text-blue"></i>
                    </span>
                    <div class="tu-card-copy">
                        <h2>My Requests</h2>
                        <p>{{ $requests->count() }} tutoring request(s)</p>
                    </div>
                </div>

                <div id="student-request-filters" class="flex items-center gap-2 flex-wrap justify-end">
                    <button type="button" class="tu-filter-tab is-active" data-request-filter="all">All</button>
                    <button type="button" class="tu-filter-tab" data-request-filter="pending">Pending</button>
                    <button type="button" class="tu-filter-tab" data-request-filter="accepted">Accepted</button>
                    <button type="button" class="tu-filter-tab" data-request-filter="cancelled">Rejected</button>
                </div>
            </div>

            @if ($requests->isEmpty())
                <div class="tu-empty-state">
                    <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                        <i data-lucide="inbox" class="w-6 h-6 tu-text-blue"></i>
                    </span>
                    <p>No tutoring requests yet.</p>
                    <p>You have not submitted any tutoring requests yet.</p>
                </div>
            @else
                <div class="tu-requests-table-wrap tu-scroll">
                    <table class="tu-table">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Tutor</th>
                                <th>Preferred Time</th>
                                <th>Session</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Requested On</th>
                                <th class="tu-th-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($requests as $request)
                                @php
                                    $statusLabel = match($request->status) {
                                        'pending' => 'Pending',
                                        'accepted' => 'Accepted',
                                        'completed' => 'Completed',
                                        'rejected' => 'Rejected',
                                        'cancelled' => 'Cancelled',
                                        default => ucfirst(str_replace('_', ' ', $request->status)),
                                    };

                                    $badgeClass = match($request->status) {
                                        'pending' => 'tu-status-pending',
                                        'accepted' => 'tu-status-accepted',
                                        'completed' => 'tu-status-completed',
                                        'rejected' => 'tu-status-rejected',
                                        'cancelled' => 'tu-status-cancelled',
                                        default => 'tu-status-cancelled',
                                    };
                                @endphp

                                <tr class="student-request-row" data-request-status="{{ $request->status }}">
                                    <td>
                                        <p class="tu-course-code">{{ $request->course->code }}</p>
                                        <p class="tu-course-title">{{ $request->course->title }}</p>
                                    </td>

                                    <td>
                                        <div class="tu-user">
                                            <div class="tu-user-avatar">
                                                @include('profile.partials.avatar-face', ['user' => $request->tutor])
                                            </div>
                                            <div class="min-w-0">
                                                <p class="tu-user-name">{{ $request->tutor->display_name }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="tu-date">
                                        {{ \Carbon\Carbon::parse($request->preferred_time)->format('M d, Y h:i A') }}
                                    </td>

                                    <td class="tu-date">
                                        @if (($request->session_mode ?? 'online') === 'in_person')
                                            In person
                                        @else
                                            Online
                                        @endif
                                    </td>

                                    <td>
                                        <p class="tu-message line-clamp-2">{{ $request->message ?: '—' }}</p>
                                    </td>

                                    <td>
                                        @if ($request->status === 'accepted' && $request->tutoringSession && $request->tutoringSession->hasPendingCancellation())
                                            <span class="tu-status tu-status-cancellation">Cancellation Requested</span>
                                        @else
                                            <span class="tu-status {{ $badgeClass }}">{{ $statusLabel }}</span>
                                        @endif
                                    </td>

                                    <td class="tu-date">
                                        {{ $request->created_at->format('M d, Y h:i A') }}
                                    </td>

                                    <td>
                                        @if ($request->status === 'pending')
                                            <form
                                                action="{{ route('student.tutoringRequests.destroy', $request->id) }}"
                                                method="POST"
                                                class="inline"
                                                data-confirm="Are you sure you want to cancel this request?"
                                                data-confirm-title="Cancel request"
                                                data-confirm-variant="danger"
                                                data-confirm-text="Cancel request"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="tu-pill tu-pill-cancel">
                                                    <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                                                    Cancel
                                                </button>
                                            </form>
                                        @elseif ($request->status === 'accepted')
                                            @if ($request->tutoringSession && $request->tutoringSession->hasPendingCancellation())
                                                @php
                                                    $cancelMsg = $request->tutoringSession->messages->first();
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
                                                <form
                                                    action="{{ route('student.tutoringRequests.cancelAccepted', $request->id) }}"
                                                    method="POST"
                                                    class="inline"
                                                    data-confirm="Are you sure you want to request cancellation for this session?"
                                                    data-confirm-title="Request cancellation"
                                                    data-confirm-variant="warning"
                                                    data-confirm-text="Request cancellation"
                                                >
                                                    @csrf

                                                    <button type="submit" class="tu-pill tu-pill-warning">
                                                        <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                                        Request Cancellation
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="text-[11px] text-[var(--ink-3)] font-medium">No actions</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div id="student-request-filter-empty" class="tu-empty-state hidden">
                    <span class="w-14 h-14 rounded-2xl tu-bg-blue-50 flex items-center justify-center mb-3 mx-auto">
                        <i data-lucide="inbox" class="w-6 h-6 tu-text-blue"></i>
                    </span>
                    <p>No tutoring requests in this category.</p>
                </div>
            @endif
        </div>
    </main>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var wrap = document.getElementById('student-request-filters');
    if (!wrap) return;

    var buttons = wrap.querySelectorAll('[data-request-filter]');
    var rows = document.querySelectorAll('.student-request-row');
    var tableWrap = document.querySelector('.tu-requests-table-wrap');
    var emptyState = document.getElementById('student-request-filter-empty');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            var filter = button.getAttribute('data-request-filter') || 'all';
            var visible = 0;

            buttons.forEach(function (btn) {
                btn.classList.toggle('is-active', btn === button);
            });

            rows.forEach(function (row) {
                var status = row.getAttribute('data-request-status') || '';
                var show = filter === 'all' || status === filter;

                row.style.display = show ? '' : 'none';

                if (show) {
                    visible++;
                }
            });

            if (tableWrap) {
                tableWrap.style.display = visible > 0 ? '' : 'none';
            }

            if (emptyState) {
                emptyState.classList.toggle('hidden', visible > 0);
            }
        });
    });
})();
</script>
@endsection
