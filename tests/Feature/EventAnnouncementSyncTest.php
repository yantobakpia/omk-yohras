<?php

use App\Models\Announcement;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a linked announcement whenever an event is saved', function () {
    $event = Event::factory()->create([
        'title' => 'Doa Rosario Lingkungan',
        'location' => 'Kapel St. Maria',
        'start_at' => now()->addDays(3),
        'end_at' => now()->addDays(3)->addHours(2),
    ]);

    $announcement = Announcement::query()->where('event_id', $event->getKey())->sole();

    expect($announcement->title)->toBe('Doa Rosario Lingkungan')
        ->and($announcement->is_published)->toBeTrue()
        ->and($announcement->content)->toContain('Kapel St. Maria')
        ->and($announcement->expires_at->isSameDay($event->end_at))->toBeTrue();
});

it('keeps a single announcement per event and syncs edits', function () {
    $event = Event::factory()->create(['title' => 'Latihan Paduan Suara']);

    $event->update(['title' => 'Latihan Paduan Suara Gabungan']);

    expect(Announcement::query()->where('event_id', $event->getKey())->count())->toBe(1)
        ->and(Announcement::query()->where('event_id', $event->getKey())->sole()->title)
        ->toBe('Latihan Paduan Suara Gabungan');
});

it('marks the announcement as urgent when the event is cancelled', function () {
    $event = Event::factory()->create();
    $event->update(['is_cancelled' => true]);

    $announcement = Announcement::query()->where('event_id', $event->getKey())->sole();

    expect($announcement->priority->value)->toBe('urgent')
        ->and($announcement->content)->toContain('dibatalkan');
});

it('removes the linked announcement when the event is deleted', function () {
    $event = Event::factory()->create();
    $event->delete();

    expect(Announcement::query()->where('event_id', $event->getKey())->exists())->toBeFalse();
});

it('strips unsafe markup and raw links from the generated announcement', function () {
    $event = Event::factory()->create([
        'title' => 'Pengumuman Mendesak',
        'description' => '<p onclick="alert(1)">asaas</p><script>alert(2)</script><a href="javascript:alert(3)">klik</a>',
    ]);

    $content = Announcement::query()->where('event_id', $event->getKey())->sole()->content;

    expect($content)->not->toContain('<script')
        ->not->toContain('onclick')
        ->not->toContain('javascript:')
        ->not->toContain(route('agenda.show', $event->slug))
        ->toContain('asaas')
        ->toContain('<a>klik</a>');
});
