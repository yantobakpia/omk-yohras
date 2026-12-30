<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\Neighborhood;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    protected $model = Member::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender = fake()->randomElement(Gender::cases());

        return [
            'neighborhood_id' => Neighborhood::factory(),
            'full_name' => $gender === Gender::Female ? fake()->name('female') : fake()->name('male'),
            'gender' => $gender,
            'birth_date' => fake()->dateTimeBetween('-30 years', '-13 years')->format('Y-m-d'),
            'whatsapp_number' => '08'.fake()->numerify('##########'),
            'address' => 'Contoh alamat, bukan data nyata.',
            'parent_name' => fake()->name(),
            'parent_whatsapp_number' => '08'.fake()->numerify('##########'),
            'status' => MemberStatus::Active,
            'notes' => null,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['status' => MemberStatus::Inactive]);
    }
}
