<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\CompanyPageController;



Route::inertia('/', 'welcome')->name('home');
Route::get('/projects', [CompanyPageController::class, 'projects'])->name('projects');
Route::get('/news', [CompanyPageController::class, 'newsIndex'])->name('news.index');
Route::get('/news/{slug}', [CompanyPageController::class, 'newsShow'])->name('news.show');
Route::get('/sitemap.xml', [CompanyPageController::class, 'sitemap'])->name('sitemap');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});


Route::post('/leads', [LeadController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('leads.store');

    Route::view('/privacy', 'privacy')->name('privacy');



require __DIR__.'/settings.php';
