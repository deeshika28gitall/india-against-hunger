<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class UserController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return User::class;
    }

    protected function moduleTitle(): string
    {
        return 'Users';
    }

    protected function routePrefix(): string
    {
        return 'admin.users';
    }

    protected function searchable(): array
    {
        return ['name', 'email', 'phone', 'role', 'status'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Avatar', 'path' => 'avatar_path', 'type' => 'image', 'alt' => 'User avatar'],
            ['label' => 'Name', 'path' => 'name'],
            ['label' => 'Email', 'path' => 'email'],
            ['label' => 'Phone', 'path' => 'phone'],
            ['label' => 'Role', 'path' => 'role', 'type' => 'badge', 'map' => ['admin' => ['label' => 'Admin', 'class' => 'bg-primary']]],
            [
                'label' => 'Status',
                'path' => 'status',
                'type' => 'badge',
                'map' => [
                    'active' => ['label' => 'Active', 'class' => 'bg-success'],
                    'inactive' => ['label' => 'Inactive', 'class' => 'bg-secondary'],
                ],
            ],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    protected function fileFields(): array
    {
        return ['avatar_path' => 'avatars'];
    }

    protected function formFields(?Model $record = null): array
    {
        $fields = parent::formFields($record);

        foreach ($fields as &$field) {
            if ($field['name'] === 'role') {
                $field['type'] = 'text';
                $field['value'] = 'Admin';
                $field['readonly'] = true;
            }
        }

        return $fields;
    }

    protected function beforePersist(array $data, \Illuminate\Http\Request $request, ?Model $record = null): array
    {
        $data['role'] = 'admin';

        return $data;
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($record?->getKey()),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['nullable', Rule::in(['admin'])],
            'avatar_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'password' => [$record ? 'nullable' : 'required', 'string', 'min:8', 'max:255'],
        ];
    }
}
