<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Temporary Secure Migration Route
Route::get('/migrate-supsteel', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    return 'Migrations completed successfully.<br><pre>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
});

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/about-us', fn () => redirect()->route('about', [], 301));
Route::get('/our-mission', [SiteController::class, 'mission'])->name('mission');
Route::get('/gallery', [SiteController::class, 'gallery'])->name('gallery');
Route::get('/success-stories', [SiteController::class, 'successStories'])->name('success-stories');
Route::get('/volunteer', [SiteController::class, 'volunteer'])->name('volunteer');
Route::get('/become-a-volunteer', fn () => redirect()->route('volunteer', [], 301));
Route::post('/volunteer', [SiteController::class, 'storeVolunteer'])->name('volunteer.store');
Route::post('/become-a-volunteer', [SiteController::class, 'storeVolunteer']);
Route::get('/donate', [SiteController::class, 'donate'])->name('donate');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::get('/contact-us', fn () => redirect()->route('contact', [], 301));
Route::post('/contact', [SiteController::class, 'storeContact'])->name('contact.store');
Route::post('/contact-us', [SiteController::class, 'storeContact']);

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
