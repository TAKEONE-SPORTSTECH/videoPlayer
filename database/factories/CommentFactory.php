<?php

namespace Database\Factories;

use App\Models\TaekwondoMatch;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'match_id'    => TaekwondoMatch::factory(),
            'author_name' => $this->faker->name(),
            'link_type'   => 'video',
            'content'     => $this->faker->sentence(),
            'likes_count' => 0,
        ];
    }
}
