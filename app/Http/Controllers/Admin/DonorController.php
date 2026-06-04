<?php

namespace App\Http\Controllers\Admin;

use App\Models\Donor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class DonorController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return Donor::class;
    }

    protected function moduleTitle(): string
    {
        return 'Donors';
    }

    protected function routePrefix(): string
    {
        return 'admin.donors';
    }

    protected function searchable(): array
    {
        return ['full_name', 'organization_name', 'phone', 'email', 'city', 'state', 'status'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Name', 'path' => 'full_name'],
            ['label' => 'Organization', 'path' => 'organization_name'],
            ['label' => 'Phone', 'path' => 'phone'],
            ['label' => 'Email', 'path' => 'email'],
            ['label' => 'City', 'path' => 'city'],
            [
                'label' => 'Status',
                'path' => 'status',
                'type' => 'badge',
                'map' => [
                    'active' => ['label' => 'Active', 'class' => 'bg-success'],
                    'inactive' => ['label' => 'Inactive', 'class' => 'bg-secondary'],
                    'verified' => ['label' => 'Verified', 'class' => 'bg-primary'],
                    'pending' => ['label' => 'Pending', 'class' => 'bg-warning text-dark'],
                ],
            ],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'donor_type' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['active', 'inactive', 'verified', 'pending'])],
            'notes' => ['nullable', 'string'],
        ];
    }
}
