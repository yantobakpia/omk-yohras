<x-layout.base title="Pengumuman" description="Pengumuman resmi Orang Muda Katolik.">
    <x-ui.page-header eyebrow="Informasi resmi" title="Pengumuman" description="Informasi resmi mengenai kegiatan, pendaftaran, dan hal penting lainnya." />

    <section class="mx-auto max-w-4xl px-5 py-12 lg:py-16">
        <x-ui.site-search :action="route('pengumuman.index')" :value="$search" scope="Pengumuman" placeholder="Cari judul pengumuman..." />

        @if ($search !== '')
            <div class="mt-4 flex items-center gap-3 text-sm text-ink-soft">
                <span>Hasil untuk "<strong class="text-heading">{{ $search }}</strong>"</span>
                <a href="{{ route('pengumuman.index') }}" class="underline decoration-gold underline-offset-4">Hapus pencarian</a>
            </div>
        @endif

        @if ($announcements->isEmpty())
            <x-ui.empty-state class="mt-10" title="Belum ada pengumuman" description="Pengumuman aktif akan tampil di sini." />
        @else
            <div class="mt-10 space-y-4">
                @foreach ($announcements as $announcement)
                    <article id="pengumuman-{{ $announcement->getKey() }}" class="rounded-card border border-line bg-white p-6 {{ $announcement->is_pinned ? 'border-l-2 border-l-gold' : '' }}">
                        <div class="flex flex-wrap items-center gap-3">
                            <x-ui.status-badge :state="$announcement->priority->label()" :color="$announcement->priority->color()" />
                            @if ($announcement->is_pinned)
                                <span class="text-[0.7rem] font-semibold uppercase tracking-wide text-gold">Disematkan</span>
                            @endif
                            <span class="text-xs text-ink-soft/70">{{ $announcement->published_at?->translatedFormat('d F Y') }}</span>
                        </div>
                        <h2 class="mt-3 font-display text-xl font-semibold text-heading">{{ $announcement->title }}</h2>
                        <div class="prose-omk mt-3 max-w-none text-sm">
                            {!! $announcement->content !!}
                        </div>
                        @if ($announcement->poster)
                            <figure class="mt-4">
                                <a href="{{ Storage::disk('public')->url($announcement->poster) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-card border border-line">
                                    <img src="{{ Storage::disk('public')->url($announcement->poster) }}" alt="Poster {{ $announcement->title }}" class="h-auto w-full object-cover" loading="lazy" decoding="async">
                                </a>
                            </figure>
                        @endif
                        @if ($announcement->expires_at)
                            <p class="mt-3 text-xs text-ink-soft/70">Berlaku hingga {{ $announcement->expires_at->translatedFormat('d F Y') }}</p>
                        @endif
                    </article>
                @endforeach
            </div>

            {{ $announcements->links('vendor.pagination.omk') }}
        @endif
    </section>
</x-layout.base>
