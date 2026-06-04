<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactEnquiry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ContactEnquiryController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return ContactEnquiry::class;
    }

    protected function moduleTitle(): string
    {
        return 'Contact Enquiries';
    }

    protected function routePrefix(): string
    {
        return 'admin.contact-enquiries';
    }

    protected function searchable(): array
    {
        return ['name', 'email', 'phone', 'subject', 'status'];
    }

    protected function indexQuery(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->with(['handler'])->latest();
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Name', 'path' => 'name'],
            ['label' => 'Email', 'path' => 'email'],
            ['label' => 'Phone', 'path' => 'phone'],
            ['label' => 'Subject', 'path' => 'subject'],
            [
                'label' => 'Status',
                'path' => 'status',
                'type' => 'badge',
                'map' => [
                    'new' => ['label' => 'New', 'class' => 'bg-warning text-dark'],
                    'in_progress' => ['label' => 'In Progress', 'class' => 'bg-info text-dark'],
                    'closed' => ['label' => 'Closed', 'class' => 'bg-success'],
                ],
            ],
            ['label' => 'Replied At', 'path' => 'replied_at', 'type' => 'datetime'],
            ['label' => 'Handled By', 'path' => 'handler.name'],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'status' => ['nullable', Rule::in(['new', 'in_progress', 'closed'])],
            'replied_at' => ['nullable', 'date'],
            'handled_by_user_id' => ['nullable', 'exists:users,id'],
        ];
    }
}
