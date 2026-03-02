<?php

namespace Database\Factories;

use App\Models\TaekwondoMatch;
use Illuminate\Database\Eloquent\Factories\Factory;

class FighterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'match_id'     => TaekwondoMatch::factory(),
            'corner'       => $this->faker->randomElement(['blue', 'red']),
            'name'         => $this->faker->name(),
            'team'         => $this->faker->company(),
            'country'      => $this->faker->country(),
            'country_flag' => '🏳️',
        ];
    }

    public function blue(): static
    {
        return $this->state(['corner' => 'blue']);
    }

    public function red(): static
    {
        return $this->state(['corner' => 'red']);
    }
}
