<?php

namespace App\Http\Controllers\Admin;

use App\Models\Statistic;
use Illuminate\Database\Eloquent\Model;

class StatisticController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return Statistic::class;
    }

    protected function moduleTitle(): string
    {
        return 'Statistics';
    }

    protected function routePrefix(): string
    {
        return 'admin.statistics';
    }

    protected function searchable(): array
    {
        return ['section_key', 'label', 'value', 'icon'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Section', 'path' => 'section_key'],
            ['label' => 'Label', 'path' => 'label'],
            ['label' => 'Value', 'path' => 'value'],
            ['label' => 'Icon', 'path' => 'icon'],
            ['label' => 'Sort Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'section_key' => ['required', 'string', 'max:255'],
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
