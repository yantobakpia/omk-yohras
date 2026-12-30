<x-layout.base title="Dokumentasi" description="Album foto dan tautan dokumentasi kegiatan Orang Muda Katolik.">
    <x-ui.page-header eyebrow="Jejak kegiatan" title="Dokumentasi" description="Album foto dan rekaman kegiatan komunitas, tersimpan dalam arsip Google Drive." />

    <section class="mx-auto max-w-6xl px-5 py-12 lg:px-8 lg:py-16">
        <x-ui.site-search :action="route('dokumentasi.index')" :value="$search" scope="Dokumentasi" placeholder="Cari album dokumentasi..." />

        @if ($search !== '')
            <div class="mt-4 flex items-center gap-3 text-sm text-ink-soft">
                <span>Hasil untuk "<strong class="text-heading">{{ $search }}</strong>"</span>
                <a href="{{ route('dokumentasi.index') }}" class="underline decoration-gold underline-offset-4">Hapus pencarian</a>
            </div>
        @endif

        @if ($galleries->isEmpty())
            <x-ui.empty-state class="mt-10" title="Belum ada album" description="Album dokumentasi akan tampil di sini setelah pengurus mengunggahnya." />
        @else
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $gallery)
                    <article class="group overflow-hidden rounded-card border border-line bg-white">
                        <div class="aspect-[4/3] overflow-hidden bg-ivory-deep">
                            @if ($gallery->cover_image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($gallery->cover_image) }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
                            @endif
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-gold">{{ $gallery->event_date?->translatedFormat('d M Y') }}</p>
                            <h2 class="mt-2 font-display text-lg font-semibold text-heading">{{ $gallery->title }}</h2>
                            @if ($gallery->description)
                                <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ \Illuminate\Support\Str::limit(strip_tags($gallery->description), 140) }}</p>
                            @endif
                            @if ($gallery->google_drive_url)
                                <a href="{{ $gallery->google_drive_url }}" target="_blank" rel="noopener noreferrer"
                                   class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-forest hover:underline">
                                    Buka album
                                    <span class="sr-only">(terbuka di tab baru)</span>
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8"/></svg>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            {{ $galleries->links('vendor.pagination.omk') }}
        @endif
    </section>
</x-layout.base>
