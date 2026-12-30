<?php

use App\Models\Event;
use App\Support\Ics;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders a valid single-event ics document', function () {
    $event = Event::factory()->create([
        'title' => 'Doa Bersama; Malam, Pujian',
        'location' => 'Aula Paroki',
        'start_at' => '2026-01-10 19:00:00',
        'end_at' => '2026-01-10 21:00:00',
    ]);

    $ics = Ics::forEvent($event);

    expect($ics)->toStartWith("BEGIN:VCALENDAR\r\n")
        ->and($ics)->toContain('VERSION:2.0')
        ->and($ics)->toContain('UID:event-'.$event->id.'@')
        ->and($ics)->toContain('DTSTART;TZID=Asia/Jakarta:20260110T190000')
        ->and($ics)->toContain('DTEND;TZID=Asia/Jakarta:20260110T210000')
        ->and($ics)->toContain('SUMMARY:Doa Bersama\; Malam\, Pujian')
        ->and($ics)->toContain('LOCATION:Aula Paroki')
        ->and($ics)->toContain('STATUS:CONFIRMED')
        ->and($ics)->toEndWith("END:VCALENDAR\r\n");
});

it('marks cancelled events in the ics payload', function () {
    $event = Event::factory()->create(['is_cancelled' => true]);

    expect(Ics::forEvent($event))->toContain('STATUS:CANCELLED')
        ->and(Ics::filename($event))->toEndWith('.ics');
});

uses(RefreshDatabase::class);
