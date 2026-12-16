<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;


Route::inertia('/', 'welcome')->name('home');
Route::inertia('/projects', 'projects')->name('projects');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});


Route::post('/leads', [LeadController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('leads.store');

    Route::view('/privacy', 'privacy')->name('privacy');



require __DIR__.'/settings.php';
