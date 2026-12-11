<?php

namespace Database\Factories;

use App\Models\Alert;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Alert> */
class AlertFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(Alert::TYPES);
        $titles = [
            'electricity' => 'Power outage in the block',
            'water'       => 'No water supply since morning',
            'gas'         => 'Very low gas pressure',
            'road'        => 'Road blocked near the main gate',
        ];

        return [
            'user_id'     => fn () => User::inRandomOrder()->value('id'),
            'type'        => $type,
            'title'       => $titles[$type],
            'description' => fake()->sentence(16),
            'area'        => fake()->randomElement(config('neighborhub.areas')),
            'status'      => fake()->randomElement(['active', 'active', 'active', 'resolved']),
        ];
    }
}
