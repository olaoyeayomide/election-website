<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Election;


class CheckVotingEligibitlity
{
    public function handle(Request $request, Closure $next): 
    {
        $studentId = $request->student_id;
        $electionId = $request->election_id;

        $student = Student::find($studentId);
        $election = Election::find($electionId);

        if (!$student || !$student->is_eligible) {
            return back()->with('error', 'You are not eligible to vote.');
        }
        
        if (student->campus !== $request->candidate_campus ?? $student->campus) {
            return back()->with('error', 'You cannot vote for candidates outside your campus.');
        }

        $now = now();
        if(
            $election->status !== 'ongoing' ||
            $now->lt($election->start_time) ||
            $now->gt($election->end_time)
        ) {
            return back()->with('error', 'Voting is not currently available.');
        }

        return $next($request);
    }
}
