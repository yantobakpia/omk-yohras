<?php

namespace Database\Factories;

use App\Enums\AnnouncementPriority;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    protected $model = Announcement::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Contoh Pengumuman: '.fake()->sentence(4),
            'content' => '<p>'.fake()->paragraph().'</p>',
            'priority' => AnnouncementPriority::Normal,
            'is_pinned' => false,
            'is_published' => true,
            'published_at' => now()->subDays(2),
            'expires_at' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false, 'published_at' => null]);
    }

    public function urgent(): static
    {
        return $this->state(fn () => ['priority' => AnnouncementPriority::Urgent, 'is_pinned' => true]);
    }
}
