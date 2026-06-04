<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Beneficiary;
use App\Models\Campaign;
use App\Models\ContactEnquiry;
use App\Models\Donor;
use App\Models\FoodDonation;
use App\Models\FoodDistribution;
use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Volunteer;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVolunteers = Volunteer::count();
        $totalDonors = Donor::count();
        $totalBeneficiaries = Beneficiary::count();
        $totalFoodDonations = FoodDonation::count();
        $totalFoodDistributions = FoodDistribution::count();
        $totalCampaigns = Campaign::count();
        $totalGalleryItems = Gallery::count();
        $totalTestimonials = Testimonial::count();
        $totalUsers = User::count();
        $totalEnquiries = ContactEnquiry::count();

        $totalMealsServed = (int) FoodDistribution::sum('total_meals');
        $peopleReached = (int) FoodDistribution::sum('total_beneficiaries');
        $activeCampaigns = (int) Campaign::where('status', 'active')->count();
        $pendingEnquiries = (int) ContactEnquiry::where('status', 'new')->count();

        return view('admin.dashboard', [
            'currentAdminName' => Auth::user()?->name ?? 'Admin',
            'currentDate' => now()->format('l, M j, Y'),
            'dashboardCards' => [
                ['label' => 'Volunteers', 'value' => $totalVolunteers, 'icon' => 'users', 'tone' => 'orange'],
                ['label' => 'Donors', 'value' => $totalDonors, 'icon' => 'donors', 'tone' => 'rose'],
                ['label' => 'Beneficiaries', 'value' => $totalBeneficiaries, 'icon' => 'beneficiaries', 'tone' => 'green'],
                ['label' => 'Food Donations', 'value' => $totalFoodDonations, 'icon' => 'food-donations', 'tone' => 'amber'],
                ['label' => 'Distribution Drives', 'value' => $totalFoodDistributions, 'icon' => 'food-distributions', 'tone' => 'blue'],
                ['label' => 'Campaigns', 'value' => $totalCampaigns, 'icon' => 'campaigns', 'tone' => 'purple'],
                ['label' => 'Gallery Items', 'value' => $totalGalleryItems, 'icon' => 'gallery', 'tone' => 'teal'],
                ['label' => 'Testimonials', 'value' => $totalTestimonials, 'icon' => 'testimonials', 'tone' => 'slate'],
                ['label' => 'Users', 'value' => $totalUsers, 'icon' => 'profile', 'tone' => 'orange'],
                ['label' => 'Enquiries', 'value' => $totalEnquiries, 'icon' => 'contact-enquiries', 'tone' => 'green'],
            ],
            'impactSummary' => [
                ['label' => 'Total meals served', 'value' => $totalMealsServed],
                ['label' => 'Active campaigns', 'value' => $activeCampaigns],
                ['label' => 'People reached', 'value' => $peopleReached],
                ['label' => 'Pending enquiries', 'value' => $pendingEnquiries],
            ],
            'recentActivities' => ActivityLog::with('user')->latest()->limit(8)->get(),
        ]);
    }
}
