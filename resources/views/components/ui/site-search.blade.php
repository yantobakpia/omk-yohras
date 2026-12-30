@props(['action' => null, 'value' => '', 'scope' => null, 'placeholder' => 'Cari berita, agenda, pengumuman...'])

@php
    $shortcuts = [
        ['label' => 'Beranda', 'url' => route('beranda'), 'hint' => 'Halaman utama'],
        ['label' => 'Berita', 'url' => route('berita.index'), 'hint' => 'Kabar komunitas'],
        ['label' => 'Agenda', 'url' => route('agenda.index'), 'hint' => 'Jadwal kegiatan'],
        ['label' => 'Kalender agenda', 'url' => route('agenda.index', ['tampilan' => 'kalender']), 'hint' => 'Tampilan bulanan'],
        ['label' => 'Pengumuman', 'url' => route('pengumuman.index'), 'hint' => 'Informasi resmi'],
        ['label' => 'Dokumentasi', 'url' => route('dokumentasi.index'), 'hint' => 'Album kegiatan'],
        ['label' => 'Tentang', 'url' => route('tentang'), 'hint' => 'Profil dan kontak'],
        ['label' => 'Sampaikan masukan', 'url' => route('public.evaluation'), 'hint' => 'Formulir evaluasi'],
    ];
@endphp

<div
    x-data="siteSearch({
        endpoint: @js(route('pencarian.suggest')),
        shortcuts: @js($shortcuts),
        action: @js($action),
        initial: @js((string) $value),
        scope: @js($scope),
    })"
    @keydown.window.ctrl.k.prevent="openPalette()"
    @keydown.window.meta.k.prevent="openPalette()"
    @keydown.window.slash.prevent="openPalette()"
    @click.outside="close()"
    class="relative w-full"
>
    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-soft/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
        <circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m16.5 16.5 4 4" />
    </svg>

    <input
        id="pencarian-situs"
        type="search"
        role="combobox"
        autocomplete="off"
        aria-autocomplete="list"
        aria-controls="pencarian-hasil"
        aria-label="Cari di situs"
        :aria-expanded="open.toString()"
        x-model="query"
        @input.debounce.180ms="refresh()"
        @keydown.arrow-down.prevent="move(1)"
        @keydown.arrow-up.prevent="move(-1)"
        @keydown.enter.prevent="choose()"
        @keydown.escape.prevent="close()"
        @focus="openPalette()"
        placeholder="{{ $placeholder }}"
        class="w-full rounded-full border border-line bg-white/90 py-2 pl-9 pr-16 text-sm text-ink placeholder:text-ink-soft/50 focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/15"
    >

    <kbd class="pointer-events-none absolute right-3 top-1/2 hidden -translate-y-1/2 items-center gap-1 rounded border border-line bg-ivory px-1.5 py-0.5 text-[0.65rem] font-medium text-ink-soft/60 sm:flex">
        Ctrl K
    </kbd>

    <div
        x-show="open"
        x-cloak
        x-transition.opacity.duration.150ms
        id="pencarian-hasil"
        role="listbox"
        aria-label="Saran pencarian"
        class="absolute left-0 right-0 top-full z-50 mt-2 max-h-[26rem] overflow-y-auto rounded-card border border-line bg-white p-2 text-sm shadow-[0_18px_40px_-24px_rgba(26,48,38,0.45)]"
    >
        <template x-if="query.trim().length === 0">
            <div>
                <template x-if="! scope">
                    <div>
                        <p class="px-3 pb-1 pt-2 text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-ink-soft/50">Langsung ke</p>
                        <ul>
                            <template x-for="(item, index) in shortcuts" :key="item.url">
                                <li>
                                    <a :href="item.url"
                                       class="flex items-baseline justify-between gap-3 rounded px-3 py-2 hover:bg-ivory"
                                       :class="active === index ? 'bg-ivory' : ''"
                                       @mouseenter="active = index">
                                        <span class="font-medium text-heading" x-text="item.label"></span>
                                        <span class="text-xs text-ink-soft/60" x-text="item.hint"></span>
                                    </a>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>
                <p x-show="scope" class="px-3 pb-1 pt-3 text-sm text-ink-soft/70">
                    Ketik kata kunci untuk mencari di halaman ini.
                </p>
                <p class="mt-2 border-t border-line/60 px-3 pb-1 pt-3 text-xs leading-relaxed text-ink-soft/60">
                    Tekan <kbd class="rounded border border-line px-1">Ctrl</kbd> + <kbd class="rounded border border-line px-1">K</kbd> kapan saja untuk membuka pencarian.
                    Salah ketik tidak masalah, kami tetap menebak maksud Anda.
                </p>
            </div>
        </template>

        <template x-if="query.trim().length > 0">
            <div>
                <p x-show="loading" class="px-3 py-2 text-xs text-ink-soft/60">Mencari...</p>

                <template x-for="group in groups" :key="group.label">
                    <div class="mb-1">
                        <p x-show="! scope" class="px-3 pb-1 pt-2 text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-ink-soft/50" x-text="group.label"></p>
                        <ul>
                            <template x-for="(item, index) in group.items" :key="item.url">
                                <li>
                                    <a :href="item.url"
                                       role="option"
                                       :aria-selected="(active === item.flatIndex).toString()"
                                       class="block rounded px-3 py-2 hover:bg-ivory"
                                       :class="active === item.flatIndex ? 'bg-ivory' : ''"
                                       @mouseenter="active = item.flatIndex">
                                        <span class="block font-medium text-heading" x-text="item.title"></span>
                                        <span class="block truncate text-xs text-ink-soft/60" x-text="item.meta || ''"></span>
                                    </a>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>

                <p x-show="! loading && groups.length === 0" class="px-3 py-6 text-center text-sm text-ink-soft/70">
                    Tidak ada hasil untuk "<span x-text="query"></span>".
                    <button type="button" @click="submit()" class="mt-1 block w-full font-medium text-forest underline decoration-gold underline-offset-4">Cari tetap</button>
                </p>

                <div x-show="groups.length > 0" class="mt-2 flex flex-wrap gap-3 border-t border-line/60 px-3 pb-1 pt-3 text-xs">
                    <template x-if="action">
                        <button type="button" @click="submit()" class="font-medium text-forest underline decoration-gold underline-offset-4">
                            Lihat semua hasil untuk "<span x-text="query.trim()"></span>"
                        </button>
                    </template>
                    <a :href="fallbackUrl" class="font-medium text-forest underline decoration-gold underline-offset-4">Semua berita</a>
                    <a href="{{ route('pengumuman.index') }}" class="font-medium text-forest underline decoration-gold underline-offset-4">Semua pengumuman</a>
                </div>
            </div>
        </template>
    </div>
</div>
