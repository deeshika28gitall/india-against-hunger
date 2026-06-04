<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about-us', [SiteController::class, 'about'])->name('about');
Route::get('/our-mission', [SiteController::class, 'mission'])->name('mission');
Route::get('/food-distribution-programs', [SiteController::class, 'programs'])->name('programs');
Route::get('/gallery', [SiteController::class, 'gallery'])->name('gallery');
Route::get('/success-stories', [SiteController::class, 'successStories'])->name('success-stories');
Route::get('/become-a-volunteer', [SiteController::class, 'volunteer'])->name('volunteer');
Route::post('/become-a-volunteer', [SiteController::class, 'storeVolunteer'])->name('volunteer.store');
Route::get('/donate', [SiteController::class, 'donate'])->name('donate');
Route::get('/contact-us', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact-us', [SiteController::class, 'storeContact'])->name('contact.store');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
