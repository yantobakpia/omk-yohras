@php
    use App\Models\Setting;

    $omkName = Setting::get('omk_name', 'Orang Muda Katolik');
    $parishName = Setting::get('parish_name');
    $address = Setting::get('address');
    $phone = Setting::get('phone');
    $email = Setting::get('email');
    $instagram = Setting::get('instagram_url');
    $youtube = Setting::get('youtube_url');

    $waNumber = \App\Support\Whatsapp::normalize($phone);
@endphp

<footer class="mt-24 border-t border-line bg-footer-bg text-footer-text/80">
    <div class="mx-auto grid max-w-6xl gap-10 px-5 py-14 lg:grid-cols-3 lg:px-8">
        <div>
            <p class="font-display text-xl font-semibold text-footer-text">{{ $omkName }}</p>
            @if ($parishName)
                <p class="mt-1 text-sm text-footer-text/70">{{ $parishName }}</p>
            @endif
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-footer-text/65">
                Ruang tumbuh bersama bagi orang muda Katolik: berdoa, berkarya, dan melayani.
            </p>
        </div>

        <div>
            <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-footer-accent">Tautan</h2>
            <ul class="mt-4 space-y-2 text-sm">
                <li>
                    <a class="hover:text-footer-text {{ request()->routeIs('berita.*') ? 'text-footer-accent font-medium' : '' }}"
                       @if (request()->routeIs('berita.*')) aria-current="page" @endif
                       href="{{ route('berita.index') }}">Berita</a>
                </li>
                <li>
                    <a class="hover:text-footer-text {{ request()->routeIs('agenda.*') ? 'text-footer-accent font-medium' : '' }}"
                       @if (request()->routeIs('agenda.*')) aria-current="page" @endif
                       href="{{ route('agenda.index') }}">Agenda</a>
                </li>
                <li>
                    <a class="hover:text-footer-text {{ request()->routeIs('pengumuman.*') ? 'text-footer-accent font-medium' : '' }}"
                       @if (request()->routeIs('pengumuman.*')) aria-current="page" @endif
                       href="{{ route('pengumuman.index') }}">Pengumuman</a>
                </li>
                <li>
                    <a class="hover:text-footer-text {{ request()->routeIs('dokumentasi.*') ? 'text-footer-accent font-medium' : '' }}"
                       @if (request()->routeIs('dokumentasi.*')) aria-current="page" @endif
                       href="{{ route('dokumentasi.index') }}">Dokumentasi</a>
                </li>
                <li>
                    <a class="hover:text-footer-text {{ request()->routeIs('tentang') ? 'text-footer-accent font-medium' : '' }}"
                       @if (request()->routeIs('tentang')) aria-current="page" @endif
                       href="{{ route('tentang') }}">Tentang</a>
                </li>
                <li>
                    <a class="hover:text-footer-text {{ request()->routeIs('public.evaluation*') ? 'text-footer-accent font-medium' : '' }}"
                       @if (request()->routeIs('public.evaluation*')) aria-current="page" @endif
                       href="{{ route('public.evaluation') }}">Evaluasi dan Masukan</a>
                </li>
            </ul>
        </div>

        <div>
            <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-footer-accent">Kontak</h2>
            <ul class="mt-4 space-y-2 text-sm">
                @if ($address)
                    <li class="text-footer-text/70">{{ $address }}</li>
                @endif
                @if ($phone)
                    <li>
                        <a class="hover:text-footer-text" href="{{ $waNumber ? \App\Support\Whatsapp::link($waNumber) : 'tel:'.$phone }}" @if ($waNumber) target="_blank" rel="noopener" @endif>{{ $phone }}</a>
                    </li>
                @endif
                @if ($email)
                    <li><a class="hover:text-footer-text" href="mailto:{{ $email }}">{{ $email }}</a></li>
                @endif
                @if ($instagram)
                    <li><a class="hover:text-footer-text" href="{{ $instagram }}" target="_blank" rel="noopener">Instagram</a></li>
                @endif
                @if ($youtube)
                    <li><a class="hover:text-footer-text" href="{{ $youtube }}" target="_blank" rel="noopener">YouTube</a></li>
                @endif
            </ul>
        </div>
    </div>

    <div class="border-t border-ivory/15">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-5 py-6 text-xs text-footer-text/50 sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <p>&copy; {{ now()->year }} {{ $omkName }}. Seluruh hak cipta dilindungi.</p>
            <p>Dikelola oleh pengurus OMK melalui panel administrasi.</p>
        </div>
    </div>
</footer>
