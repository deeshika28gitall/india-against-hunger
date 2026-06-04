<?php

namespace App\Http\Controllers\Admin;

use App\Models\Volunteer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class VolunteerController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return Volunteer::class;
    }

    protected function moduleTitle(): string
    {
        return 'Volunteers';
    }

    protected function routePrefix(): string
    {
        return 'admin.volunteers';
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

    protected function rules(?Model $record = null): array
    {
        return [
            'user_id' => ['nullable', 'exists:users,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'skills' => ['nullable', 'array'],
            'availability' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'inactive', 'pending'])],
            'joined_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
