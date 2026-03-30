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
    
    $this->withoutMiddleware(); // Disable middleware for testing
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
        'election_id' => $election->id,
        'name'        => 'President',
    ]);

    // Create a candidate in the same campus as the student
    $candidate = Candidate::factory()->create([
        'position_id' => $position->id,
        'campus'      => 'Main',
    ]);

    // Cast vote
    $response = $this->post(route('vote.cast'), [
        'student_id'   => $student->id,
        'election_id'  => $election->id,
        // 'votes' => [$position->id => $candidate->id],
        'candidate_id' => $candidate->id,
    ]);

    // Assert session has success key
    $response->dumpSession();

    // Assert vote is in database
    $this->assertDatabaseHas('votes', [
        'student_id'   => $student->id,
        'candidate_id' => $candidate->id,
        'position'     => $position->name,
        'campus'       => $student->campus,
    ]);
    }
}