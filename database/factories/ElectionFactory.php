<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ElectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->words(3, true),
            'status' => 'ongoing',
            'description' => $this->faker->paragraph(),
            'campus' => 'Main',
            'start_time' => now()->subMinute(),
            'end_time' => now()->addMinute(),
            'is_open' => true,
        ];
    }
}