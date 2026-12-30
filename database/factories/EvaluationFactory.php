<?php

namespace Database\Factories;

use App\Enums\EvaluationCategory;
use App\Enums\EvaluationStatus;
use App\Models\Evaluation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Evaluation>
 */
class EvaluationFactory extends Factory
{
    protected $model = Evaluation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => null,
            'sender_name' => fake()->name(),
            'is_anonymous' => false,
            'category' => fake()->randomElement(EvaluationCategory::cases()),
            'rating' => fake()->numberBetween(1, 5),
            'message' => fake()->paragraph(2),
            'status' => EvaluationStatus::New,
            'admin_notes' => null,
            'reviewed_at' => null,
        ];
    }

    public function anonymous(): static
    {
        return $this->state(fn () => ['sender_name' => null, 'is_anonymous' => true]);
    }
}
