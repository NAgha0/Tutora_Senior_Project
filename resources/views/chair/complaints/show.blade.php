@extends('layouts.app')

@section('title', 'Complaint Details — Tutora')

@section('content')
<style>
    .chair-complaints-show.tu-page-shell {
        min-height: 100vh;
        min-height: 100dvh;
        background: var(--page-bg, #f3f4f6) !important;
    }
    .chair-complaints-show .tu-main-shell {
        --ink: var(--color-sidebar-navy, #0f172a);
        --ink-2: rgba(15, 23, 42, .78);
        min-height: 100vh;
        min-height: 100dvh;
        background: var(--page-bg, #f3f4f6) !important;
        color: var(--ink);
    }
    .chair-complaints-show .tu-main-shell .tu-card.tu-blue-stat-border { border: none; }
    .chair-complaints-show .tu-main-shell .tu-card.tu-blue-stat-border:hover { border-color: transparent; }
    .chair-complaints-show .tu-main-shell .tu-card.tu-complaint-details-card {
        border: 1px solid #dbeafe;
    }
    .chair-complaints-show .tu-main-shell .tu-card.tu-complaint-details-card:hover {
        border-color: #c9d6e6;
    }
    .chair-complaints-show .tu-stats-summary-card {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        padding: 0;
        overflow: hidden;
    }
    .chair-complaints-show .tu-stat-segment {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        min-height: 72px;
    }
    .tu-status-pill {
        min-height: 30px;
        padding: 0 12px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid transparent;
    }
    .tu-status-open { background: #d1fae5; color: #065f46; border-color: #6ee7b7; }
    .tu-status-reviewed { background: #fef3c7; color: #92400e; border-color: #fcd34d; }
    .tu-status-closed { background: #ffe4e6; color: #9f1239; border-color: #fda4af; }
    .tu-info-box {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #fff;
        padding: 14px 16px;
    }
    .tu-content-box {
        border: 3px solid #93c5fd;
        border-radius: 16px;
        background: #f3f4f6;
        padding: 16px;
    }
    .tu-status-select {
        border-radius: 999px;
        border: 1px solid #dbeafe;
        background: #fff;
        min-height: 42px;
        padding: 0 14px;
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
    }
    .tu-save-btn {
        min-height: 42px;
        border-radius: 999px;
        padding: 0 18px;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid #1d4ed8;
        background: #2563eb;
        color: #fff;
    }
    .tu-save-btn:hover { background: #1d4ed8; }
    @media (max-width: 1024px) {
        .chair-complaints-show .tu-stats-summary-card { grid-template-columns: minmax(0, 1fr); }
    }
</style>

<div class="tu-page-shell chair-complaints-show">
    @include('chair.partials.sidebar')

    <main class="tu-main-shell">
        <header class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open" class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div>
                    <h1 class="tu-title">Complaint Details</h1>
                    <p class="tu-subtitle">Review the complaint and update its lifecycle status.</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('chair.complaints.index') }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>
                <a href="{{ route('logout') }}" class="tu-btn-soft inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs" style="background:#2563eb;color:#ffffff;border:1px solid #1d4ed8;">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </header>

        @if(session('success'))
            <div class="tu-inline-alerts"><div class="tu-alert-success rounded-xl px-4 py-3 text-sm font-medium">{{ session('success') }}</div></div>
        @endif

        @php
            $statusClass = match($complaint->status) {
                'reviewed' => 'tu-status-reviewed',
                'closed' => 'tu-status-closed',
                default => 'tu-status-open',
            };
        @endphp

        

        <div class="tu-card tu-complaint-details-card p-5 space-y-4 tu-in tu-d-3">
            @php
                $studentName = $complaint->is_anonymous ? 'Anonymous Student' : ($complaint->student?->display_name ?? 'Unknown Student');
            @endphp

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">{{ $complaint->title }}</h2>
                    <p class="text-xs text-slate-500 mt-1">Complaint details and status workflow</p>
                </div>
                <span class="tu-status-pill {{ $statusClass }}">{{ ucfirst($complaint->status) }}</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="tu-info-box">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Submitted by</p>
                    <p class="text-sm font-semibold text-slate-900 mt-1">{{ $studentName }}</p>
                </div>
                <div class="tu-info-box">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Submitted at</p>
                    <p class="text-sm font-semibold text-slate-900 mt-1">{{ $complaint->created_at->format('M d, Y h:i A') }}</p>
                </div>
            </div>

            <div class="tu-content-box">
                <p class="text-sm leading-7 text-slate-700 whitespace-pre-line">{{ $complaint->content }}</p>
            </div>

            <form action="{{ route('chair.complaints.update-status', $complaint) }}" method="POST" class="pt-2 border-t border-slate-200 flex flex-col items-end">
                @csrf
                @method('PATCH')
                <label for="status" class="block text-sm font-semibold text-slate-800 mb-2 text-right">Update Status</label>
                <div class="flex flex-wrap items-center justify-end gap-3 w-full">
                    <select id="status" name="status" class="tu-status-select focus:outline-none focus:ring-2 focus:ring-blue-200">
                        <option value="open" @selected($complaint->status === 'open')>Open</option>
                        <option value="reviewed" @selected($complaint->status === 'reviewed')>Reviewed</option>
                        <option value="closed" @selected($complaint->status === 'closed')>Closed</option>
                    </select>
                    <button type="submit" class="tu-save-btn inline-flex items-center">Save Status</button>
                </div>
                @error('status')<p class="text-xs text-rose-700 mt-2 text-right">{{ $message }}</p>@enderror
            </form>
        </div>
    </main>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const statusForm = document.querySelector('form[action*="update-status"]');
        if (!statusForm) {
            return;
        }

        statusForm.addEventListener('keydown', function (event) {
            if (event.key !== 'Enter') {
                return;
            }

            if (event.target instanceof HTMLTextAreaElement) {
                return;
            }

            event.preventDefault();
            statusForm.requestSubmit();
        });
    });
</script>
@endsection
