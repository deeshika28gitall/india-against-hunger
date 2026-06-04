<?php

namespace App\Http\Controllers\Admin;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class CampaignController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return Campaign::class;
    }

    protected function moduleTitle(): string
    {
        return 'Campaigns';
    }

    protected function routePrefix(): string
    {
        return 'admin.campaigns';
    }

    protected function searchable(): array
    {
        return ['title', 'slug', 'status'];
    }

    protected function indexQuery(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->withCount(['foodDonations', 'foodDistributions'])->latest();
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Banner', 'path' => 'banner_path', 'type' => 'image', 'alt' => 'Campaign banner'],
            ['label' => 'Title', 'path' => 'title'],
            ['label' => 'Slug', 'path' => 'slug'],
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

    protected function fileFields(): array
    {
        return ['banner_path' => 'campaigns'];
    }

    protected function beforePersist(array $data, \Illuminate\Http\Request $request, ?Model $record = null): array
    {
        if (empty($data['slug']) && ! empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        return $data;
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('campaigns', 'slug')->ignore($record?->getKey()),
            ],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'goal_amount' => ['nullable', 'numeric', 'min:0'],
            'collected_amount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::in(['draft', 'active', 'completed', 'paused'])],
            'banner_path' => [($record ? 'nullable' : 'required'), 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
