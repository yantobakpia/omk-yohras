<?php

use App\Enums\AnnouncementPriority;
use App\Enums\NewsStatus;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists only published news that are already visible', function () {
    News::factory()->published()->create(['title' => 'Berita Terbit']);
    News::factory()->create(['title' => 'Berita Draf']);
    News::factory()->create([
        'title' => 'Berita Terjadwal',
        'status' => NewsStatus::Published,
        'published_at' => now()->addDay(),
    ]);

    $titles = News::query()->published()->pluck('title')->all();

    expect($titles)->toBe(['Berita Terbit']);
});

it('lists only announcements that are active', function () {
    Announcement::factory()->create(['title' => 'Aktif']);
    Announcement::factory()->draft()->create(['title' => 'Draf']);
    Announcement::factory()->create(['title' => 'Kedaluwarsa', 'expires_at' => now()->subMinute()]);

    expect(Announcement::query()->active()->pluck('title')->all())->toBe(['Aktif']);
});

it('orders announcements by priority', function () {
    Announcement::factory()->create(['title' => 'Normal']);
    Announcement::factory()->urgent()->create(['title' => 'Mendesak']);

    $first = Announcement::query()
        ->active()
        ->orderByRaw(AnnouncementPriority::orderSql())
        ->value('title');

    expect($first)->toBe('Mendesak');
});

it('excludes finished and cancelled events from the upcoming scope', function () {
    Event::factory()->create(['title' => 'Mendatang']);
    Event::factory()->past()->create(['title' => 'Selesai']);
    Event::factory()->create(['title' => 'Dibatalkan', 'is_cancelled' => true]);

    expect(Event::query()->upcoming(now())->pluck('title')->all())->toBe(['Mendatang']);
});

it('derives event status from the current time', function () {
    $upcoming = Event::factory()->create(['start_at' => now()->addDay(), 'end_at' => now()->addDays(2)]);
    $finished = Event::factory()->past()->create();
    $cancelled = Event::factory()->create(['is_cancelled' => true]);

    expect($upcoming->status(now()))->toBe('upcoming')
        ->and($finished->status(now()))->toBe('finished')
        ->and($cancelled->status(now()))->toBe('cancelled');
});

it('lists only published galleries', function () {
    Gallery::factory()->create(['title' => 'Terbit']);
    Gallery::factory()->draft()->create(['title' => 'Draf']);

    expect(Gallery::query()->published()->pluck('title')->all())->toBe(['Terbit']);
});

it('fills the news excerpt automatically when it is empty', function () {
    $news = News::factory()->create([
        'excerpt' => '',
        'content' => '<p>'.str_repeat('Isi berita contoh. ', 30).'</p>',
    ]);

    expect($news->fresh()->excerpt)->not->toBe('')
        ->and(mb_strlen($news->fresh()->excerpt))->toBeLessThanOrEqual(163);
});
