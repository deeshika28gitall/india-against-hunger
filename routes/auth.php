<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\AdminRegisterController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AdminAuthController::class, 'create'])->name('login');
    Route::get('admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
    Route::post('admin/login', [AdminAuthController::class, 'store'])->name('admin.login.store');
    Route::get('admin/register', [AdminRegisterController::class, 'create'])->name('admin.register');
    Route::post('admin/register', [AdminRegisterController::class, 'store'])->name('admin.register.store');

    Route::get('admin/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('admin/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('admin/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('admin/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('admin/logout', [AdminAuthController::class, 'destroy'])->name('admin.logout');
    Route::get('admin/profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::put('admin/profile/password', [ProfileController::class, 'updatePassword'])->name('admin.profile.password');
});
