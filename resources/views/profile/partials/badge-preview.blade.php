@php
    $earnedCount = $badgePreview['earned_count'] ?? 0;
    $catalogCount = $badgePreview['catalog_count'] ?? 0;
    $profileBadges = $profileBadges ?? collect($badgePreview['items'] ?? [])->take(3);
@endphp

<div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-[0_12px_30px_-18px_rgba(15,23,42,.2)] mb-6">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-slate-400">
                Recognition
            </p>

            <h2 class="text-base font-black text-slate-900 tracking-[-0.02em]">
                Achievements
            </h2>

            <p class="text-xs text-slate-500 mt-0.5">
                @if ($earnedCount > 0)
                    {{ $earnedCount }} of {{ $catalogCount }} earned
                @else
                    Showcase your impact as you tutor
                @endif
            </p>
        </div>

        <a href="{{ route('profile.awards') }}"
           class="inline-flex items-center gap-1 text-xs font-bold text-blue-700 hover:text-blue-800">
            View all
            <i class="bi bi-arrow-right text-[11px]"></i>
        </a>
    </div>

    {{-- Empty State --}}
    @if ($profileBadges->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-5 text-center">
            <p class="text-sm font-semibold text-slate-600">No awards yet</p>
            <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                Complete sessions, stay responsive, and keep your streak — achievements appear here as you earn them.
            </p>
        </div>
    @else

        {{-- Badge grid: up to 3 showcase slots (matches MAX_FEATURED) --}}
        <div class="grid grid-cols-3 gap-2">
            @for ($i = 0; $i < 3; $i++)
                @php $tb = $profileBadges->get($i); @endphp

                @if ($tb)
                    @php
                        $b = $tb->badge;
                    @endphp

                    <a href="{{ route('profile.awards') }}"
                       class="group flex flex-col items-center justify-between rounded-xl border border-slate-200 bg-slate-50 py-3 px-2 text-center transition hover:-translate-y-[2px] hover:shadow-md"
                       title="{{ $b->name }}">

                        <div class="mb-1 flex items-center justify-center">
                            <x-badge-icon :badge="$b" :locked="false" size="sm" :show-sparkle="false"/>
                        </div>

                        <p class="text-[10px] font-bold leading-tight line-clamp-2 text-slate-800">
                            {{ $b->name }}
                        </p>
                    </a>
                @else
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 opacity-60 h-[90px]"></div>
                @endif
            @endfor
        </div>
    @endif
</div>