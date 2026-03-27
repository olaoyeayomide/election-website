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
    $electionId = $request->election_id;

    $votes = $request->has('votes')
        ? $request->votes
        : [$request->candidate_id => Candidate::findOrFail($request->candidate_id)->id];

    $student  = Student::findOrFail($studentId);
    $election = Election::findOrFail($electionId);

    $now = now();
    if ($election->status !== 'ongoing' || $now->lt($election->start_time) || $now->gt($election->end_time)) {
        return back()->with('error', 'Voting is closed. DEBUG');
    }

    foreach ($votes as $positionId => $candidateId) {
        $candidate = Candidate::findOrFail($candidateId);
        $position  = Position::findOrFail($positionId);

        if (!$student->is_eligible) {
            return back()->with('error', 'Not eligible to vote.');
        }

        if ($student->campus !== $candidate->campus) {
            return back()->with('error', 'Cannot vote outside your campus. DEBUG');
        }

        if (Vote::where('student_id', $studentId)->where('position', $position->name)->exists()) {
            return back()->with('error', "Already voted for {$position->name}.");
        }

        Vote::create([
            'student_id'   => $studentId,
            'candidate_id' => $candidateId,
            'position'     => $position->name,
            'campus'       => $student->campus,
        ]);
    }

    return back()->with('success', true); // ✅ simplified for testing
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
