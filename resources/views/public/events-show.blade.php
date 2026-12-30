@php
    $posterUrl = $event->poster ? \Illuminate\Support\Facades\Storage::disk('public')->url($event->poster) : null;
@endphp

<x-layout.base
    :title="$event->title"
    :description="\Illuminate\Support\Str::limit(strip_tags((string) $event->description), 150)"
    :image="$posterUrl"
    type="article"
>
    @push('head')
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Event',
                'name' => $event->title,
                'startDate' => $event->start_at->toAtomString(),
                'endDate' => $event->end_at->toAtomString(),
                'eventStatus' => $event->is_cancelled
                    ? 'https://schema.org/EventCancelled'
                    : 'https://schema.org/EventScheduled',
                'location' => ['@type' => 'Place', 'name' => $event->location],
                'description' => \Illuminate\Support\Str::limit(strip_tags((string) $event->description), 300),
                'image' => $posterUrl ? [$posterUrl] : null,
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endpush

    <section class="border-b border-line bg-ivory-deep">
        <div class="mx-auto max-w-4xl px-5 py-12 lg:py-16">
            <a href="{{ route('agenda.index') }}" class="text-xs font-semibold uppercase tracking-[0.18em] text-gold hover:underline">&larr; Agenda</a>
            <div class="mt-4 flex flex-wrap items-center gap-3">
                <x-ui.status-badge :state="$status['label']" :color="$status['color']" />
                <span class="text-xs uppercase tracking-[0.16em] text-sage">{{ $event->start_at->translatedFormat('F Y') }}</span>
            </div>
            <h1 class="mt-3 font-display text-3xl font-semibold leading-tight text-heading sm:text-4xl">{{ $event->title }}</h1>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-5 py-10 lg:py-14">
        <dl class="grid gap-4 rounded-card border border-line bg-white p-6 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-sage">Mulai</dt>
                <dd class="mt-1 text-sm text-ink">{{ $event->start_at->translatedFormat('l, d F Y') }} · {{ $event->start_at->format('H.i') }} WIB</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-sage">Selesai</dt>
                <dd class="mt-1 text-sm text-ink">{{ $event->end_at->translatedFormat('l, d F Y') }} · {{ $event->end_at->format('H.i') }} WIB</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-sage">Lokasi</dt>
                <dd class="mt-1 text-sm text-ink">{{ $event->location }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('agenda.ics', $event->slug) }}" class="rounded border border-forest/30 px-4 py-2.5 text-sm font-semibold text-forest transition-colors hover:border-forest hover:bg-white">
                Tambahkan ke kalender (.ics)
            </a>
            <a href="{{ route('public.evaluation', ['kegiatan' => $event->id]) }}" class="rounded bg-forest px-4 py-2.5 text-sm font-semibold text-ivory-contrast transition-colors hover:bg-heading">
                Beri masukan kegiatan ini
            </a>
        </div>

        @if ($posterUrl)
            <img src="{{ $posterUrl }}" alt="Poster {{ $event->title }}" class="mt-8 w-full rounded-card border border-line object-cover">
        @endif

        @if ($event->description)
            <div class="prose-omk mt-8 max-w-none text-base">
                {!! $event->description !!}
            </div>
        @endif
    </section>
</x-layout.base>
