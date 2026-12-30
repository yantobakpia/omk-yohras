@php
    $monthLabel = $selectedMonth->translatedFormat('F Y');
    $prev = $selectedMonth->copy()->subMonth()->format('Y-m');
    $next = $selectedMonth->copy()->addMonth()->format('Y-m');
@endphp

<x-layout.base title="Agenda" description="Jadwal kegiatan Orang Muda Katolik: pertemuan, ibadah, dan aksi sosial.">
    <x-ui.page-header eyebrow="Jadwal komunitas" title="Agenda" description="Pertemuan, perayaan, dan kegiatan yang diselenggarakan komunitas orang muda Katolik.">
        <div class="mt-8 inline-flex rounded border border-line bg-white p-1 text-sm font-semibold">
            <a href="{{ route('agenda.index', ['tampilan' => 'daftar']) }}"
               class="rounded px-4 py-2 {{ $view === 'daftar' ? 'bg-forest text-ivory-contrast' : 'text-forest hover:bg-ivory-deep' }}">Daftar</a>
            <a href="{{ route('agenda.index', ['tampilan' => 'kalender', 'bulan' => $selectedMonth->format('Y-m')]) }}"
               class="rounded px-4 py-2 {{ $view === 'kalender' ? 'bg-forest text-ivory-contrast' : 'text-forest hover:bg-ivory-deep' }}">Kalender</a>
        </div>
    </x-ui.page-header>

    <section class="mx-auto max-w-6xl px-5 py-12 lg:px-8 lg:py-16">
        <x-ui.site-search :action="route('agenda.index')" :value="$search ?? ''" scope="Agenda" placeholder="Cari kegiatan atau lokasi..." />

        @if (($search ?? '') !== '')
            <div class="mt-4 flex items-center gap-3 text-sm text-ink-soft">
                <span>Hasil untuk "<strong class="text-heading">{{ $search }}</strong>"</span>
                <a href="{{ route('agenda.index') }}" class="underline decoration-gold underline-offset-4">Hapus pencarian</a>
            </div>
        @endif

        @if ($view === 'kalender')
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('agenda.index', ['tampilan' => 'kalender', 'bulan' => $prev]) }}" class="text-sm font-semibold text-forest hover:underline">&larr; Bulan sebelumnya</a>
                <h2 class="font-display text-2xl font-semibold capitalize text-heading">{{ $monthLabel }}</h2>
                <a href="{{ route('agenda.index', ['tampilan' => 'kalender', 'bulan' => $next]) }}" class="text-sm font-semibold text-forest hover:underline">Bulan berikutnya &rarr;</a>
            </div>

            <div class="mt-8 overflow-hidden rounded-card border border-line bg-white">
                <div class="grid grid-cols-7 border-b border-line bg-ivory-deep text-center text-[0.7rem] font-semibold uppercase tracking-[0.1em] text-sage">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayName)
                        <div class="px-1 py-2">{{ $dayName }}</div>
                    @endforeach
                </div>
                <div class="grid grid-cols-7">
                    @foreach ($calendarDays as $day)
                        <div class="min-h-24 border-b border-r border-line p-2 last:border-r-0 {{ $day['date']->month !== $selectedMonth->month ? 'bg-ivory/60' : '' }}">
                            <span class="text-xs font-semibold {{ $day['date']->isToday() ? 'inline-flex h-6 w-6 items-center justify-center rounded-full bg-forest text-ivory-contrast' : 'text-ink-soft' }}">
                                {{ $day['date']->format('j') }}
                            </span>
                            <div class="mt-1 space-y-1">
                                @foreach ($day['events'] as $event)
                                    <a href="{{ route('agenda.show', $event->slug) }}"
                                       class="block truncate rounded px-1 py-0.5 text-[0.7rem] font-medium {{ $event->is_cancelled ? 'bg-red-50 text-red-800 line-through' : 'bg-ivory-deep text-forest' }}"
                                       title="{{ $event->title }} · {{ $event->start_at->format('H.i') }}">
                                        {{ $event->start_at->format('H.i') }} {{ $event->title }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            @if ($events->isEmpty())
                <x-ui.empty-state title="Belum ada agenda mendatang" description="Jadwal kegiatan baru akan tampil di sini setelah pengurus menambahkannya." />
            @else
                <ul class="divide-y divide-line rounded-card border border-line bg-white">
                    @foreach ($events as $event)
                        @php($status = $event->statusValue($now))
                        <li class="flex flex-col gap-4 p-5 sm:flex-row sm:items-start">
                            <x-ui.date-block :date="$event->start_at" />
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-display text-lg font-semibold text-heading">
                                        <a href="{{ route('agenda.show', $event->slug) }}" class="hover:underline hover:decoration-gold hover:underline-offset-4">{{ $event->title }}</a>
                                    </h2>
                                    <x-ui.status-badge :state="$status['label']" :color="$status['color']" />
                                </div>
                                <p class="mt-1 text-sm text-ink-soft">
                                    {{ $event->start_at->translatedFormat('l, d F Y') }} · {{ $event->start_at->format('H.i') }}–{{ $event->end_at->format('H.i') }} WIB
                                </p>
                                <p class="text-sm text-ink-soft/80">{{ $event->location }}</p>
                            </div>
                            <a href="{{ route('agenda.show', $event->slug) }}" class="shrink-0 text-sm font-semibold text-forest hover:underline">Detail</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        @endif
    </section>
</x-layout.base>
