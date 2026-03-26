<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Student;
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition()
    {
        return [
            'matric_number' => $this->faker->unique()->bothify('MAT###'),
             'full_name' => $this->faker->name(),
            'faculty' => $this->faker->word(),
            'department' => $this->faker->word(),
            'level' => $this->faker->randomElement(['100L','200L','300L','400L','500L']),
            'campus' => $this->faker->randomElement(['Main','Satellite']),
            'is_eligible' => true,

        ];
    }
}
