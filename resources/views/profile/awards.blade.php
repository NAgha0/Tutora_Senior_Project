@extends('layouts.app')

@section('title', 'Awards — Tutora')

<style>
    .tu-btn-soft-logout-blue {
        background: #2563eb;
        color: #ffffff;
        border: 1px solid #1d4ed8;
    }

    .tu-btn-soft-logout-blue:hover {
        background: #1d4ed8;
        color: #fff;
        box-shadow: 0 8px 18px -12px rgba(30, 58, 138, .45);
    }
</style>

@section('content')
<div class="min-h-screen bg-[#f3f4f6] px-6 py-5">
    <main class="w-full">
        <div class="mb-5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('profile.show') }}"
                   class="flex h-12 w-12 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-900 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                    <i data-lucide="arrow-left" class="h-5 w-5"></i>
                </a>

                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.16em] text-slate-400">Tutor recognition</p>
                    <h1 class="text-2xl font-black tracking-[-0.04em] text-slate-900">Awards</h1>
                    <p class="mt-1 max-w-2xl text-sm font-medium text-slate-500">
                        Earned achievements reflect real tutoring activity. Feature up to three on your profile.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('profile.show') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-bold text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        @if ($earnedByBadgeId->isEmpty())
            <div class="flex flex-col items-center justify-center rounded-[28px] border border-dashed border-blue-200 bg-white px-6 py-14 text-center shadow-[0_12px_30px_-18px_rgba(15,23,42,.2)]">
                
                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
                    <i data-lucide="award" class="h-7 w-7"></i>
                </div>

                <h2 class="text-lg font-black text-slate-900 tracking-[-0.02em]">
                    No awards yet
                </h2>

                <p class="mt-2 max-w-md text-sm font-medium text-slate-500 leading-6">
                    Start tutoring, complete sessions, and stay consistent.  
                    Your achievements will appear here as you earn them.
                </p>

            </div>

        @else
        <div class="grid gap-3">
            @foreach ($catalog as $badge)
                @php
                    $earned = $earnedByBadgeId->get($badge->id);
                @endphp

                <div class="rounded-[24px] border p-5 shadow-[0_12px_30px_-20px_rgba(15,23,42,.22)] transition-all duration-300 {{ $earned ? 'group/badge-unlocked border-blue-100 bg-white hover:-translate-y-1 hover:shadow-[0_20px_40px_-24px_rgba(37,99,235,0.35)]' : 'border-slate-200 bg-slate-50/80 opacity-90' }}">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex min-w-0 items-start gap-4">
                            <x-badge-icon
                                :badge="$badge"
                                :locked="! $earned"
                                :interactive="(bool) $earned"
                                size="md"
                            />

                            <div class="min-w-0">
                                @if (! $earned)
                                    <span class="mb-1 inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide text-slate-500">
                                        <i class="bi bi-shield-lock"></i>
                                        Locked
                                    </span>
                                @endif

                                <h2 class="text-base font-black tracking-[-0.02em] text-slate-900">
                                    {{ $badge->name }}
                                </h2>

                                <p class="text-[10px] font-black uppercase tracking-wide text-slate-400">
                                    {{ $badge->category }}
                                </p>

                                <p class="mt-2 max-w-3xl text-sm font-medium leading-6 text-slate-500">
                                    @if ($earned)
                                        {{ $badge->description }}
                                    @else
                                        {{ $badge->unlock_hint ?: 'Keep tutoring — this unlocks automatically when criteria are met.' }}
                                    @endif
                                </p>

                                @if ($earned)
                                    <p class="mt-1 text-xs font-semibold text-slate-400">
                                        Earned {{ $earned->awarded_at?->format('M j, Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if ($earned)
                            <div class="shrink-0">
                                @if ($earned->is_featured)
                                    <form method="post" action="{{ route('profile.awards.feature', $earned) }}">
                                        @csrf
                                        <input type="hidden" name="featured" value="0">
                                        <button type="submit"
                                                class="inline-flex min-h-10 items-center justify-center rounded-full border border-slate-200 bg-white px-4 text-xs font-black text-slate-600 transition hover:bg-slate-50">
                                            Remove from featured
                                        </button>
                                    </form>
                                @else
                                    <form method="post" action="{{ route('profile.awards.feature', $earned) }}">
                                        @csrf
                                        <input type="hidden" name="featured" value="1">
                                        <button type="submit"
                                                class="inline-flex min-h-10 items-center justify-center rounded-full border border-blue-200 bg-blue-50 px-4 text-xs font-black text-blue-700 transition hover:bg-blue-100">
                                            Feature on profile
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        @endif
    </main>
</div>
@endsection