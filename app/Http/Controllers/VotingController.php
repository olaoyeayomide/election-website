<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vote;
use App\Models\Candidate;
use App\Models\Position;
use App\Models\Student;
use App\Models\Election;

class VotingController extends Controller
{
    /**
     * Show voting page
     */
    public function showVotingPage($studentId, $electionId)
    {
        $positions = Position::where('election_id', $electionId)
            ->with('candidates')
            ->get();

        return view('vote', compact('positions', 'studentId', 'electionId'));
    }

    /**
     * 5️⃣ CAST VOTE + SECURITY RULES
     */
    public function castVote(Request $request)
{
    $studentId  = $request->student_id;
    $votes      = $request->votes; // array of position_id => candidate_id
    $electionId = $request->election_id;

    $student  = Student::findOrFail($studentId);
    $election = Election::findOrFail($electionId);

    $now = now();
    if (
        $election->status !== 'ongoing' ||
        $now->lt($election->start_time) ||
        $now->gt($election->end_time)
    ) {
        return back()->with('error', 'Voting is currently closed.');
    }

    foreach ($votes as $positionId => $candidateId) {

        $candidate = Candidate::findOrFail($candidateId);
        $position  = Position::findOrFail($positionId);
        $positionName = $position->name;

        // Eligibility
        if (!$student->is_eligible) {
            return back()->with('error', 'You are not eligible to vote.');
        }

        // Campus check
        if ($student->campus !== $candidate->campus) {
            return back()->with('error', "You cannot vote for candidates outside your campus.");
        }

        // Double vote check
        if (Vote::where('student_id', $studentId)
            ->where('position', $positionName)
            ->exists()
        ) {
            return back()->with('error', "You already voted for {$positionName}.");
        }

        // Save vote
        Vote::create([
            'student_id'   => $studentId,
            'candidate_id' => $candidateId,
            'position'     => $positionName,
            'campus'       => $student->campus,
        ]);
    }

    return back()->with('success', "Your votes have been cast for {$positionName} successfully!");
}



    /**
     * 4️⃣ RESULT COUNTING & WINNER LOGIC
     * Admin / Result page
     */
    public function results($electionId)
    {
        $positions = Position::where('election_id', $electionId)
            ->with(['candidates.votes', 'candidates.student'])
            ->get();

        $results = [];

        foreach ($positions as $position) {
            $candidates = $position->candidates->map(function ($candidate) {
                return [
                    'candidate' => $candidate,
                    'votes'     => $candidate->votes->count(),
                ];
            });

            // Get winner (highest votes)
            $winner = $candidates->sortByDesc('votes')->first();

            $results[] = [
                'position' => $position->name,
                'candidates' => $candidates,
                'winner' => $winner,
            ];
        }

        return view('results', compact('results'));
    }
}
