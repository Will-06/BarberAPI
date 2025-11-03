<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FavoriteListFactory extends Factory
{
    public function definition(): array
    {
        $listNames = [
            'Mis Favoritos', 'Cortes para Probar', 'Inspiración', 
            'Clásicos', 'Modernos', 'Especiales', 'Verano 2024'
        ];

        return [
            'user_id' => User::factory()->client(),
            'name' => fake()->randomElement($listNames),
            'is_private' => fake()->boolean(70),
        ];
    }

    public function public(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_private' => false,
        ]);
    }

    public function private(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_private' => true,
        ]);
    }
}