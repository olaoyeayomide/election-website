<?php

namespace Database\Factories;

use App\Models\Election;
use Illuminate\Database\Eloquent\Factories\Factory;

class PositionFactory extends Factory
{
    public function definition(): array
    {
        $positions = [
            'President',
            'Vice President',
            'Secretary',
            'Treasurer',
            'Public Relations Officer',
            'Social Director',
        ]; // ← FIX IS HERE

        return [
            'name' => $this->faker->randomElement($positions),
            'election_id' => Election::factory(),
        ];
    }
}