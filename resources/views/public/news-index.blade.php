<x-layout.base title="Berita" description="Kabar terbaru kegiatan dan pelayanan Orang Muda Katolik.">
    <x-ui.page-header eyebrow="Kabar komunitas" title="Berita" description="Catatan kegiatan, refleksi, dan kabar terbaru dari komunitas orang muda Katolik." />

    <section class="mx-auto max-w-6xl px-5 py-12 lg:px-8 lg:py-16">
        <x-ui.site-search :action="route('berita.index')" :value="$search" scope="Berita" placeholder="Cari judul berita..." />

        @if ($search !== '')
            <div class="mt-4 flex items-center gap-3 text-sm text-ink-soft">
                <span>Hasil untuk "<strong class="text-heading">{{ $search }}</strong>"</span>
                <a href="{{ route('berita.index') }}" class="underline decoration-gold underline-offset-4">Hapus pencarian</a>
            </div>
        @endif

        @if ($news->isEmpty())
            <x-ui.empty-state class="mt-10" title="Berita tidak ditemukan" description="Belum ada berita yang sesuai dengan pencarian Anda." />
        @else
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($news as $item)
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

            {{ $news->links('vendor.pagination.omk') }}
        @endif
    </section>
</x-layout.base>
