@props([
    'badge',
    'locked' => false,
    'size' => 'md',
    'interactive' => false,
    'plain' => false,
    'showSparkle' => true,
])

@php
    $gid = 'b' . substr(md5(($badge->id ?? 0) . '|' . ($badge->slug ?? '') . '|' . ($badge->name ?? '')), 0, 12);
    $slug = strtolower(trim($badge->slug ?? ''));
    $nameKey = strtolower(preg_replace('/\s+/', '-', preg_replace('/[^a-zA-Z0-9\s-]/', '', $badge->name ?? '')));
    $key = $slug !== '' ? $slug : $nameKey;

    $wrapClass = match ($size) {
        'sm' => 'h-9 w-9',
        'lg' => 'h-16 w-16',
        default => 'h-14 w-14',
    };

    $shellClass = $plain
        ? 'border-0 bg-transparent shadow-none'
        : ($locked
            ? 'border border-slate-200/90 bg-slate-100/90 shadow-inner'
            : 'border border-white/40 bg-white/30 shadow-[0_8px_24px_-12px_rgba(37,99,235,0.45),inset_0_1px_0_rgba(255,255,255,0.85)]');
@endphp

<div {{ $attributes->class([
    'relative flex shrink-0 items-center justify-center overflow-visible rounded-2xl',
    $plain ? 'h-full w-full max-h-[38px] max-w-[38px]' : $wrapClass,
    $shellClass,
    ! $plain && 'backdrop-blur-sm',
    'badge-icon-wrap',
    $locked ? 'badge-icon-wrap--locked' : 'badge-icon-wrap--unlocked',
]) }} aria-hidden="true">
    @unless ($plain)
        <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-2xl bg-gradient-to-br from-white/50 to-blue-50/20 opacity-80"></div>
    @endunless

    <div @class([
        'relative z-[1] transition-transform duration-300 ease-out',
        $plain ? 'h-[92%] w-[92%]' : 'h-[85%] w-[85%]',
        'grayscale contrast-75 opacity-[0.42]' => $locked,
        'group-hover/badge-unlocked:scale-110' => $interactive && ! $locked,
    ])>
        @switch($key)
            @case('first-session')
                <svg class="h-full w-full drop-shadow-[0_2px_6px_rgba(37,99,235,0.35)]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="{{ $gid }}-fs1" x1="8" y1="4" x2="56" y2="60" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#2563eb"/>
                            <stop offset="1" stop-color="#a855f7"/>
                        </linearGradient>
                        <linearGradient id="{{ $gid }}-fs2" x1="12" y1="12" x2="44" y2="24" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#1e3a8a"/>
                            <stop offset="1" stop-color="#3b82f6"/>
                        </linearGradient>
                    </defs>
                    <path d="M14 18h36a4 4 0 0 1 4 4v32a4 4 0 0 1-4 4H14a4 4 0 0 1-4-4V22a4 4 0 0 1 4-4Z" fill="url(#{{ $gid }}-fs1)" opacity=".95"/>
                    <path d="M14 18h36a4 4 0 0 1 4 4v10H10V22a4 4 0 0 1 4-4Z" fill="url(#{{ $gid }}-fs2)"/>
                    <path d="M18 10h4v8h-4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2Zm20 0h4a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-4v-8Z" fill="#1e40af"/>
                    <path d="M22 36l4 4 10-12" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="48" cy="14" r="5" fill="#f472b6" opacity=".95"/>
                    <path d="M48 11v6M45 14h6" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
                @break

            @case('consistent-tutor')
                <svg class="h-full w-full drop-shadow-[0_2px_6px_rgba(13,148,136,0.35)]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="{{ $gid }}-ct1" x1="10" y1="44" x2="52" y2="12" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#06b6d4"/>
                            <stop offset="1" stop-color="#2563eb"/>
                        </linearGradient>
                        <linearGradient id="{{ $gid }}-ct2" x1="14" y1="48" x2="48" y2="22" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#ec4899"/>
                            <stop offset="1" stop-color="#f472b6"/>
                        </linearGradient>
                        <linearGradient id="{{ $gid }}-fl" x1="40" y1="8" x2="52" y2="28" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#f97316"/>
                            <stop offset="1" stop-color="#fbbf24"/>
                        </linearGradient>
                    </defs>
                    <path d="M12 24h30v28a3 3 0 0 1-3 3H15a3 3 0 0 1-3-3V24Z" fill="url(#{{ $gid }}-ct1)" opacity=".95"/>
                    <path d="M18 18h30v28a3 3 0 0 1-3 3H21a3 3 0 0 1-3-3V18Z" fill="url(#{{ $gid }}-ct2)" opacity=".95"/>
                    <path d="M16 18v-4a2 2 0 0 1 2-2h22a2 2 0 0 1 2 2v4" stroke="#0f172a" stroke-opacity=".15" stroke-width="2"/>
                    <path d="M44 10c2 4 6 8 8 12-3-1-7-1.5-10-1.5-3 0-6 .3-8 1 2-4 6-8 10-11.5Z" fill="url(#{{ $gid }}-fl)"/>
                    <ellipse cx="42" cy="22" rx="3" ry="5" fill="#fde047" opacity=".85"/>
                </svg>
                @break

            @case('session-expert')
                <svg class="h-full w-full drop-shadow-[0_2px_8px_rgba(124,58,237,0.4)]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="{{ $gid }}-tr" x1="32" y1="14" x2="32" y2="46" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#fde047"/>
                            <stop offset=".45" stop-color="#fbbf24"/>
                            <stop offset="1" stop-color="#ea580c"/>
                        </linearGradient>
                        <linearGradient id="{{ $gid }}-tr-stem" x1="32" y1="44" x2="32" y2="58" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#92400e"/>
                            <stop offset="1" stop-color="#451a03"/>
                        </linearGradient>
                        <radialGradient id="{{ $gid }}-burst" cx="32" cy="26" r="24" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#ec4899" stop-opacity=".5"/>
                            <stop offset=".55" stop-color="#a855f7" stop-opacity=".25"/>
                            <stop offset="1" stop-color="#7c3aed" stop-opacity="0"/>
                        </radialGradient>
                    </defs>
                    <circle cx="32" cy="28" r="22" fill="url(#{{ $gid }}-burst)"/>
                    <path d="M18 10l1.5 3 3.5.5-2.5 2.5.6 3.5-3.1-1.6-3.1 1.6.6-3.5-2.5-2.5 3.5-.5 1.5-3Z" fill="#fde047" opacity=".95" transform="translate(-2 -2) scale(1.05)"/>
                    <path d="M18 10l1.5 3 3.5.5-2.5 2.5.6 3.5-3.1-1.6-3.1 1.6.6-3.5-2.5-2.5 3.5-.5 1.5-3Z" fill="#22d3ee" opacity=".9" transform="translate(24 0) scale(0.9)"/>
                    <path d="M18 10l1.5 3 3.5.5-2.5 2.5.6 3.5-3.1-1.6-3.1 1.6.6-3.5-2.5-2.5 3.5-.5 1.5-3Z" fill="#f472b6" opacity=".88" transform="translate(14 -6) scale(0.75)"/>
                    <path d="M22 22h20l-2 14a8 8 0 0 1-8 8h0a8 8 0 0 1-8-8l-2-14Z" fill="url(#{{ $gid }}-tr)" stroke="#b45309" stroke-width="1"/>
                    <path d="M18 22h28v4a4 4 0 0 1-4 4H22a4 4 0 0 1-4-4v-4Z" fill="#f59e0b"/>
                    <ellipse cx="22" cy="22" rx="4" ry="5" fill="#fde047"/>
                    <ellipse cx="42" cy="22" rx="4" ry="5" fill="#fde047"/>
                    <rect x="28" y="44" width="8" height="6" rx="1" fill="url(#{{ $gid }}-tr-stem)"/>
                    <rect x="22" y="50" width="20" height="5" rx="2" fill="#78350f"/>
                </svg>
                @break

            @case('fast-responder')
                <svg class="h-full w-full drop-shadow-[0_2px_6px_rgba(234,179,8,0.35)]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="{{ $gid }}-bolt" x1="18" y1="8" x2="38" y2="36" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#fde047"/>
                            <stop offset="1" stop-color="#f59e0b"/>
                        </linearGradient>
                        <linearGradient id="{{ $gid }}-bubble" x1="28" y1="28" x2="56" y2="54" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#38bdf8"/>
                            <stop offset="1" stop-color="#2563eb"/>
                        </linearGradient>
                    </defs>
                    <path d="M36 14h14a6 6 0 0 1 6 6v14a6 6 0 0 1-6 6H44l-6 8v-8h-2a6 6 0 0 1-6-6V22l6-8Z" fill="url(#{{ $gid }}-bubble)" opacity=".95"/>
                    <path d="M42 38h8M42 44h5" stroke="#fff" stroke-width="2.2" stroke-linecap="round" opacity=".9"/>
                    <path d="M12 8 L26 8 L18 28h10l-16 20 6-16H12 L12 8Z" fill="url(#{{ $gid }}-bolt)" stroke="#ca8a04" stroke-width="1" stroke-linejoin="round"/>
                </svg>
                @break

            @case('reliable-tutor')
                <svg class="h-full w-full drop-shadow-[0_2px_6px_rgba(3,105,161,0.4)]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="{{ $gid }}-sh" x1="32" y1="10" x2="32" y2="52" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#0ea5e9"/>
                            <stop offset="1" stop-color="#1d4ed8"/>
                        </linearGradient>
                    </defs>
                    <path d="M32 8 L52 16v18c0 12-8 22-20 26C20 52 12 42 12 34V16L32 8Z" fill="url(#{{ $gid }}-sh)"/>
                    <path d="M32 8 L52 16v18c0 12-8 22-20 26C20 52 12 42 12 34V16L32 8Z" stroke="#0369a1" stroke-width="1.2" fill="none" opacity=".35"/>
                    <path d="M24 32l5 5 12-14" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="32" cy="24" r="3" fill="#ec4899" opacity=".9"/>
                </svg>
                @break

            @case('top-rated')
                <svg class="h-full w-full drop-shadow-[0_2px_8px_rgba(236,72,153,0.45)]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="{{ $gid }}-star" x1="32" y1="6" x2="32" y2="42" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#fde047"/>
                            <stop offset=".5" stop-color="#f472b6"/>
                            <stop offset="1" stop-color="#ec4899"/>
                        </linearGradient>
                    </defs>
                    <path d="M32 8l4.5 10.5L48 20l-8.5 7.5L42 40l-10-6.5-10 6.5 2.5-12.5L16 20l11.5-1.5L32 8Z" fill="url(#{{ $gid }}-star)"/>
                    <path d="M32 8l4.5 10.5L48 20l-8.5 7.5L42 40l-10-6.5-10 6.5 2.5-12.5L16 20l11.5-1.5L32 8Z" stroke="#f59e0b" stroke-width=".8" fill="none" opacity=".5"/>
                    @foreach ([['18','#f472b6'],['26','#ec4899'],['32','#fbbf24'],['38','#ec4899'],['46','#f472b6']] as $dot)
                        <circle cx="{{ $dot[0] }}" cy="50" r="2.8" fill="{{ $dot[1] }}"/>
                    @endforeach
                </svg>
                @break

            @case('dedicated-tutor')
                <svg class="h-full w-full drop-shadow-[0_2px_6px_rgba(236,72,153,0.35)]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="{{ $gid }}-cal" x1="10" y1="14" x2="54" y2="40" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#3b82f6"/>
                            <stop offset="1" stop-color="#ec4899"/>
                        </linearGradient>
                        <linearGradient id="{{ $gid }}-ht" x1="38" y1="34" x2="52" y2="52" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#fb7185"/>
                            <stop offset="1" stop-color="#f97316"/>
                        </linearGradient>
                    </defs>
                    <rect x="8" y="12" width="40" height="34" rx="5" fill="url(#{{ $gid }}-cal)" opacity=".92"/>
                    <rect x="8" y="12" width="40" height="11" rx="5" fill="#1e3a8a"/>
                    @foreach (range(0, 6) as $d)
                        <circle cx="{{ 14 + $d * 5 }}" cy="36" r="2.2" fill="{{ $d < 5 ? '#22d3ee' : '#64748b' }}" opacity="{{ $d < 5 ? '1' : '.5' }}"/>
                    @endforeach
                    <path d="M44 36c4 2 8 8 10 14-4-2-8-3-12-3s-8 1-12 3c2-6 6-12 10-14l2-8 2 8Z" fill="url(#{{ $gid }}-ht)"/>
                </svg>
                @break

            @default
                <svg class="h-full w-full drop-shadow-[0_2px_6px_rgba(37,99,235,0.35)]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="{{ $gid }}-def" x1="12" y1="8" x2="52" y2="56" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#38bdf8"/>
                            <stop offset="1" stop-color="#a855f7"/>
                        </linearGradient>
                    </defs>
                    <circle cx="32" cy="26" r="18" fill="url(#{{ $gid }}-def)" opacity=".95"/>
                    <path d="M32 12 L38 22h12l-9.5 7 3.5 11L32 44l-12 4 3.5-11L14 22h12l6-10Z" fill="#fff" fill-opacity=".25"/>
                    <circle cx="32" cy="48" r="5" fill="#1e3a8a" opacity=".85"/>
                    <path d="M27 48h10v10a3 3 0 0 1-3 3h-4a3 3 0 0 1-3-3V48Z" fill="#2563eb"/>
                </svg>
        @endswitch
    </div>

    @if ($locked)
        <div class="absolute bottom-0.5 right-0.5 z-[2] flex h-6 w-6 items-center justify-center rounded-full border border-slate-300/90 bg-white/95 shadow-sm">
            <svg class="h-3.5 w-3.5 text-slate-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 17a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm6-7V8a6 6 0 1 0-12 0v2H4v14h16V10h-2Zm-6-2a2 2 0 1 1 4 0v2h-4V8Z"/>
            </svg>
        </div>
    @elseif (! $plain && $showSparkle)
        <span class="badge-sparkle pointer-events-none absolute -right-0.5 -top-0.5 z-[2] h-2.5 w-2.5 rounded-full bg-gradient-to-br from-cyan-300 to-pink-400 opacity-90 shadow-[0_0_8px_rgba(236,72,153,0.65)]"></span>
    @endif
</div>
