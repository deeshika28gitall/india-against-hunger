<?php

namespace App\Http\Controllers\Admin;

use App\Models\FoodDonation;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class FoodDonationController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return FoodDonation::class;
    }

    protected function moduleTitle(): string
    {
        return 'Food Donations';
    }

    protected function routePrefix(): string
    {
        return 'admin.food-donations';
    }

    protected function searchable(): array
    {
        return ['title', 'donation_type', 'food_category', 'status'];
    }

    protected function indexQuery(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->with(['donor', 'campaign', 'receiver'])->latest();
    }

    protected function tableColumns(?Model $record = null): array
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

    protected function rules(?Model $record = null): array
    {
        return [
            'donor_id' => ['nullable', 'exists:donors,id'],
            'campaign_id' => ['nullable', 'exists:campaigns,id'],
            'title' => ['required', 'string', 'max:255'],
            'donation_type' => ['nullable', 'string', 'max:100'],
            'food_category' => ['nullable', 'string', 'max:100'],
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'quantity_unit' => ['nullable', 'string', 'max:50'],
            'pickup_address' => ['nullable', 'string'],
            'pickup_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date'],
            'status' => ['nullable', Rule::in(['pending', 'scheduled', 'received', 'rejected', 'completed'])],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['file', 'max:10240'],
            'notes' => ['nullable', 'string'],
            'received_by_user_id' => ['nullable', 'exists:users,id'],
        ];
    }

    protected function beforePersist(array $data, Request $request, ?Model $record = null): array
    {
        if ($request->hasFile('documents')) {
            $data['documents'] = collect($request->file('documents'))
                ->map(fn ($file) => $file->store('food-donations/documents', 'public'))
                ->filter()
                ->values()
                ->all();
        }

        return $data;
    }
}
