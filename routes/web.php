<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VotingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Only logged-in students
Route::middleware(['auth'])->group(function () {
    Route::get('/vote/{studentId}/{electionId}', [VotingController::class, 'showVotingPage'])
        ->name('vote.page');

    Route::post('/vote/cast', [VotingController::class, 'castVote'])
        ->name('vote.cast');
});

// Only admins
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/results/{electionId}', [VotingController::class, 'results'])->name('election.results');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';