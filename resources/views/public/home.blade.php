@php
    use App\Models\Setting;

    $omkName = Setting::get('omk_name', 'Orang Muda Katolik');
    $tagline = Setting::get('tagline') ?: 'Bertumbuh dalam iman, berkarya dalam persaudaraan.';
    $description = Setting::get('description');
    $heroImage = Setting::imageUrl('hero_image');
    $hero = Setting::heroOverlay();
@endphp

<x-layout.base :description="$description">
    <section class="relative overflow-hidden border-b border-line {{ $heroImage ? 'bg-heading' : 'bg-ivory' }}"
             @if ($heroImage) style="--hero-photo-opacity: {{ $hero['opacity'] / 100 }}; --hero-smoke: {{ $hero['smoke'] / 100 }};" @endif>
        @if ($heroImage)
            <img src="{{ $heroImage }}"
                 alt=""
                 aria-hidden="true"
                 class="absolute inset-0 h-full w-full object-cover opacity-50"
                 style="opacity: var(--hero-photo-opacity)">
            <div class="absolute inset-0 bg-gradient-to-r from-black via-black/70 to-black/20" style="opacity: var(--hero-smoke)"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black via-slate-900/60 to-slate-800/25" style="opacity: var(--hero-smoke)"></div>
            <div class="absolute -left-24 top-1/3 h-72 w-72 rounded-full bg-slate-400/20 blur-3xl"></div>
            <div class="absolute -right-16 bottom-0 h-80 w-80 rounded-full bg-slate-500/15 blur-3xl"></div>
        @endif
        <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-5 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:px-8 lg:py-24">
            <div class="{{ $heroImage ? 'drop-shadow-[0_2px_18px_rgba(0,0,0,0.85)]' : '' }}">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] {{ $heroImage ? 'text-hero-parish' : '' }}" @unless ($heroImage) style="color: var(--color-hero-parish)" @endunless>{{ Setting::get('parish_name', 'Paroki') }}</p>
                <h1 class="mt-4 max-w-xl font-display text-4xl font-semibold leading-[1.1] {{ $heroImage ? 'text-hero-name' : 'text-heading' }}" @unless ($heroImage) style="color: var(--color-hero-name)" @endunless>
                    {{ $omkName }}
                </h1>
                <p class="mt-5 max-w-xl font-display text-xl leading-relaxed {{ $heroImage ? 'text-hero-tagline' : 'text-forest/90' }}" @unless ($heroImage) style="color: var(--color-hero-tagline)" @endunless>
                    {{ $tagline }}
                </p>
                @if ($description)
                    <p class="mt-4 max-w-xl text-base leading-relaxed {{ $heroImage ? 'text-hero-description' : 'text-ink-soft' }}" @unless ($heroImage) style="color: var(--color-hero-description)" @endunless>{{ $description }}</p>
                @endif

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('agenda.index') }}" class="rounded bg-forest px-5 py-3 text-sm font-semibold text-ivory-contrast transition-colors hover:bg-heading">
                        Lihat agenda terdekat
                    </a>
                    <a href="{{ route('public.evaluation') }}" class="rounded border px-5 py-3 text-sm font-semibold transition-colors {{ $heroImage ? 'border-white/40 bg-white/10 text-white backdrop-blur hover:border-white hover:bg-white/20' : 'border-forest/30 text-forest hover:border-forest hover:bg-white' }}">
                        Sampaikan masukan
                    </a>
                </div>
            </div>

            <div class="relative">
                <div class="rounded-card border border-line bg-white p-6 shadow-[0_24px_48px_-40px_rgba(32,40,32,0.6)]">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sage">Agenda terdekat</p>
                    <ul class="mt-4 divide-y divide-line">
                        @forelse ($upcomingEvents as $event)
                            <li class="flex items-start gap-4 py-4 first:pt-0 last:pb-0">
                                <x-ui.date-block :date="$event->start_at" />
                                <div class="min-w-0">
                                    <a href="{{ route('agenda.show', $event->slug) }}" class="font-display text-base font-semibold leading-snug text-heading hover:underline hover:decoration-gold hover:underline-offset-4">
                                        {{ $event->title }}
                                    </a>
                                    <p class="mt-1 text-xs text-ink-soft">
                                        {{ $event->start_at->translatedFormat('l, d F Y') }} · {{ $event->start_at->format('H.i') }} WIB
                                    </p>
                                    <p class="text-xs text-ink-soft/80">{{ $event->location }}</p>
                                </div>
                            </li>
                        @empty
                            <li class="py-4 text-sm text-ink-soft">Belum ada agenda mendatang yang dijadwalkan.</li>
                        @endforelse
                    </ul>
                    <a href="{{ route('agenda.index') }}" class="mt-5 inline-flex text-sm font-semibold text-forest hover:underline">Semua agenda</a>
                </div>
            </div>
        </div>
    </section>

    @if ($pinnedAnnouncements->isNotEmpty())
        <section class="border-b border-line bg-white">
            <div class="mx-auto max-w-6xl px-5 py-8 lg:px-8">
                <div class="flex flex-col gap-4">
                    @foreach ($pinnedAnnouncements as $announcement)
                        <div class="flex flex-col gap-2 border-l-2 border-gold pl-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-gold">{{ $announcement->priority->label() }}</p>
                                <a href="{{ route('pengumuman.index') }}" class="font-display text-lg font-semibold text-heading hover:underline hover:decoration-gold hover:underline-offset-4">
                                    {{ $announcement->title }}
                                </a>
                            </div>
                            <span class="shrink-0 text-xs text-ink-soft/70">{{ $announcement->published_at?->translatedFormat('d F Y') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-6xl px-5 py-16 lg:px-8 lg:py-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-gold">Kabar komunitas</p>
                <h2 class="mt-2 font-display text-3xl font-semibold text-heading">Berita terbaru</h2>
            </div>
            <a href="{{ route('berita.index') }}" class="text-sm font-semibold text-forest hover:underline">Semua berita</a>
        </div>

        @if ($latestNews->isEmpty())
            <x-ui.empty-state class="mt-8" title="Belum ada berita terbit" description="Berita komunitas akan tampil di sini setelah pengurus menerbitkannya." />
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($latestNews as $item)
                    <x-ui.content-card
                        :title="$item->title"
                        :href="route('berita.show', $item->slug)"
                        :image="$item->cover_image ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->cover_image) : null"
                        :excerpt="$item->excerpt"
                        :meta="$item->published_at?->translatedFormat('d M Y')"
                        :date="$item->author_display ?: 'Pengurus OMK'"
                    />
                @endforeach
            </div>
        @endif
    </section>

    <section class="border-y border-line bg-ivory-deep">
        <div class="mx-auto max-w-6xl px-5 py-16 lg:px-8 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-gold">Jejak kegiatan</p>
                    <h2 class="mt-2 font-display text-3xl font-semibold text-heading">Dokumentasi terbaru</h2>
                </div>
                <a href="{{ route('dokumentasi.index') }}" class="text-sm font-semibold text-forest hover:underline">Semua album</a>
            </div>

            @if ($galleries->isEmpty())
                <x-ui.empty-state class="mt-8" title="Belum ada album dokumentasi" description="Album foto kegiatan akan tampil di sini setelah diunggah pengurus." />
            @else
                <div class="mt-8 grid gap-6 sm:grid-cols-3">
                    @foreach ($galleries as $gallery)
                        <a href="{{ route('dokumentasi.index') }}" class="group overflow-hidden rounded-card border border-line bg-white">
                            <span class="block aspect-[4/3] overflow-hidden bg-ivory">
                                @if ($gallery->cover_image)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($gallery->cover_image) }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
                                @endif
                            </span>
                            <span class="block p-4">
                                <span class="block font-display text-base font-semibold text-heading">{{ $gallery->title }}</span>
                                <span class="mt-1 block text-xs text-ink-soft">{{ $gallery->event_date?->translatedFormat('d F Y') }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-5 py-16 lg:px-8 lg:py-20">
        <div class="grid gap-8 rounded-card border border-line bg-white p-8 lg:grid-cols-[1.2fr_0.8fr] lg:p-12">
            <div>
                <h2 class="font-display text-2xl font-semibold text-heading">Punya saran untuk komunitas?</h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-ink-soft">
                    Kanal evaluasi terbuka bagi siapa pun. Sampaikan saran, kritik, atau masukan mengenai kegiatan,
                    pelayanan, dan kepengurusan OMK. Anda dapat mengirim secara anonim.
                </p>
            </div>
            <div class="flex items-end lg:justify-end">
                <a href="{{ route('public.evaluation') }}" class="rounded bg-forest px-5 py-3 text-sm font-semibold text-ivory-contrast transition-colors hover:bg-heading">
                    Buka formulir evaluasi
                </a>
            </div>
        </div>
    </section>
</x-layout.base>
