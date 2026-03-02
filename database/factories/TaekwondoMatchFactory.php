<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TaekwondoMatchFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'          => $this->faker->sentence(3),
            'video_url'      => 'https://youtu.be/dQw4w9WgXcQ',
            'event_name'     => $this->faker->city() . ' Championship',
            'division'       => 'Final • Male -68kg',
            'blue_score'     => $this->faker->numberBetween(0, 15),
            'red_score'      => $this->faker->numberBetween(0, 15),
            'likes_count'    => 0,
            'dislikes_count' => 0,
        ];
    }

    public function native(): static
    {
        return $this->state(['video_url' => 'https://example.com/match.mp4']);
    }
}
