@props([
    'date',
    'label' => null,
])

@php
    $day = $date->format('d');
    $month = $date->translatedFormat('M');
    $year = $date->format('Y');
@endphp

<div {{ $attributes->merge(['class' => 'flex w-16 shrink-0 flex-col items-center rounded-card border border-line bg-white py-2 text-center']) }}>
    <span class="font-display text-2xl font-semibold leading-none text-forest">{{ $day }}</span>
    <span class="mt-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-sage">{{ $month }}</span>
    <span class="text-[0.65rem] text-ink-soft/70">{{ $year }}</span>
    @if ($label)
        <span class="mt-1 text-[0.6rem] uppercase tracking-wide text-gold">{{ $label }}</span>
    @endif
</div>
