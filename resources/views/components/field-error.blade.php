@props([
    'message' => null,
])

@if($message)
    <p {{ $attributes->merge(['class' => 'mt-1 text-[11px] font-semibold text-rose-700']) }}>
        {{ $message }}
    </p>
@endif
