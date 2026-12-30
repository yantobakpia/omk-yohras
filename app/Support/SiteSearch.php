<?php

namespace App\Support;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\News;
use Illuminate\Support\Collection;

/**
 * Pencarian lintas konten dengan toleransi salah ketik sederhana.
 *
 * MySQL/MariaDB memakai FULLTEXT bila tersedia; bila tidak, atau bila hasil
 * FULLTEXT kosong, dipakai pencocokan LIKE + kemiripan Levenshtein.
 */
class SiteSearch
{
    private const MIN_LENGTH = 2;

    /**
     * @param  string|null  $scope  Batasi ke satu tipe: berita|agenda|pengumuman|dokumentasi
     * @return array<int, array{label: string, items: array<int, array<string, mixed>>}>
     */
    public function suggest(string $query, int $perGroup = 4, ?string $scope = null): array
    {
        $term = $this->normalize($query);

        if (mb_strlen($term) < self::MIN_LENGTH) {
            return [];
        }

        $groups = [
            'Berita' => [
                'label' => 'Berita',
                'items' => $this->rank($term, $this->newsCorpus(), $perGroup, fn (News $news): array => [
                    'title' => $news->title,
                    'meta' => $news->published_at?->translatedFormat('d F Y'),
                    'excerpt' => strip_tags((string) ($news->excerpt ?? $news->title)),
                    'url' => route('berita.show', $news->slug),
                ])->all(),
            ],
            'Agenda' => [
                'label' => 'Agenda',
                'items' => $this->rank($term, $this->eventCorpus(), $perGroup, fn (Event $event): array => [
                    'title' => $event->title,
                    'meta' => $event->start_at->translatedFormat('d F Y').' · '.$event->location,
                    'excerpt' => strip_tags((string) $event->description),
                    'url' => route('agenda.show', $event->slug),
                ])->all(),
            ],
            'Pengumuman' => [
                'label' => 'Pengumuman',
                'items' => $this->rank($term, $this->announcementCorpus(), $perGroup, fn (Announcement $item): array => [
                    'title' => $item->title,
                    'meta' => $item->published_at?->translatedFormat('d F Y'),
                    'excerpt' => strip_tags((string) $item->content),
                    'url' => route('pengumuman.index').'#pengumuman-'.$item->getKey(),
                ])->all(),
            ],
            'Dokumentasi' => [
                'label' => 'Dokumentasi',
                'items' => $this->rank($term, $this->galleryCorpus(), $perGroup, fn (Gallery $gallery): array => [
                    'title' => $gallery->title,
                    'meta' => $gallery->event_date?->translatedFormat('d F Y'),
                    'excerpt' => strip_tags((string) $gallery->description),
                    'url' => route('dokumentasi.index'),
                ])->all(),
            ],
        ];

        if ($scope !== null) {
            $groups = array_filter($groups, fn (string $label): bool => mb_strtolower($label) === mb_strtolower($scope), ARRAY_FILTER_USE_KEY);
        }

        return array_values(array_filter($groups, fn (array $group): bool => $group['items'] !== []));
    }

    /**
     * @param  Collection<int, array{key: mixed, text: string, model: mixed}>  $corpus
     * @return Collection<int, array<string, mixed>>
     */
    private function rank(string $term, Collection $corpus, int $limit, callable $mapper): Collection
    {
        $scored = $corpus
            ->map(function (array $row) use ($term): array {
                $row['score'] = $this->score($term, $row['text']);

                return $row;
            })
            ->filter(fn (array $row): bool => $row['score'] > 0);

        if ($scored->isEmpty()) {
            return collect();
        }

        return $scored
            ->sortByDesc('score')
            ->take($limit)
            ->map(fn (array $row): array => $mapper($row['model']))
            ->values();
    }

    private function score(string $term, string $text): int
    {
        $haystack = $this->normalize($text);

        if ($haystack === '') {
            return 0;
        }

        if (str_contains($haystack, $term)) {
            return 1000 - max(0, mb_strpos($haystack, $term));
        }

        $best = 0;

        foreach (preg_split('/\s+/', $haystack) ?: [] as $word) {
            if ($word === '') {
                continue;
            }

            $distance = levenshtein($term, $word);
            $allowed = mb_strlen($term) >= 8 ? 3 : (mb_strlen($term) >= 5 ? 2 : 1);

            if ($distance <= $allowed) {
                $best = max($best, 100 - ($distance * 20));
            }
        }

        foreach (preg_split('/\s+/', $haystack) ?: [] as $word) {
            if ($word === '') {
                continue;
            }

            if (str_starts_with($word, $term) || str_contains($word, $term)) {
                $best = max($best, 60);
            }
        }

        return $best;
    }

    /**
     * @return Collection<int, array{key: mixed, text: string, model: mixed}>
     */
    private function newsCorpus(): Collection
    {
        return News::query()
            ->published()
            ->latest('published_at')
            ->limit(150)
            ->get(['id', 'title', 'slug', 'excerpt', 'published_at'])
            ->map(fn (News $news): array => [
                'key' => $news->getKey(),
                'text' => $news->title.' '.$news->excerpt,
                'model' => $news,
            ]);
    }

    /**
     * @return Collection<int, array{key: mixed, text: string, model: mixed}>
     */
    private function eventCorpus(): Collection
    {
        return Event::query()
            ->orderByDesc('start_at')
            ->limit(150)
            ->get(['id', 'title', 'slug', 'description', 'location', 'start_at'])
            ->map(fn (Event $event): array => [
                'key' => $event->getKey(),
                'text' => $event->title.' '.$event->location.' '.$event->description,
                'model' => $event,
            ]);
    }

    /**
     * @return Collection<int, array{key: mixed, text: string, model: mixed}>
     */
    private function announcementCorpus(): Collection
    {
        return Announcement::query()
            ->active()
            ->latest('published_at')
            ->limit(150)
            ->get(['id', 'title', 'content', 'published_at'])
            ->map(fn (Announcement $item): array => [
                'key' => $item->getKey(),
                'text' => $item->title.' '.strip_tags((string) $item->content),
                'model' => $item,
            ]);
    }

    /**
     * @return Collection<int, array{key: mixed, text: string, model: mixed}>
     */
    private function galleryCorpus(): Collection
    {
        return Gallery::query()
            ->published()
            ->latest('event_date')
            ->limit(150)
            ->get(['id', 'title', 'description', 'event_date'])
            ->map(fn (Gallery $gallery): array => [
                'key' => $gallery->getKey(),
                'text' => $gallery->title.' '.strip_tags((string) $gallery->description),
                'model' => $gallery,
            ]);
    }

    private function normalize(string $value): string
    {
        return trim((string) preg_replace('/\s+/', ' ', mb_strtolower(strip_tags($value))));
    }
}
