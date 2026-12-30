<?php

namespace Database\Factories;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    protected $model = Gallery::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Contoh Album: '.fake()->sentence(3),
            'description' => 'Contoh deskripsi album, bukan dokumentasi nyata.',
            'cover_image' => null,
            'event_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'google_drive_url' => 'https://drive.google.com/drive/folders/'.fake()->regexify('[A-Za-z0-9_-]{20}'),
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
