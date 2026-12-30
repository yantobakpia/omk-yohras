<?php

use App\Models\Announcement;
use App\Models\Event;
use App\Models\News;
use App\Support\SiteSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
it('suggests results grouped by content type', function () {
    News::factory()->published()->create(['title' => 'Retret Prapaskah Orang Muda', 'excerpt' => 'Retret bersama']);
    Event::factory()->create(['title' => 'Retret Prapaskah']);

    $groups = collect((new SiteSearch)->suggest('retret'))->keyBy('label');

    expect($groups->keys()->all())->toContain('Berita', 'Agenda')
        ->and($groups['Berita']['items'])->not->toBeEmpty()
        ->and($groups['Agenda']['items'])->not->toBeEmpty();
});

it('tolerates a single typo in the query', function () {
    News::factory()->published()->create(['title' => 'Pendaftaran Misdinar Baru']);

    $groups = collect((new SiteSearch)->suggest('misdmar'))->keyBy('label');

    expect($groups)->toHaveKey('Berita')
        ->and($groups['Berita']['items'][0]['title'])->toBe('Pendaftaran Misdinar Baru');
});

it('returns an empty suggestion set for very short queries', function () {
    expect((new SiteSearch)->suggest('r'))->toBe([]);
});

it('serves suggestions as json with grouped results', function () {
    Announcement::factory()->create(['title' => 'Kerja Bakti Paroki']);

    $groups = collect($this->getJson(route('pencarian.suggest', ['q' => 'kerja bakti']))
        ->assertOk()
        ->json('groups'))->keyBy('label');

    expect($groups)->toHaveKey('Pengumuman')
        ->and($groups['Pengumuman']['items'][0]['title'])->toBe('Kerja Bakti Paroki');
});

it('marks the active menu entry with aria-current', function () {
    $this->get(route('agenda.index'))->assertOk()->assertSee('aria-current="page"', false);
});

it('mounts the search palette on every public listing page', function () {
    foreach (['berita.index', 'agenda.index', 'pengumuman.index'] as $route) {
        $this->get(route($route))
            ->assertOk()
            ->assertSee('id="pencarian-situs"', false)
            ->assertSee('role="combobox"', false);
    }
});

it('filters the agenda listing by the search term', function () {
    Event::factory()->create(['title' => 'Retret Paskah OMK', 'start_at' => now()->addWeek(), 'end_at' => now()->addWeek()->addDay()]);
    Event::factory()->create(['title' => 'Kerja Bakti Paroki', 'start_at' => now()->addWeek(), 'end_at' => now()->addWeek()->addDay()]);

    $this->get(route('agenda.index', ['q' => 'retret']))
        ->assertOk()
        ->assertSee('Retret Paskah OMK')
        ->assertDontSee('Kerja Bakti Paroki');
});

it('limits suggestions to the page scope', function () {
    News::factory()->published()->create(['title' => 'Kegiatan Misdinar']);
    Event::factory()->create(['title' => 'Kegiatan Retret', 'start_at' => now()->addWeek(), 'end_at' => now()->addWeek()->addDay()]);

    $scoped = collect((new SiteSearch)->suggest('kegiatan', scope: 'Agenda'))->pluck('label');

    expect($scoped->all())->toBe(['Agenda']);
});

it('accepts the scope query parameter on the suggestion endpoint', function () {
    Event::factory()->create(['title' => 'Kegiatan Retret', 'start_at' => now()->addWeek(), 'end_at' => now()->addWeek()->addDay()]);

    $this->getJson(route('pencarian.suggest', ['q' => 'kegiatan', 'scope' => 'Agenda']))
        ->assertOk()
        ->assertJsonPath('groups.0.label', 'Agenda');
});

it('scopes the search bar on each listing page to its own content type', function () {
    $this->get(route('agenda.index'))
        ->assertOk()
        ->assertSee("scope: 'Agenda'", false)
        ->assertDontSee("scope: 'Berita'", false);

    $this->get(route('berita.index'))
        ->assertOk()
        ->assertSee("scope: 'Berita'", false)
        ->assertDontSee("scope: 'Agenda'", false);
});
