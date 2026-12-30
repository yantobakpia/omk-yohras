<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\News;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('beranda'), 'priority' => '1.0', 'lastmod' => now()],
            ['loc' => route('berita.index'), 'priority' => '0.8', 'lastmod' => now()],
            ['loc' => route('agenda.index'), 'priority' => '0.8', 'lastmod' => now()],
            ['loc' => route('pengumuman.index'), 'priority' => '0.7', 'lastmod' => now()],
            ['loc' => route('dokumentasi.index'), 'priority' => '0.6', 'lastmod' => now()],
            ['loc' => route('tentang'), 'priority' => '0.6', 'lastmod' => now()],
            ['loc' => route('public.evaluation'), 'priority' => '0.5', 'lastmod' => now()],
        ]);

        News::query()->published()->latest('published_at')->limit(500)->get(['slug', 'updated_at'])
            ->each(fn (News $news) => $urls->push([
                'loc' => route('berita.show', $news->slug),
                'priority' => '0.6',
                'lastmod' => $news->updated_at,
            ]));

        Event::query()->where('end_at', '>=', now()->subYear())->latest('start_at')->limit(500)->get(['slug', 'updated_at'])
            ->each(fn (Event $event) => $urls->push([
                'loc' => route('agenda.show', $event->slug),
                'priority' => '0.6',
                'lastmod' => $event->updated_at,
            ]));

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
