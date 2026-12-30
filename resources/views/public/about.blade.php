@php
    use App\Models\Setting;

    $address = $settings['address'] ?? null;
    $phone = $settings['phone'] ?? null;
    $email = $settings['email'] ?? null;
    $waNumber = \App\Support\Whatsapp::normalize($phone);
    $waLink = $waNumber ? \App\Support\Whatsapp::link($waNumber) : null;
@endphp

<x-layout.base title="Tentang Kami" :description="\Illuminate\Support\Str::limit((string) ($settings['description'] ?? 'Profil Orang Muda Katolik.'), 150)">
    <x-ui.page-header eyebrow="Profil komunitas" title="Tentang Kami" :description="$settings['tagline'] ?? null" />

    <section class="mx-auto max-w-4xl px-5 py-12 lg:py-16">
        @if (! empty($settings['description']))
            <div class="prose-omk max-w-none text-base">
                {!! nl2br(e($settings['description'])) !!}
            </div>
        @else
            <x-ui.empty-state title="Profil belum diisi" description="Pengurus dapat melengkapi profil komunitas melalui panel admin." />
        @endif

        @if ($address || $phone || $email)
            <dl class="mt-10 grid gap-6 rounded-card border border-line bg-white p-6 sm:grid-cols-2">
                @if ($address)
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-sage">Sekretariat</dt>
                        <dd class="mt-1 text-sm leading-relaxed text-ink">{{ $address }}</dd>
                    </div>
                @endif
                @if ($phone)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-sage">Telepon / WhatsApp</dt>
                        <dd class="mt-1 text-sm text-ink">
                            @if ($waLink)
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="text-forest hover:underline">{{ $phone }}</a>
                            @else
                                {{ $phone }}
                            @endif
                        </dd>
                    </div>
                @endif
                @if ($email)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-sage">Email</dt>
                        <dd class="mt-1 text-sm text-ink"><a href="mailto:{{ $email }}" class="text-forest hover:underline">{{ $email }}</a></dd>
                    </div>
                @endif
            </dl>
        @endif

        @if (! empty($settings['instagram_url']) || ! empty($settings['youtube_url']))
            <div class="mt-6 flex flex-wrap gap-3 text-sm font-semibold">
                @if (! empty($settings['instagram_url']))
                    <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="rounded border border-forest/30 px-4 py-2 text-forest hover:border-forest hover:bg-white">Instagram</a>
                @endif
                @if (! empty($settings['youtube_url']))
                    <a href="{{ $settings['youtube_url'] }}" target="_blank" rel="noopener noreferrer" class="rounded border border-forest/30 px-4 py-2 text-forest hover:border-forest hover:bg-white">YouTube</a>
                @endif
            </div>
        @endif
    </section>
</x-layout.base>
