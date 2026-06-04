<?php

use App\Http\Controllers\Admin\BeneficiaryController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonorController;
use App\Http\Controllers\Admin\FoodDonationController;
use App\Http\Controllers\Admin\FoodDistributionController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VolunteerController;
use App\Http\Controllers\Admin\CmsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('volunteers', VolunteerController::class)->except(['show']);
        Route::resource('donors', DonorController::class)->except(['show']);
        Route::resource('beneficiaries', BeneficiaryController::class)->except(['show']);
        Route::resource('food-donations', FoodDonationController::class)->except(['show']);
        Route::resource('food-distributions', FoodDistributionController::class)->except(['show']);
        Route::resource('campaigns', CampaignController::class)->except(['show']);
        Route::resource('gallery', GalleryController::class)->except(['show']);
        Route::resource('testimonials', TestimonialController::class)->except(['show']);
        Route::resource('contact-enquiries', ContactEnquiryController::class)->except(['show']);
        Route::resource('settings', SettingsController::class)->except(['show']);

        Route::get('cms', [CmsController::class, 'index'])->name('cms.index');
        Route::get('cms/{section}', [CmsController::class, 'edit'])->name('cms.edit');
        Route::put('cms/{section}', [CmsController::class, 'update'])->name('cms.update');

        Route::get('reports', [ReportsController::class, 'index'])->name('reports.index');
        Route::get('reports/donations', [ReportsController::class, 'donations'])->name('reports.donations');
        Route::get('reports/volunteers', [ReportsController::class, 'volunteers'])->name('reports.volunteers');
        Route::get('reports/distributions', [ReportsController::class, 'distributions'])->name('reports.distributions');
        Route::get('reports/campaigns', [ReportsController::class, 'campaigns'])->name('reports.campaigns');
    });
