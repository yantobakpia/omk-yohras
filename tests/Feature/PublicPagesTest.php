<?php

use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Setting::put('omk_name', 'Orang Muda Katolik');
    Setting::put('phone', '0812-3456-7890');
    Setting::put('instagram_url', 'https://instagram.com/contoh');
});

it('renders the public pages', function (string $routeName) {
    $this->get(route($routeName))->assertOk();
})->with([
    'beranda',
    'berita.index',
    'agenda.index',
    'pengumuman.index',
    'dokumentasi.index',
    'tentang',
    'public.evaluation',
]);

it('renders the calendar view of the agenda', function () {
    Event::factory()->create(['start_at' => now()->startOfMonth()->addDays(3), 'end_at' => now()->startOfMonth()->addDays(3)->addHours(2)]);

    $this->get(route('agenda.index', ['tampilan' => 'kalender', 'bulan' => now()->format('Y-m')]))
        ->assertOk()
        ->assertSee('kalender', false);
});

it('shows a published news article but hides drafts', function () {
    $published = News::factory()->published()->create(['title' => 'Berita Terbit']);
    $draft = News::factory()->create(['title' => 'Berita Draf']);

    $this->get(route('berita.show', $published->slug))->assertOk()->assertSee('Berita Terbit');
    $this->get(route('berita.show', $draft->slug))->assertNotFound();
});

it('shows an event page and its ics file', function () {
    $event = Event::factory()->create(['title' => 'Retret Tahun Baru']);

    $this->get(route('agenda.show', $event->slug))->assertOk()->assertSee('Retret Tahun Baru');

    $this->get(route('agenda.ics', $event->slug))
        ->assertOk()
        ->assertHeader('Content-Type', 'text/calendar; charset=utf-8')
        ->assertSee('BEGIN:VCALENDAR');
});

it('hides announcements that are not active', function () {
    Announcement::factory()->create(['title' => 'Pengumuman Aktif']);
    Announcement::factory()->draft()->create(['title' => 'Pengumuman Draf']);

    $this->get(route('pengumuman.index'))
        ->assertOk()
        ->assertSee('Pengumuman Aktif')
        ->assertDontSee('Pengumuman Draf');
});

it('shows an announcement poster and skips the image when there is none', function () {
    Announcement::factory()->create(['title' => 'Dengan Poster', 'poster' => 'pengumuman/poster-a.jpg']);
    Announcement::factory()->create(['title' => 'Tanpa Poster', 'poster' => null]);

    $response = $this->get(route('pengumuman.index'))->assertOk();

    expect(substr_count($response->getContent(), '<img'))->toBe(1)
        ->and($response->getContent())->toContain('poster-a.jpg')
        ->and($response->getContent())->toContain('alt="Poster Dengan Poster"');
});

it('hides unpublished galleries', function () {
    Gallery::factory()->create(['title' => 'Album Terbit']);
    Gallery::factory()->draft()->create(['title' => 'Album Draf']);

    $this->get(route('dokumentasi.index'))
        ->assertOk()
        ->assertSee('Album Terbit')
        ->assertDontSee('Album Draf');
});

it('serves a sitemap and robots file', function () {
    News::factory()->published()->create();

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<urlset', false);

    expect(file_get_contents(public_path('robots.txt')))->toContain('Sitemap:');
});

it('serves public disk urls relative to the current host', function () {
    Storage::fake('public');
    config(['filesystems.disks.public.url' => null]);

    expect(config('filesystems.disks.public.url'))->toBeNull();
    expect(Storage::disk('public')->url('agenda/poster.png'))->toStartWith('/storage/');
});

it('renders the hero background image on the home page when configured', function () {
    Setting::put('hero_image', 'identitas/hero.png');

    $this->get('/')
        ->assertOk()
        ->assertSee('/storage/identitas/hero.png', false);
});

it('hides the hero background image when no setting is stored', function () {
    Setting::put('hero_image', null);

    $this->get('/')
        ->assertOk()
        ->assertDontSee('/storage/identitas/hero.png', false);
});

it('applies the configured site colors to the theme variables', function () {
    Setting::put('color_heading', '#AA2200');
    Setting::put('color_background', '#102030');

    $this->get(route('berita.index'))
        ->assertOk()
        ->assertSee('--color_heading:#AA2200', false)
        ->assertSee('--color-ivory:var(--color_background, #f7f5ef)', false);
});

it('applies the configured hero colors, photo opacity, and smoke levels', function () {
    Setting::put('hero_image', 'identitas/hero.png');
    Setting::put('color_hero_name', '#FFD700');
    Setting::put('hero_opacity', 25);
    Setting::put('hero_smoke', 85);

    $this->get('/')
        ->assertOk()
        ->assertSee('--color-hero-name:var(--color_hero_name, #ffffff)', false)
        ->assertSee('--hero-photo-opacity: 0.25', false)
        ->assertSee('--hero-smoke: 0.85', false)
        ->assertSee('--color-hero-description:var(--color_hero_description, #f7f5ef)', false)
        ->assertSee('--color-footer-bg:var(--color_footer_background, #24362a)', false)
        ->assertSee('--color-footer-text:var(--color_footer_text, #f7f5ef)', false)
        ->assertSee('--color-footer-accent:var(--color_footer_accent, #d8c79b)', false);

    Setting::put('hero_image', null);
    Setting::put('color_hero_name', null);
    Setting::put('hero_opacity', 50);
    Setting::put('hero_smoke', 60);
});

it('falls back to the default palette when no colors are configured', function () {
    foreach (array_keys(Setting::palette()) as $key) {
        Setting::put($key, null);
    }

    $this->get(route('berita.index'))
        ->assertOk()
        ->assertSee('--color_heading:#24362A', false)
        ->assertSee('--color-ivory:var(--color_background, #f7f5ef)', false);
});
