@props(['reveal'])
@if (! empty($reveal))
    @once('tutor-chest-reveal-styles')
        <style>
            .tutor-chest-reveal {
                border-radius: 14px;
                padding: 0.85rem 1.1rem;
                margin-bottom: 1rem;
                background: #fff;
                border: 1px solid var(--border, #f3f4f6);
                box-shadow: 0 4px 20px rgba(26, 86, 219, 0.08);
                animation: tutor-chest-reveal-in 0.42s ease-out both;
            }
            .tutor-chest-reveal .reveal-headline {
                font-size: 1rem;
                font-weight: 800;
                color: var(--blue, #1a56db);
                letter-spacing: -0.02em;
                margin: 0 0 2px;
            }
            .tutor-chest-reveal .reveal-sub {
                font-size: 13px;
                color: var(--muted, #64748b);
                margin: 0;
            }
            .tutor-chest-reveal .reveal-glow {
                display: inline-block;
                animation: tutor-chest-reveal-glow 0.45s ease-out both;
            }
            @keyframes tutor-chest-reveal-in {
                from {
                    opacity: 0;
                    transform: scale(0.97) translateY(6px);
                }
                to {
                    opacity: 1;
                    transform: scale(1) translateY(0);
                }
            }
            @keyframes tutor-chest-reveal-glow {
                0% {
                    filter: drop-shadow(0 0 0 rgba(26, 86, 219, 0));
                }
                40% {
                    filter: drop-shadow(0 0 10px rgba(37, 99, 235, 0.35));
                }
                100% {
                    filter: drop-shadow(0 0 4px rgba(26, 86, 219, 0.12));
                }
            }
        </style>
    @endonce
    <div class="tutor-chest-reveal" role="status" aria-live="polite">
        <div class="reveal-glow">
            <p class="reveal-headline mb-0">{{ $reveal['headline'] ?? 'Reward earned' }}</p>
            @if (! empty($reveal['subline']))
                <p class="reveal-sub">{{ $reveal['subline'] }}</p>
            @endif
        </div>
    </div>
@endif
