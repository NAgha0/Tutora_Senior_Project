@extends('layouts.app')

@section('title', 'Analytics — Tutora')

<style>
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

@section('content')
<div class="tu-page-shell">
    @include('chair.partials.sidebar')
    <main class="tu-main-shell flex min-h-0 flex-1 flex-col overflow-hidden rounded-2xl bg-slate-100 text-slate-900">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-white text-[var(--color-sidebar-navy)] shadow-sm transition hover:border-slate-300 hover:bg-slate-50" aria-label="Open menu">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="tu-title">Analytics Center</h1>
                    <p class="tu-subtitle">{{ $department?->name ?? 'Department' }} insights from {{ $monthLabel }}.</p>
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

        <div class="tu-in tu-d-2 pb-8">
            <div class="grid w-full grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-5">
                <a href="{{ route('chair.analytics.hub', ['month' => $selectedMonth]) }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200">
                    <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><i data-lucide="layout-grid" class="h-5 w-5"></i></div>
                    <h2 class="text-lg font-semibold text-slate-900">Overview</h2>
                    <p class="mt-2 text-sm text-slate-600">Department summary and high-level pipeline health.</p>
                </a>
                <a href="{{ route('chair.analytics.courses', ['month' => $selectedMonth]) }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200">
                    <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><i data-lucide="book-open" class="h-5 w-5"></i></div>
                    <h2 class="text-lg font-semibold text-slate-900">Courses</h2>
                    <p class="mt-2 text-sm text-slate-600">Balance, demand, and completion by course.</p>
                </a>
                <a href="{{ route('chair.analytics.tutors', ['month' => $selectedMonth]) }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200">
                    <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><i data-lucide="users" class="h-5 w-5"></i></div>
                    <h2 class="text-lg font-semibold text-slate-900">Tutors</h2>
                    <p class="mt-2 text-sm text-slate-600">Productivity, no-show risk, and efficiency trends.</p>
                </a>
                <a href="{{ route('chair.analytics.sessions', ['month' => $selectedMonth]) }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200">
                    <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><i data-lucide="clock" class="h-5 w-5"></i></div>
                    <h2 class="text-lg font-semibold text-slate-900">Sessions</h2>
                    <p class="mt-2 text-sm text-slate-600">Quiet and active days with request/session behavior.</p>
                </a>
                <a href="{{ route('chair.gradeAnalytics.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-200">
                    <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><i data-lucide="line-chart" class="h-5 w-5"></i></div>
                    <h2 class="text-lg font-semibold text-slate-900">Grade Progression</h2>
                    <p class="mt-2 text-sm text-slate-600">Select a course and review progression-focused grade analytics.</p>
                </a>
            </div>
        </div>
    </main>
</div>
@endsection

@section('scripts')
<script>
(() => {
    const drawer = document.getElementById('tu-drawer');
    const backdrop = document.getElementById('tu-drawer-backdrop');
    const openBtn = document.getElementById('tu-drawer-open');
    const closeBtn = document.getElementById('tu-drawer-close');
    if (!drawer || !backdrop || !openBtn || !closeBtn) return;

    const setDrawer = (open) => {
        drawer.classList.toggle('is-open', open);
        backdrop.classList.toggle('is-open', open);
    };
    openBtn.addEventListener('click', () => setDrawer(true));
    closeBtn.addEventListener('click', () => setDrawer(false));
    backdrop.addEventListener('click', () => setDrawer(false));
})();
</script>
@endsection
