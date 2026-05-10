@extends('layouts.app')

@section('title', 'My Complaints — Tutora')

@section('content')
<style>
    .student-complaints-index {
        font-family: "Plus Jakarta Sans", sans-serif;
    }
</style>

<div class="tu-page-shell bg-[#f3f4f6] student-complaints-index">
    @include('student.partials.sidebar')

    <div class="tu-main-shell lg:pl-[270px]">
        <header class="tu-topbar">
            <div class="tu-header-group">
                <button id="tu-drawer-open" class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)]">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div>
                    <h1 class="tu-title">My Complaints</h1>
                    <p class="tu-subtitle">Submit concerns to the chair while choosing whether your name appears.</p>
                </div>
            </div>
            <a href="{{ route('student.complaints.create') }}" class="tu-btn-soft tu-btn-soft-blue h-10 px-4 inline-flex items-center gap-2 text-sm font-semibold">
                <i data-lucide="plus" class="w-4 h-4"></i> New Complaint
            </a>
        </header>

        @if(session('success'))
            <div class="tu-inline-alerts"><div class="tu-alert-success rounded-xl px-4 py-3 text-sm font-medium">{{ session('success') }}</div></div>
        @endif

        <div class="tu-card p-5">
            @forelse($complaints as $complaint)
                <div class="border border-[#e7eefc] rounded-2xl p-4 mb-3 last:mb-0 bg-white shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-semibold text-slate-900">{{ $complaint->title }}</h2>
                            <p class="text-xs text-slate-500 mt-1">{{ $complaint->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        @php
                            $statusClass = match($complaint->status) {
                                'reviewed' => 'bg-blue-100 text-blue-700',
                                'closed' => 'bg-slate-100 text-slate-700',
                                default => 'bg-blue-100 text-blue-700',
                            };
                        @endphp
                        <span class="text-xs font-semibold px-3 py-1 rounded-full {{ $statusClass }}">{{ ucfirst($complaint->status) }}</span>
                    </div>
                    <p class="text-sm text-slate-600 mt-3">{{ \Illuminate\Support\Str::limit($complaint->content, 170) }}</p>
                    <p class="text-xs mt-3 {{ $complaint->is_anonymous ? 'text-blue-700' : 'text-blue-700' }}">
                        {{ $complaint->is_anonymous ? 'Anonymous' : 'Name visible' }}
                    </p>
                </div>
            @empty
                <div class="border border-dashed border-[#d7e3fa] rounded-2xl p-10 text-center bg-[#f3f4f6]">
                    <div class="w-12 h-12 mx-auto rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center">
                        <i data-lucide="message-square-warning" class="w-5 h-5"></i>
                    </div>
                    <h2 class="mt-4 text-base font-semibold text-slate-900">No complaints yet</h2>
                    <p class="mt-1 text-sm text-slate-500">You can submit your first complaint anytime.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

