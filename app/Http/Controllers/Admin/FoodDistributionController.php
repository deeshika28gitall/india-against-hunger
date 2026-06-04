<?php

namespace App\Http\Controllers\Admin;

use App\Models\FoodDistribution;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class FoodDistributionController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return FoodDistribution::class;
    }

    protected function moduleTitle(): string
    {
        return 'Food Distribution';
    }

    protected function routePrefix(): string
    {
        return 'admin.food-distributions';
    }

    protected function searchable(): array
    {
        return ['location', 'distribution_type', 'status'];
    }

    protected function indexQuery(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->with(['campaign', 'beneficiary', 'conductor'])->latest();
    }

    protected function tableColumns(?Model $record = null): array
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

    protected function rules(?Model $record = null): array
    {
        return [
            'campaign_id' => ['nullable', 'exists:campaigns,id'],
            'beneficiary_id' => ['nullable', 'exists:beneficiaries,id'],
            'conducted_by_user_id' => ['nullable', 'exists:users,id'],
            'distribution_date' => ['nullable', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'distribution_type' => ['nullable', 'string', 'max:100'],
            'total_beneficiaries' => ['nullable', 'integer', 'min:0'],
            'total_meals' => ['nullable', 'integer', 'min:0'],
            'food_items' => ['nullable', 'array'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['file', 'max:10240'],
            'status' => ['nullable', Rule::in(['planned', 'ongoing', 'completed', 'cancelled'])],
            'notes' => ['nullable', 'string'],
        ];
    }

    protected function beforePersist(array $data, Request $request, ?Model $record = null): array
    {
        if ($request->hasFile('documents')) {
            $data['documents'] = collect($request->file('documents'))
                ->map(fn ($file) => $file->store('food-distributions/documents', 'public'))
                ->filter()
                ->values()
                ->all();
        }

        return $data;
    }
}
