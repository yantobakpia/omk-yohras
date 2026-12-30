<?php

namespace Database\Factories;

use App\Models\Neighborhood;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Neighborhood>
 */
class NeighborhoodFactory extends Factory
{
    protected $model = Neighborhood::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Lingkungan '.fake()->unique()->numerify('###');

        return [
            'name' => $name,
            'description' => 'Contoh data lingkungan untuk pengembangan, bukan data nyata.',
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
