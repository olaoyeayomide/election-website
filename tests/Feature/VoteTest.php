<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Student;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;

class VoteTest extends TestCase
{
    use RefreshDatabase;


    public function test_student_can_vote() {
    // Create an ongoing election
    $election = Election::factory()->create([
        'status'     => 'ongoing',
        'start_time' => now()->subMinute(),
        'end_time'   => now()->addMinute(),
    ]);

    // Create a student who is eligible
    $student = Student::factory()->create([
        'is_eligible' => true,
        'campus'      => 'Main',  // ensure campus matches candidate
    ]);

    // Create a position
    $position = Position::factory()->create([
        'name'        => 'President',
        'election_id' => $election->id,
    ]);

    // Create a candidate in the same campus as the student
    $candidate = Candidate::factory()->create([
        'position_id' => $position->id,
        'campus'      => 'Main',
    ]);

    // Cast vote
    $response = $this->post('/vote', [
        'student_id'   => $student->id,
        'candidate_id' => $candidate->id,
        'election_id'  => $election->id,
    ]);

    // Assert session has success key
    $response->assertSessionHas('success');

    // Assert vote is in database
    $this->assertDatabaseHas('votes', [
        'student_id'   => $student->id,
        'candidate_id' => $candidate->id,
        'position'     => $position->name,
        'campus'       => $student->campus,
    ]);
    }
}