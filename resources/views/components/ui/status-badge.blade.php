@props([
    'state',
    'color' => null,
])

@php
    $palette = [
        'danger' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-900',
        'info' => 'border-sky-200 bg-sky-50 text-sky-900',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
        'gray' => 'border-line bg-ivory-deep text-ink-soft',
    ];

    $class = $palette[$color ?? 'gray'] ?? $palette['gray'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border px-2.5 py-1 text-[0.7rem] font-semibold uppercase tracking-wide {$class}"]) }}>
    {{ $state }}
</span>
