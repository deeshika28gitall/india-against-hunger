<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\FoodDonation;
use App\Models\FoodDistribution;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index()
    {
        return view('admin.reports.index', [
            'reportTypes' => [
                'donation' => 'Donation Reports',
                'volunteer' => 'Volunteer Reports',
                'distribution' => 'Distribution Reports',
                'campaign' => 'Campaign Reports',
            ],
        ]);
    }

    public function donations(Request $request)
    {
        $query = FoodDonation::with(['donor', 'campaign', 'receiver'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('campaign_id')) {
            $query->where('campaign_id', $request->integer('campaign_id'));
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        $records = $query->paginate(20)->withQueryString();

        return view('admin.reports.show', $this->reportPayload(
            title: 'Donation Reports',
            records: $records,
            columns: $this->donationColumns(),
            summaryCards: [
                ['label' => 'Total Donations', 'value' => FoodDonation::count(), 'tone' => 'primary'],
                ['label' => 'Total Quantity', 'value' => (string) FoodDonation::sum('quantity'), 'tone' => 'success'],
                ['label' => 'Pending', 'value' => FoodDonation::where('status', 'pending')->count(), 'tone' => 'warning'],
                ['label' => 'Completed', 'value' => FoodDonation::where('status', 'completed')->count(), 'tone' => 'info'],
            ],
            filters: [
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'value' => $request->string('status')->toString(), 'options' => ['pending' => 'Pending', 'scheduled' => 'Scheduled', 'received' => 'Received', 'rejected' => 'Rejected', 'completed' => 'Completed']],
                ['name' => 'campaign_id', 'label' => 'Campaign ID', 'type' => 'number', 'value' => $request->input('campaign_id')],
                ['name' => 'from', 'label' => 'From Date', 'type' => 'date', 'value' => $request->input('from')],
                ['name' => 'to', 'label' => 'To Date', 'type' => 'date', 'value' => $request->input('to')],
            ],
            analytics: [
                ['label' => 'Average Quantity', 'value' => number_format((float) FoodDonation::avg('quantity'), 2)],
                ['label' => 'Latest Status Mix', 'value' => $this->statusBreakdown(FoodDonation::class)],
            ],
        ));
    }

    public function volunteers(Request $request)
    {
        $query = Volunteer::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%'.$request->string('city')->trim().toString().'%');
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        $records = $query->paginate(20)->withQueryString();

        return view('admin.reports.show', $this->reportPayload(
            title: 'Volunteer Reports',
            records: $records,
            columns: $this->volunteerColumns(),
            summaryCards: [
                ['label' => 'Total Volunteers', 'value' => Volunteer::count(), 'tone' => 'primary'],
                ['label' => 'Active', 'value' => Volunteer::where('status', 'active')->count(), 'tone' => 'success'],
                ['label' => 'Pending', 'value' => Volunteer::where('status', 'pending')->count(), 'tone' => 'warning'],
                ['label' => 'Inactive', 'value' => Volunteer::where('status', 'inactive')->count(), 'tone' => 'secondary'],
            ],
            filters: [
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'value' => $request->string('status')->toString(), 'options' => ['active' => 'Active', 'inactive' => 'Inactive', 'pending' => 'Pending']],
                ['name' => 'city', 'label' => 'City', 'type' => 'text', 'value' => $request->input('city')],
                ['name' => 'from', 'label' => 'From Date', 'type' => 'date', 'value' => $request->input('from')],
                ['name' => 'to', 'label' => 'To Date', 'type' => 'date', 'value' => $request->input('to')],
            ],
            analytics: [
                ['label' => 'Unique Cities', 'value' => (string) Volunteer::query()->whereNotNull('city')->distinct()->count('city')],
                ['label' => 'Top City', 'value' => (string) (Volunteer::selectRaw('city, count(*) as total')->whereNotNull('city')->groupBy('city')->orderByDesc('total')->value('city') ?? 'N/A')],
            ],
        ));
    }

    public function distributions(Request $request)
    {
        $query = FoodDistribution::with(['campaign', 'beneficiary', 'conductor'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('campaign_id')) {
            $query->where('campaign_id', $request->integer('campaign_id'));
        }

        if ($request->filled('from')) {
            $query->whereDate('distribution_date', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('distribution_date', '<=', $request->date('to'));
        }

        $records = $query->paginate(20)->withQueryString();

        return view('admin.reports.show', $this->reportPayload(
            title: 'Distribution Reports',
            records: $records,
            columns: $this->distributionColumns(),
            summaryCards: [
                ['label' => 'Total Drives', 'value' => FoodDistribution::count(), 'tone' => 'primary'],
                ['label' => 'Meals Served', 'value' => (string) FoodDistribution::sum('total_meals'), 'tone' => 'success'],
                ['label' => 'Beneficiaries', 'value' => (string) FoodDistribution::sum('total_beneficiaries'), 'tone' => 'info'],
                ['label' => 'Completed', 'value' => FoodDistribution::where('status', 'completed')->count(), 'tone' => 'warning'],
            ],
            filters: [
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'value' => $request->string('status')->toString(), 'options' => ['planned' => 'Planned', 'ongoing' => 'Ongoing', 'completed' => 'Completed', 'cancelled' => 'Cancelled']],
                ['name' => 'campaign_id', 'label' => 'Campaign ID', 'type' => 'number', 'value' => $request->input('campaign_id')],
                ['name' => 'from', 'label' => 'From Date', 'type' => 'date', 'value' => $request->input('from')],
                ['name' => 'to', 'label' => 'To Date', 'type' => 'date', 'value' => $request->input('to')],
            ],
            analytics: [
                ['label' => 'Average Meals', 'value' => number_format((float) FoodDistribution::avg('total_meals'), 2)],
                ['label' => 'Average Beneficiaries', 'value' => number_format((float) FoodDistribution::avg('total_beneficiaries'), 2)],
            ],
        ));
    }

    public function campaigns(Request $request)
    {
        $query = Campaign::withCount(['foodDonations', 'foodDistributions'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        $records = $query->paginate(20)->withQueryString();

        return view('admin.reports.show', $this->reportPayload(
            title: 'Campaign Reports',
            records: $records,
            columns: $this->campaignColumns(),
            summaryCards: [
                ['label' => 'Total Campaigns', 'value' => Campaign::count(), 'tone' => 'primary'],
                ['label' => 'Active', 'value' => Campaign::where('status', 'active')->count(), 'tone' => 'success'],
                ['label' => 'Completed', 'value' => Campaign::where('status', 'completed')->count(), 'tone' => 'info'],
                ['label' => 'Total Collected', 'value' => (string) Campaign::sum('collected_amount'), 'tone' => 'warning'],
            ],
            filters: [
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'value' => $request->string('status')->toString(), 'options' => ['draft' => 'Draft', 'active' => 'Active', 'completed' => 'Completed', 'paused' => 'Paused']],
                ['name' => 'from', 'label' => 'From Date', 'type' => 'date', 'value' => $request->input('from')],
                ['name' => 'to', 'label' => 'To Date', 'type' => 'date', 'value' => $request->input('to')],
            ],
            analytics: [
                ['label' => 'Average Collection', 'value' => number_format((float) Campaign::avg('collected_amount'), 2)],
                ['label' => 'Average Goal', 'value' => number_format((float) Campaign::avg('goal_amount'), 2)],
            ],
        ));
    }

    private function reportPayload(string $title, $records, array $columns, array $summaryCards, array $filters, array $analytics): array
    {
        return [
            'title' => $title,
            'records' => $records,
            'columns' => $columns,
            'summaryCards' => $summaryCards,
            'filters' => $filters,
            'analytics' => $analytics,
        ];
    }

    private function donationColumns(): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Title', 'path' => 'title'],
            ['label' => 'Donor', 'path' => 'donor.full_name'],
            ['label' => 'Campaign', 'path' => 'campaign.title'],
            ['label' => 'Quantity', 'path' => 'quantity', 'type' => 'number'],
            ['label' => 'Unit', 'path' => 'quantity_unit'],
            [
                'label' => 'Status',
                'path' => 'status',
                'type' => 'badge',
                'map' => [
                    'pending' => ['label' => 'Pending', 'class' => 'bg-warning text-dark'],
                    'scheduled' => ['label' => 'Scheduled', 'class' => 'bg-info text-dark'],
                    'received' => ['label' => 'Received', 'class' => 'bg-primary'],
                    'rejected' => ['label' => 'Rejected', 'class' => 'bg-danger'],
                    'completed' => ['label' => 'Completed', 'class' => 'bg-success'],
                ],
            ],
            ['label' => 'Pickup Date', 'path' => 'pickup_date', 'type' => 'date'],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    private function volunteerColumns(): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Name', 'path' => 'full_name'],
            ['label' => 'Phone', 'path' => 'phone'],
            ['label' => 'Email', 'path' => 'email'],
            ['label' => 'City', 'path' => 'city'],
            ['label' => 'State', 'path' => 'state'],
            [
                'label' => 'Status',
                'path' => 'status',
                'type' => 'badge',
                'map' => [
                    'active' => ['label' => 'Active', 'class' => 'bg-success'],
                    'inactive' => ['label' => 'Inactive', 'class' => 'bg-secondary'],
                    'pending' => ['label' => 'Pending', 'class' => 'bg-warning text-dark'],
                ],
            ],
            ['label' => 'Joined At', 'path' => 'joined_at', 'type' => 'date'],
        ];
    }

    private function distributionColumns(): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Date', 'path' => 'distribution_date', 'type' => 'date'],
            ['label' => 'Location', 'path' => 'location'],
            ['label' => 'Campaign', 'path' => 'campaign.title'],
            ['label' => 'Beneficiary', 'path' => 'beneficiary.full_name'],
            ['label' => 'Meals', 'path' => 'total_meals', 'type' => 'number'],
            ['label' => 'People', 'path' => 'total_beneficiaries', 'type' => 'number'],
            [
                'label' => 'Status',
                'path' => 'status',
                'type' => 'badge',
                'map' => [
                    'planned' => ['label' => 'Planned', 'class' => 'bg-secondary'],
                    'ongoing' => ['label' => 'Ongoing', 'class' => 'bg-info text-dark'],
                    'completed' => ['label' => 'Completed', 'class' => 'bg-success'],
                    'cancelled' => ['label' => 'Cancelled', 'class' => 'bg-danger'],
                ],
            ],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    private function campaignColumns(): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Banner', 'path' => 'banner_path', 'type' => 'image', 'alt' => 'Campaign banner'],
            ['label' => 'Title', 'path' => 'title'],
            ['label' => 'Goal', 'path' => 'goal_amount', 'type' => 'money'],
            ['label' => 'Collected', 'path' => 'collected_amount', 'type' => 'money'],
            ['label' => 'Donations', 'path' => 'food_donations_count', 'type' => 'count'],
            ['label' => 'Drives', 'path' => 'food_distributions_count', 'type' => 'count'],
            [
                'label' => 'Status',
                'path' => 'status',
                'type' => 'badge',
                'map' => [
                    'draft' => ['label' => 'Draft', 'class' => 'bg-secondary'],
                    'active' => ['label' => 'Active', 'class' => 'bg-success'],
                    'completed' => ['label' => 'Completed', 'class' => 'bg-primary'],
                    'paused' => ['label' => 'Paused', 'class' => 'bg-warning text-dark'],
                ],
            ],
            ['label' => 'Start Date', 'path' => 'start_date', 'type' => 'date'],
            ['label' => 'End Date', 'path' => 'end_date', 'type' => 'date'],
        ];
    }

    private function statusBreakdown(string $modelClass): string
    {
        $statuses = $modelClass::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->orderByDesc('total')
            ->limit(3)
            ->pluck('total', 'status');

        if ($statuses->isEmpty()) {
            return 'No data yet';
        }

        return $statuses->map(fn ($total, $status) => ucfirst((string) $status).': '.$total)->implode(', ');
    }
}
