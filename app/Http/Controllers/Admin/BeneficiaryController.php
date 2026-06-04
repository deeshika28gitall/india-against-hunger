<?php

namespace App\Http\Controllers\Admin;

use App\Models\Beneficiary;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class BeneficiaryController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return Beneficiary::class;
    }

    protected function moduleTitle(): string
    {
        return 'Beneficiaries';
    }

    protected function routePrefix(): string
    {
        return 'admin.beneficiaries';
    }

    protected function searchable(): array
    {
        return ['full_name', 'phone', 'email', 'city', 'state', 'status'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Name', 'path' => 'full_name'],
            ['label' => 'Category', 'path' => 'category'],
            ['label' => 'Phone', 'path' => 'phone'],
            ['label' => 'City', 'path' => 'city'],
            ['label' => 'State', 'path' => 'state'],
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
            'category' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', 'string', 'max:20'],
            'age_group' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'needs' => ['nullable', 'string'],
            'family_size' => ['nullable', 'integer', 'min:1'],
            'status' => ['nullable', Rule::in(['active', 'inactive', 'verified', 'pending'])],
            'notes' => ['nullable', 'string'],
        ];
    }
}
