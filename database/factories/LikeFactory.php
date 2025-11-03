<?php

namespace Database\Factories;

use App\Models\Haircut;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LikeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->client(),
            'haircut_id' => Haircut::factory(),
            'type' => fake()->randomElement(['like', 'love']),
        ];
    }
}