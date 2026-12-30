@php($selectedEvent = old('event_id', request('kegiatan')))
@php($anonymous = (bool) old('is_anonymous', false))

<x-layout.base title="Formulir Evaluasi" description="Sampaikan saran dan masukan Anda untuk komunitas Orang Muda Katolik.">
    <x-ui.page-header eyebrow="Kanal masukan" title="Formulir evaluasi dan saran"
        description="Masukan Anda membantu komunitas bertumbuh. Formulir ini terbuka untuk siapa pun dan dapat dikirim secara anonim." />

    <section class="mx-auto max-w-3xl px-5 py-12 lg:py-16">
        @if (session('evaluation_status'))
            <div role="status" class="mb-8 rounded-card border border-emerald-200 bg-emerald-50 p-5 text-sm text-emerald-900">
                {{ session('evaluation_status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-8 rounded-card border border-red-200 bg-red-50 p-5 text-sm text-red-900">
                <p class="font-semibold">Formulir belum dapat dikirim.</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('public.evaluation.store') }}" class="space-y-6 rounded-card border border-line bg-white p-6 lg:p-8">
            @csrf

            <div x-data="{ anonymous: {{ $anonymous ? 'true' : 'false' }} }" class="space-y-4">
                <label class="flex items-start gap-3">
                    <input type="checkbox" name="is_anonymous" value="1" x-model="anonymous" @checked($anonymous)
                           class="mt-1 h-4 w-4 rounded border-line text-forest focus:ring-forest">
                    <span>
                        <span class="block text-sm font-semibold text-heading">Kirim sebagai anonim</span>
                        <span class="block text-xs text-ink-soft">Nama tidak akan disimpan. Identitas Anda tetap tidak dicatat.</span>
                    </span>
                </label>

                <div x-show="!anonymous" x-cloak>
                    <label for="sender_name" class="block text-sm font-semibold text-heading">Nama (opsional)</label>
                    <input id="sender_name" type="text" name="sender_name" value="{{ old('sender_name') }}" maxlength="100"
                           x-bind:disabled="anonymous"
                           class="mt-1 w-full rounded border border-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-ink-soft/50">
                </div>
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-heading">Kategori <span class="text-red-700">*</span></label>
                <select id="category" name="category" required
                        class="mt-1 w-full rounded border border-line bg-white px-4 py-2.5 text-sm text-ink">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $value => $label)
                        <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="event_id" class="block text-sm font-semibold text-heading">Kegiatan terkait (opsional)</label>
                <select id="event_id" name="event_id"
                        class="mt-1 w-full rounded border border-line bg-white px-4 py-2.5 text-sm text-ink">
                    <option value="">Tidak terkait kegiatan tertentu</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" @selected((string) $selectedEvent === (string) $event->id)>
                            {{ $event->title }} — {{ $event->start_at->translatedFormat('d M Y') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <fieldset>
                <legend class="text-sm font-semibold text-heading">Penilaian (opsional)</legend>
                <div class="mt-2 flex flex-wrap gap-4">
                    @for ($rating = 1; $rating <= 5; $rating++)
                        <label class="flex items-center gap-2 text-sm text-ink">
                            <input type="radio" name="rating" value="{{ $rating }}" @checked((string) old('rating') === (string) $rating)
                                   class="h-4 w-4 border-line text-forest focus:ring-forest">
                            {{ $rating }}
                        </label>
                    @endfor
                </div>
                <p class="mt-1 text-xs text-ink-soft">1 = sangat kurang, 5 = sangat baik.</p>
            </fieldset>

            <div>
                <label for="message" class="block text-sm font-semibold text-heading">Masukan Anda <span class="text-red-700">*</span></label>
                <textarea id="message" name="message" rows="6" required minlength="10" maxlength="2000"
                          class="mt-1 w-full rounded border border-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-ink-soft/50"
                          placeholder="Tuliskan saran, kritik, atau masukan Anda (minimal 10 karakter).">{{ old('message') }}</textarea>
            </div>

            <div class="sr-only" aria-hidden="true">
                <label for="website">Jangan diisi</label>
                <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="flex flex-wrap items-center gap-4 border-t border-line pt-6">
                <button type="submit" class="rounded bg-forest px-5 py-3 text-sm font-semibold text-ivory-contrast transition-colors hover:bg-heading">
                    Kirim masukan
                </button>
                <p class="text-xs text-ink-soft">Dikirim melalui kanal aman dan hanya dibaca pengurus.</p>
            </div>
        </form>
    </section>
</x-layout.base>
