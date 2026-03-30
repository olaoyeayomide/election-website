<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Position;
use App\Models\Candidate;
use App\Models\Vote;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function positions()
    {
        $positions = Position::all();
        return view('admin.positions', compact('positions'));
    }

    public function storePosition(Request $request)
    {
        Position::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'Position added');
    }

    public function candidates()
    {
        $positions = Position::all();
        $candidates = Candidate::with('position')->get();
        return view('admin.candidates', compact('positions', 'candidates'));
    }

    public function storeCandidate(Request $request)
    {
        Candidate::create([
            'name' => $request->name,
            'position_id' => $request->position_id
        ]);

        return back()->with('success', 'Candidate added');
    }

    public function results()
    {
        $results = Vote::selectRaw('candidate_id, count(*) as total')
            ->groupBy('candidate_id')
            ->with('candidate')
            ->get();

        return view('admin.results', compact('results'));
    }
}