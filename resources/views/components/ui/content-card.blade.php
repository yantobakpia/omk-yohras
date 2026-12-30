@props([
    'title',
    'href' => null,
    'image' => null,
    'excerpt' => null,
    'meta' => null,
    'date' => null,
])

<article class="group flex flex-col overflow-hidden rounded-card border border-line bg-white transition-shadow hover:shadow-[0_1px_0_0_var(--color-line),0_16px_32px_-24px_rgba(32,40,32,0.45)]">
    @if ($image)
        <a href="{{ $href }}" class="block aspect-[16/9] overflow-hidden bg-ivory-deep">
            <img src="{{ $image }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.02]">
        </a>
    @endif

    <div class="flex flex-1 flex-col gap-3 p-5">
        @if ($meta)
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-gold">{{ $meta }}</p>
        @endif

        <h2 class="font-display text-xl font-semibold leading-snug text-heading">
            <a href="{{ $href }}" class="hover:underline hover:decoration-gold hover:underline-offset-4">{{ $title }}</a>
        </h2>

        @if ($excerpt)
            <p class="text-sm leading-relaxed text-ink-soft">{{ \Illuminate\Support\Str::limit(strip_tags($excerpt), 150) }}</p>
        @endif

        <div class="mt-auto flex items-center justify-between pt-2 text-xs text-ink-soft/70">
            <span>{{ $date }}</span>
            <a href="{{ $href }}" class="font-semibold text-forest hover:text-heading">Selengkapnya</a>
        </div>
    </div>
</article>
