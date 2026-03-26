<?php

use App\Models\Student;
use App\Models\Candidate;
use App\Models\Position;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('student can vote', function () {

    $student = Student::factory()->create([
        'is_eligible' => true,
        'campus' => 'Main'
    ]);

    $position = Position::factory()->create();

    $candidate = Candidate::factory()->create([
        'position_id' => $position->id,
        'campus' => 'Main'
    ]);

    $response = $this->post('/vote/cast', [
        'student_id' => $student->id,
        'candidate_id' => $candidate->id,
    ]);

    $response->assertSessionHas('success');

    $this->assertDatabaseHas('votes', [
        'student_id' => $student->id,
        'candidate_id' => $candidate->id,
    ]);
});