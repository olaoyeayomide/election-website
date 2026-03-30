<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VotingController;
use App\Http\Controllers\AdminController;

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



Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/positions', [AdminController::class, 'positions']);
    Route::post('/admin/positions', [AdminController::class, 'storePosition']);

    Route::get('/admin/candidates', [AdminController::class, 'candidates']);
    Route::post('/admin/candidates', [AdminController::class, 'storeCandidate']);

    Route::get('/admin/results', [AdminController::class, 'results']);
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);

    Route::get('/admin/positions', [AdminController::class, 'positions']);
    Route::post('/admin/positions', [AdminController::class, 'storePosition']);

    Route::get('/admin/candidates', [AdminController::class, 'candidates']);
    Route::post('/admin/candidates', [AdminController::class, 'storeCandidate']);

    Route::get('/admin/results', [AdminController::class, 'results']);
});

require __DIR__.'/auth.php';