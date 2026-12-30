<?php

namespace App\Support;

use App\Models\Event;
use Illuminate\Support\Str;

class Ics
{
    public static function forEvent(Event $event): string
    {
        $uid = 'event-'.$event->id.'@'.parse_url(config('app.url'), PHP_URL_HOST);
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//OMK Paroki//Agenda//ID',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:'.$uid,
            'DTSTAMP:'.now('Asia/Jakarta')->utc()->format('Ymd\THis\Z'),
            'DTSTART;TZID=Asia/Jakarta:'.$event->start_at->copy()->timezone('Asia/Jakarta')->format('Ymd\THis'),
            'DTEND;TZID=Asia/Jakarta:'.$event->end_at->copy()->timezone('Asia/Jakarta')->format('Ymd\THis'),
            'SUMMARY:'.self::escape($event->title),
            'DESCRIPTION:'.self::escape(Str::limit(strip_tags($event->description), 500)),
            'LOCATION:'.self::escape($event->location),
            'STATUS:'.($event->is_cancelled ? 'CANCELLED' : 'CONFIRMED'),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode("\r\n", array_map(self::fold(...), $lines))."\r\n";
    }

    public static function filename(Event $event): string
    {
        return Str::slug($event->title).'.ics';
    }

    private static function escape(string $value): string
    {
        return str_replace(
            ['\\', ';', ',', "\n"],
            ['\\\\', '\\;', '\\,', '\\n'],
            $value,
        );
    }

    private static function fold(string $line): string
    {
        return mb_strlen($line) > 73 ? mb_substr($line, 0, 73) : $line;
    }
}
