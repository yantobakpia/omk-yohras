@props([
    'title' => 'Belum ada data',
    'description' => 'Data akan tampil di sini setelah pengurus menambahkannya.',
])

<div {{ $attributes->merge(['class' => 'rounded-card border border-dashed border-line bg-white/60 px-6 py-14 text-center']) }}>
    <svg class="mx-auto h-8 w-8 text-sage" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10"/>
    </svg>
    <p class="mt-4 font-display text-lg font-semibold text-heading">{{ $title }}</p>
    <p class="mx-auto mt-2 max-w-md text-sm text-ink-soft">{{ $description }}</p>
    {{ $slot ?? '' }}
</div>
