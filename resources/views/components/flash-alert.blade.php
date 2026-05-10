@props([
    'variant' => 'info',
    'message' => null,
])

@php
    $palette = match ($variant) {
        'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'danger', 'error' => 'bg-rose-50 text-rose-700 border-rose-200',
        'warning' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
        'neutral' => 'bg-slate-50 text-slate-700 border-slate-200',
        default => 'bg-yellow-50 text-yellow-700 border-yellow-200',
    };
@endphp

@if($message)
    <div
        data-tu-flash
        data-tu-flash-timeout="3000"
        {{ $attributes->merge(['class' => "rounded-xl border px-3 py-2 text-xs font-semibold {$palette}"]) }}
    >
        {{ $message }}
    </div>
@endif
