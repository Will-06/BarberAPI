<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    public function definition(): array
    {
        $types = ['new_appointment', 'new_message', 'appointment_approved', 'appointment_rejected'];
        
        return [
            'user_id' => User::factory(),
            'type' => fake()->randomElement($types),
            'title' => fake()->sentence(3),
            'message' => fake()->paragraph(2),
            'appointment_id' => Appointment::factory(),
            'data' => json_encode(['key' => 'value']),
            'read_at' => fake()->boolean(60) ? now() : null,
        ];
    }

    public function unread(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => null,
        ]);
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => now(),
        ]);
    }
}