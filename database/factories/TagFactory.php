<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    public function definition(): array
    {
        $tags = [
            'Clásico', 'Moderno', 'Vintage', 'Elegante', 'Deportivo',
            'Juvenil', 'Formal', 'Casual', 'Creativo', 'Minimalista',
            'Urban', 'Hipster', 'Profesional', 'Atrevido', 'Tradicional'
        ];

        return [
            'name' => fake()->unique()->randomElement($tags),
        ];
    }
}