<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = 'Contoh Kegiatan: '.Str::title(fake()->words(3, true));
        $start = fake()->dateTimeBetween('+1 day', '+45 days');

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'description' => '<p>'.implode('</p><p>', fake()->paragraphs(2)).'</p>',
            'location' => 'Ruang OMK '.fake()->city(),
            'start_at' => $start,
            'end_at' => (clone $start)->modify('+2 hours'),
            'poster' => null,
            'is_cancelled' => false,
        ];
    }

    public function past(): static
    {
        return $this->state(function () {
            $start = fake()->dateTimeBetween('-60 days', '-1 day');

            return [
                'start_at' => $start,
                'end_at' => (clone $start)->modify('+2 hours'),
            ];
        });
    }
}
