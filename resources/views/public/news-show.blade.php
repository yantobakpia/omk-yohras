@php
    $coverUrl = $article->cover_image ? \Illuminate\Support\Facades\Storage::disk('public')->url($article->cover_image) : null;
    $published = $article->published_at?->translatedFormat('d F Y');
@endphp

<x-layout.base
    :title="$article->title"
    :description="$article->excerpt"
    :image="$coverUrl"
    type="article"
>
    @push('head')
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'NewsArticle',
                'headline' => $article->title,
                'datePublished' => $article->published_at?->toAtomString(),
                'dateModified' => $article->updated_at?->toAtomString(),
                'author' => ['@type' => 'Organization', 'name' => $article->author_display ?: 'Pengurus OMK'],
                'image' => $coverUrl ? [$coverUrl] : null,
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endpush

    <article>
        <header class="border-b border-line bg-ivory-deep">
            <div class="mx-auto max-w-3xl px-5 py-12 lg:py-16">
                <a href="{{ route('berita.index') }}" class="text-xs font-semibold uppercase tracking-[0.18em] text-gold hover:underline">&larr; Berita</a>
                <h1 class="mt-4 font-display text-3xl font-semibold leading-tight text-heading sm:text-4xl">{{ $article->title }}</h1>
                <p class="mt-4 text-sm text-ink-soft">
                    {{ $published }}
                    <span aria-hidden="true">·</span>
                    {{ $article->author_display ?: ($article->author?->name ?? 'Pengurus OMK') }}
                </p>
            </div>
        </header>

        <div class="mx-auto max-w-3xl px-5 py-10 lg:py-14">
            @if ($coverUrl)
                <figure class="mb-10">
                    <img src="{{ $coverUrl }}" alt="{{ $article->cover_caption ?: $article->title }}" class="w-full rounded-card border border-line object-cover">
                    @if ($article->cover_caption)
                        <figcaption class="mt-3 text-xs text-ink-soft/80">{{ $article->cover_caption }}</figcaption>
                    @endif
                </figure>
            @endif

            @if ($article->excerpt)
                <p class="mb-8 border-l-2 border-gold pl-5 font-display text-lg leading-relaxed text-forest/90">{{ $article->excerpt }}</p>
            @endif

            <div class="prose-omk max-w-none text-base">
                {!! $article->content !!}
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-line bg-white">
            <div class="mx-auto max-w-6xl px-5 py-14 lg:px-8">
                <h2 class="font-display text-2xl font-semibold text-heading">Berita lainnya</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-3">
                    @foreach ($related as $item)
                        <x-ui.content-card
                            :title="$item->title"
                            :href="route('berita.show', $item->slug)"
                            :image="$item->cover_image ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->cover_image) : null"
                            :excerpt="$item->excerpt"
                            :meta="$item->published_at?->translatedFormat('d M Y')"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layout.base>
