<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class HaircutFactory extends Factory
{
    public function definition(): array
    {
        $haircutNames = [
            'Corte Clásico', 'Fade Moderno', 'Undercut', 'Pompadour', 'Crop Top',
            'Texturizado', 'Side Part', 'Buzz Cut', 'Quiff', 'French Crop',
            'Slick Back', 'Mohawk', 'Caesar', 'Comb Over', 'Layered Cut',
            'Taper Fade', 'Box Cut', 'Curly Fro', 'Braids', 'Dreads'
        ];

        return [
            // Reutiliza el admin existente si hay uno
            'admin_id' => User::where('role', 'admin')->first()->id ?? User::factory()->admin()->create()->id,
            'name' => fake()->randomElement($haircutNames),
            'description' => fake()->paragraph(3),
            'featured_image_url' => 'https://images.unsplash.com/photo-1503951914875-452c0e534e0e?w=400&h=400&fit=crop',
            'is_published' => fake()->boolean(80),
            'like_count' => fake()->numberBetween(0, 100),
            'favorite_count' => fake()->numberBetween(0, 50),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }

    public function popular(): static
    {
        return $this->state(fn (array $attributes) => [
            'like_count' => fake()->numberBetween(50, 200),
            'favorite_count' => fake()->numberBetween(20, 100),
        ]);
    }
}
