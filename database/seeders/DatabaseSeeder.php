<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Position;
use App\Models\Candidate;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create students
        Student::factory(50)->create();

        // Create positions
        $positions = Position::factory(3)->create([
            'name' => fn () => fake()->randomElement([
                'President',
                'Vice President',
                'Secretary'
            ])
        ]);

        // Create candidates for each position
        foreach ($positions as $position) {
            Candidate::factory(3)->create([
                'position_id' => $position->id
            ]);
        }
    }
}

// class DatabaseSeeder extends Seeder
// {
//     use WithoutModelEvents;

//     /**
//      * Seed the application's database.
//      */
//     public function run(): void
//     {
//         // User::factory(10)->create();

//         User::factory()->create([
//             'name' => 'Test User',
//             'email' => 'test@example.com',
//         ]);
//     }
// }
