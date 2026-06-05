<?php

use App\Http\Controllers\Admin\BeneficiaryController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonorController;
use App\Http\Controllers\Admin\FoodDonationController;
use App\Http\Controllers\Admin\FoodDistributionController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HomepageCmsController;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\HeroStatisticController;
use App\Http\Controllers\Admin\NavbarLinkController;
use App\Http\Controllers\Admin\NavbarSettingController;
use App\Http\Controllers\Admin\FooterLinkController;
use App\Http\Controllers\Admin\FooterSettingController;
use App\Http\Controllers\Admin\MissionVisionController;
use App\Http\Controllers\Admin\OriginPressSectionController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\StatisticController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SuccessStoryController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VolunteerController;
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
        Route::resource('hero-sections', HeroSectionController::class)->except(['show']);
        Route::resource('hero-statistics', HeroStatisticController::class)->except(['show']);
        Route::resource('mission-visions', MissionVisionController::class)->except(['show']);
        Route::resource('statistics', StatisticController::class)->except(['show']);
        Route::resource('origin-press-sections', OriginPressSectionController::class)->except(['show']);
        Route::resource('success-stories', SuccessStoryController::class)->except(['show']);
        Route::resource('testimonials', TestimonialController::class)->except(['show']);
        Route::resource('contact-enquiries', ContactEnquiryController::class)->except(['show']);
        Route::resource('settings', SettingsController::class)->except(['show']);
        Route::resource('site-layout/navbar-settings', NavbarSettingController::class)->except(['show']);
        Route::resource('site-layout/navbar-links', NavbarLinkController::class)->except(['show']);
        Route::resource('site-layout/footer-settings', FooterSettingController::class)->except(['show']);
        Route::resource('site-layout/footer-links', FooterLinkController::class)->except(['show']);
        Route::resource('site-layout/social-links', SocialLinkController::class)->except(['show']);

        Route::prefix('homepage')->as('homepage.')->group(function (): void {
            Route::get('hero', [HomepageCmsController::class, 'show'])->defaults('page', 'hero')->name('hero');
            Route::get('hero-statistics', [HomepageCmsController::class, 'show'])->defaults('page', 'hero-statistics')->name('hero-statistics');
            Route::get('about-preview', [HomepageCmsController::class, 'show'])->defaults('page', 'about-preview')->name('about-preview');
            Route::put('about-preview', [HomepageCmsController::class, 'update'])->defaults('page', 'about-preview')->name('about-preview.update');
            Route::get('mission-vision', [HomepageCmsController::class, 'show'])->defaults('page', 'mission-vision')->name('mission-vision');
            Route::get('impact-statistics', [HomepageCmsController::class, 'show'])->defaults('page', 'impact-statistics')->name('impact-statistics');
            Route::get('origin-press', [HomepageCmsController::class, 'show'])->defaults('page', 'origin-press')->name('origin-press');
            Route::get('success-stories', [HomepageCmsController::class, 'show'])->defaults('page', 'success-stories')->name('success-stories');
            Route::get('gallery-preview', [HomepageCmsController::class, 'show'])->defaults('page', 'gallery-preview')->name('gallery-preview');
            Route::get('volunteer-cta', [HomepageCmsController::class, 'show'])->defaults('page', 'volunteer-cta')->name('volunteer-cta');
            Route::put('volunteer-cta', [HomepageCmsController::class, 'update'])->defaults('page', 'volunteer-cta')->name('volunteer-cta.update');
            Route::get('donation-cta', [HomepageCmsController::class, 'show'])->defaults('page', 'donation-cta')->name('donation-cta');
            Route::put('donation-cta', [HomepageCmsController::class, 'update'])->defaults('page', 'donation-cta')->name('donation-cta.update');
            Route::get('testimonials', [HomepageCmsController::class, 'show'])->defaults('page', 'testimonials')->name('testimonials');
            Route::get('contact-section', [HomepageCmsController::class, 'show'])->defaults('page', 'contact-section')->name('contact-section');
            Route::put('contact-section', [HomepageCmsController::class, 'update'])->defaults('page', 'contact-section')->name('contact-section.update');
        });

        Route::get('cms', [CmsController::class, 'index'])->name('cms.index');
        Route::redirect('homepage-cms', 'hero-sections')->name('cms.homepage');
        Route::get('about-cms', [CmsController::class, 'page'])->defaults('page', 'about')->name('cms.about');
        Route::get('programs-cms', [CmsController::class, 'page'])->defaults('page', 'programs')->name('cms.programs');
        Route::get('gallery-cms', [CmsController::class, 'page'])->defaults('page', 'gallery')->name('cms.gallery');
        Route::get('volunteer-cms', [CmsController::class, 'page'])->defaults('page', 'volunteer')->name('cms.volunteer');
        Route::get('donate-cms', [CmsController::class, 'page'])->defaults('page', 'donate')->name('cms.donate');
        Route::get('contact-cms', [CmsController::class, 'page'])->defaults('page', 'contact')->name('cms.contact');
        Route::get('footer-cms', [CmsController::class, 'page'])->defaults('page', 'footer')->name('cms.footer');
        Route::get('cms/section/{section}', [CmsController::class, 'editSection'])->name('cms.section');
        Route::put('cms/section/{section}', [CmsController::class, 'updateSection'])->name('cms.section.update');

        Route::get('reports', [ReportsController::class, 'index'])->name('reports.index');
        Route::get('reports/donations', [ReportsController::class, 'donations'])->name('reports.donations');
        Route::get('reports/volunteers', [ReportsController::class, 'volunteers'])->name('reports.volunteers');
        Route::get('reports/distributions', [ReportsController::class, 'distributions'])->name('reports.distributions');
        Route::get('reports/campaigns', [ReportsController::class, 'campaigns'])->name('reports.campaigns');
    });
