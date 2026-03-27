<?php

namespace Database\Factories;

use App\Models\Position;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class CandidateFactory extends Factory
{
    public function definition(): array
    {
        $election = Election::factory()->create();
        $position = Position::factory()->create([
            'election_id' => $election->id,
        ]);


        return [
        'student_id' => Student::factory(),
        'position_id' => $position->id,
        'election_id' => $election->id,
        'campus' => 'Main',
        'level' => $this->faker->randomElement(['100','200','300','400']),
        'department' => 'Computer Science',
        'faculty' => $this->faker->word(),
        'manifesto' => $this->faker->paragraph(),
        'photo' => null,
        'is_active' => true,
        ];
    }
}