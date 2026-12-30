<?php

namespace Database\Factories;

use App\Enums\NewsStatus;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    protected $model = News::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = 'Contoh Berita: '.Str::title(fake()->words(4, true));

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'excerpt' => '',
            'content' => '<p>'.implode('</p><p>', fake()->paragraphs(3)).'</p>',
            'cover_image' => null,
            'cover_caption' => null,
            'status' => NewsStatus::Draft,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => NewsStatus::Published,
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
        ]);
    }
}
