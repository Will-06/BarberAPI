<?php

namespace Database\Factories;

use App\Models\Haircut;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        $hasCustom = fake()->boolean(30);

        return [
            'user_id' => User::factory()->client(),
            'haircut_id' => $hasCustom ? null : Haircut::factory(),
            'custom_image_url' => $hasCustom ? 'https://images.unsplash.com/photo-1503951914875-452c0e534e0e?w=400&h=400&fit=crop' : null,
            'custom_description' => $hasCustom ? fake()->paragraph(2) : null,
            'status' => fake()->randomElement(['pending', 'approved', 'rejected']),
            'appointment_date' => fake()->dateTimeBetween('+1 days', '+30 days'),
            'expires_at' => fake()->dateTimeBetween('+5 days', '+10 days'),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }

    public function custom(): static
    {
        return $this->state(fn (array $attributes) => [
            'haircut_id' => null,
            'custom_image_url' => 'https://images.unsplash.com/photo-1503951914875-452c0e534e0e?w=400&h=400&fit=crop',
            'custom_description' => fake()->paragraph(2),
        ]);
    }
}