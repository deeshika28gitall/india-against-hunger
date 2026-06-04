<?php

namespace App\Http\Controllers\Admin;

use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SettingsController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return SiteSetting::class;
    }

    protected function moduleTitle(): string
    {
        return 'Settings';
    }

    protected function routePrefix(): string
    {
        return 'admin.settings';
    }

    protected function searchable(): array
    {
        return ['group', 'key', 'type'];
    }

    protected function indexQuery(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->orderBy('group')->orderBy('sort_order')->orderBy('key');
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Group', 'path' => 'group'],
            ['label' => 'Key', 'path' => 'key'],
            ['label' => 'Value Preview', 'path' => 'value', 'limit' => 80],
            ['label' => 'Type', 'path' => 'type'],
            ['label' => 'Public', 'path' => 'is_public', 'type' => 'boolean'],
            ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Updated At', 'path' => 'updated_at', 'type' => 'datetime'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'group' => ['required', 'string', 'max:100'],
            'key' => ['required', 'string', 'max:255'],
            'value' => ['nullable'],
            'type' => ['nullable', 'string', 'max:50'],
            'is_public' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function beforePersist(array $data, Request $request, ?Model $record = null): array
    {
        if (is_array($data['value'] ?? null)) {
            $data['value'] = json_encode($data['value'], JSON_UNESCAPED_UNICODE);
            $data['type'] = $data['type'] ?: 'json';
        }

        return $data;
    }
}
