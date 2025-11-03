<?php

namespace Database\Factories;

use App\Models\Haircut;
use Illuminate\Database\Eloquent\Factories\Factory;

class HaircutImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'haircut_id' => Haircut::factory(),
            'image_url' => 'https://images.unsplash.com/photo-1503951914875-452c0e534e0e?w=400&h=400&fit=crop',
            'order' => fake()->numberBetween(0, 5),
        ];
    }
}