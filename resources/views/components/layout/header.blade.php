@php
    use App\Models\Setting;

    $omkName = Setting::get('omk_name', 'Orang Muda Katolik');
    $logo = Setting::imageUrl('logo');

    $links = [
        ['label' => 'Beranda', 'route' => 'beranda', 'patterns' => ['beranda']],
        ['label' => 'Berita', 'route' => 'berita.index', 'patterns' => ['berita.*']],
        ['label' => 'Agenda', 'route' => 'agenda.index', 'patterns' => ['agenda.*']],
        ['label' => 'Pengumuman', 'route' => 'pengumuman.index', 'patterns' => ['pengumuman.*']],
        ['label' => 'Dokumentasi', 'route' => 'dokumentasi.index', 'patterns' => ['dokumentasi.*']],
        ['label' => 'Tentang', 'route' => 'tentang', 'patterns' => ['tentang']],
    ];

    $evaluationActive = request()->routeIs('public.evaluation*');
@endphp

<header x-data="{ open: false, scrolled: false }"
        x-init="scrolled = window.scrollY > 8"
        @scroll.window.passive="scrolled = window.scrollY > 8"
        @resize.window="if (window.innerWidth >= 1536) open = false"
        @keydown.escape.window="open = false"
        :class="scrolled ? 'bg-ivory/70 shadow-sm' : 'bg-ivory/95'"
        class="sticky top-0 z-40 border-b border-line/80 backdrop-blur transition-colors duration-300">
    <div class="mx-auto flex max-w-screen-2xl items-center justify-between gap-3 px-5 py-4 lg:gap-4 lg:px-8">
        <a href="{{ route('beranda') }}" class="flex min-w-0 items-center gap-3">
            @if ($logo)
                <img src="{{ $logo }}" alt="Logo {{ $omkName }}" class="h-10 w-10 rounded-full object-cover">
            @else
                <span class="flex h-10 w-10 items-center justify-center rounded-full border border-gold/60 font-display text-sm font-semibold text-forest" aria-hidden="true">OMK</span>
            @endif
            <span class="hidden min-w-0 leading-tight min-[380px]:block">
                <span class="block whitespace-normal break-words font-display text-lg font-semibold text-heading">{{ $omkName }}</span>
                <span class="block truncate text-xs uppercase tracking-[0.16em] text-sage">Komunitas Orang Muda Katolik</span>
            </span>
        </a>

        <nav class="hidden min-w-0 items-center gap-0.5 2xl:flex xl:gap-1" aria-label="Navigasi utama">
            @foreach ($links as $link)
                @php($active = request()->routeIs(...$link['patterns']))
                <a href="{{ route($link['route']) }}"
                   @if ($active) aria-current="page" @endif
                   class="relative whitespace-nowrap rounded px-2.5 py-2 text-sm font-medium transition-colors xl:px-3 {{ $active ? 'text-heading' : 'text-ink-soft hover:text-forest' }}">
                    {{ $link['label'] }}
                    @if ($active)
                        <span class="absolute inset-x-2.5 -bottom-0.5 h-0.5 rounded-full bg-gold xl:inset-x-3" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        <a href="{{ route('public.evaluation') }}"
           @if ($evaluationActive) aria-current="page" @endif
           class="hidden shrink-0 whitespace-nowrap rounded border px-3 py-2 text-sm font-semibold transition-colors 2xl:inline-flex xl:px-4 {{ $evaluationActive ? 'border-forest bg-forest text-ivory-contrast' : 'border-forest text-forest hover:bg-forest hover:text-ivory-contrast' }}">
            <span class="xl:hidden" aria-hidden="true">Masukan</span>
            <span class="hidden xl:inline">Sampaikan Masukan</span>
        </a>

        <button type="button"
                class="inline-flex items-center justify-center rounded border border-line p-2 text-forest 2xl:hidden"
                @click="open = !open"
                :aria-expanded="open.toString()"
                :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                aria-controls="menu-seluler">
            <span class="sr-only" x-text="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"></span>
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path x-show="!open" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                <path x-show="open" stroke-linecap="round" d="M6 6l12 12M18 6L6 18" x-cloak/>
            </svg>
        </button>
    </div>

    <div id="menu-seluler" x-show="open" x-cloak x-transition.opacity class="border-t border-line bg-ivory 2xl:hidden">
        <nav class="mx-auto flex max-w-6xl flex-col px-5 py-3" aria-label="Navigasi seluler">
            @foreach ($links as $link)
                @php($active = request()->routeIs(...$link['patterns']))
                <a href="{{ route($link['route']) }}"
                   @click="open = false"
                   @if ($active) aria-current="page" @endif
                   class="flex items-center justify-between border-b border-line/60 py-3 text-sm font-medium transition-colors {{ $active ? 'text-heading' : 'text-ink-soft hover:text-forest' }}">
                    {{ $link['label'] }}
                    @if ($active)
                        <span class="h-1.5 w-1.5 rounded-full bg-gold" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach
            <a href="{{ route('public.evaluation') }}"
               @click="open = false"
               @if ($evaluationActive) aria-current="page" @endif
               class="mt-4 rounded border px-4 py-2 text-center text-sm font-semibold {{ $evaluationActive ? 'border-forest bg-forest text-ivory-contrast' : 'border-forest text-forest' }}">
                Sampaikan Masukan
            </a>
        </nav>
    </div>
</header>
