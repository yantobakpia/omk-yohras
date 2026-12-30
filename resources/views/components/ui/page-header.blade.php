@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<section class="border-b border-line bg-ivory-deep">
    <div class="mx-auto max-w-6xl px-5 py-14 lg:px-8 lg:py-20">
        @if ($eyebrow)
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-gold">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-3 max-w-3xl font-display text-3xl font-semibold leading-tight text-heading sm:text-4xl lg:text-[2.75rem]">
            {{ $title }}
        </h1>
        @if ($description)
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-ink-soft">{{ $description }}</p>
        @endif
        {{ $slot ?? '' }}
    </div>
</section>
