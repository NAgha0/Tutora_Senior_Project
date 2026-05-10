@php
    $p = $g['profile'];
@endphp

<div class="mb-6 rounded-2xl border border-blue-100 bg-white p-5 shadow-[0_12px_30px_-18px_rgba(15,23,42,.2)]">
    <div class="mb-4">
        <p class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-slate-400">
            Tutor progress
        </p>
    </div>

    <div class="mb-4 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="mb-1 text-xs font-semibold text-slate-500">Level</p>
            <p class="text-4xl font-black tracking-tight text-slate-900">{{ $g['level'] }}</p>
        </div>

        <div class="text-right">
            <p class="mb-1 text-xs font-semibold text-slate-500">Total XP</p>
            <p class="text-2xl font-extrabold text-slate-900">{{ number_format($p->xp) }}</p>
        </div>
    </div>

    <div class="mb-4">
        <div class="mb-2 flex items-center justify-between gap-3 text-xs font-semibold text-slate-500">
            <span>Next level</span>
            <span>{{ number_format($g['xp_into']) }} / {{ number_format($g['span_to_next']) }} XP in this level</span>
        </div>

        <div class="h-2 overflow-hidden rounded-full bg-blue-50">
            <div
                class="h-full rounded-full bg-blue-600"
                style="width: {{ min(100, $g['progress_pct']) }}%"
                role="progressbar"
                aria-valuenow="{{ (int) round($g['progress_pct']) }}"
                aria-valuemin="0"
                aria-valuemax="100"
            ></div>
        </div>

        <p class="mt-2 text-xs font-semibold text-slate-500">
            {{ number_format($g['xp_needed']) }} XP to next level
        </p>
    </div>

    <div class="mb-5 flex flex-wrap gap-2">
        <span class="rounded-full border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
            Sessions {{ number_format($p->completed_sessions_count) }}
        </span>
        <span class="rounded-full border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
            Quick responses {{ number_format($p->quick_response_count) }}
        </span>
        <span class="rounded-full border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
            Cancellations {{ number_format($p->cancelled_sessions_count) }}
        </span>
    </div>

    <div class="mb-2">
        <p class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-slate-400">
            Recent XP activity
        </p>
    </div>

    <div class="divide-y divide-slate-100">
        @forelse ($g['logs'] as $log)
            <div class="flex items-center justify-between gap-3 py-2 text-sm">
                <span class="min-w-0 flex-1 truncate font-medium text-slate-500">
                    {{ $log->description ?? $log->action }}
                </span>

                <span class="shrink-0 font-extrabold {{ $log->xp_change >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                    {{ $log->xp_change >= 0 ? '+' : '' }}{{ $log->xp_change }} XP
                </span>
            </div>
        @empty
            <p class="text-sm font-medium text-slate-400">No XP activity yet.</p>
        @endforelse
    </div>
</div>
