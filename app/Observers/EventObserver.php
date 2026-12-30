<?php

namespace App\Observers;

use App\Enums\AnnouncementPriority;
use App\Models\Announcement;
use App\Models\Event;
use Illuminate\Support\Str;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Setiap agenda yang disimpan otomatis punya pengumuman pendamping,
 * supaya pengurus tidak perlu menulis dua kali.
 */
class EventObserver
{
    public function saved(Event $event): void
    {
        $announcement = Announcement::query()->firstOrNew(['event_id' => $event->getKey()]);

        $announcement->fill([
            'title' => $event->title,
            'content' => $this->content($event),
            'poster' => $event->poster,
            'priority' => $event->is_cancelled ? AnnouncementPriority::Urgent : AnnouncementPriority::Important,
            'is_pinned' => false,
            'is_published' => true,
            'published_at' => $announcement->published_at ?? now(),
            'expires_at' => $event->end_at?->copy()->endOfDay(),
        ]);

        $announcement->saveQuietly();
    }

    public function deleted(Event $event): void
    {
        Announcement::query()->where('event_id', $event->getKey())->delete();
    }

    private function content(Event $event): string
    {
        $lines = [
            '<p>'.e($event->title).' akan dilaksanakan pada '
                .e($event->start_at->translatedFormat('l, d F Y')).' pukul '
                .e($event->start_at->format('H.i')).' di '.e($event->location).'.</p>',
        ];

        if ($description = $this->sanitizedDescription($event)) {
            $lines[] = Str::startsWith($description, '<p') ? $description : '<p>'.$description.'</p>';
        }

        if ($event->is_cancelled) {
            $lines[] = '<p><strong>Kegiatan ini dibatalkan.</strong> Mohon perhatikan informasi susulan dari pengurus.</p>';
        }

        $lines[] = '<p>Detail lengkap dan pengingat kalender tersedia pada halaman Agenda.</p>';

        return implode('', $lines);
    }

    /**
     * Deskripsi agenda berupa HTML dari editor, jadi wajib dibersihkan
     * sebelum ditempel ke pengumuman agar tidak jadi celah XSS.
     */
    private function sanitizedDescription(Event $event): ?string
    {
        if (trim(strip_tags((string) $event->description)) === '') {
            return null;
        }

        return (new HtmlSanitizer((new HtmlSanitizerConfig)->allowSafeElements()))
            ->sanitize(Str::limit((string) $event->description, 1200));
    }
}
