<?php

use App\Http\Controllers\ProgramFormController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\VotingController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/program-form', [ProgramFormController::class, 'index'])->name('program-form');
Route::post('/program-form', [ProgramFormController::class, 'store'])->name('program-form.submit');

Route::get('/questions', [QuestionController::class, 'index'])->name('questions.index');
Route::get('/questions/create', [QuestionController::class, 'create'])->name('questions.create');
Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');

Route::get('/student-profile', [StudentProfileController::class, 'create'])->name('student-profile.create');
Route::post('/student-profile', [StudentProfileController::class, 'store'])->name('student-profile.store');

Route::get('/voting', [VotingController::class, 'create'])->name('voting.create');
Route::post('/voting', [VotingController::class, 'store'])->name('voting.store');

require __DIR__.'/settings.php';
