<?php

namespace App\Http\Controllers\Admin;

use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Model;

class SocialLinkController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return SocialLink::class;
    }

    protected function moduleTitle(): string
    {
        return 'Social Links';
    }

    protected function routePrefix(): string
    {
        return 'admin.social-links';
    }

    protected function searchable(): array
    {
        return ['platform_name', 'icon_class', 'url'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Platform', 'path' => 'platform_name'],
            ['label' => 'Icon/Class', 'path' => 'icon_class', 'limit' => 30],
            ['label' => 'URL', 'path' => 'url', 'limit' => 42],
            ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
            ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'platform_name' => ['required', 'string', 'max:255'],
            'icon_class' => ['nullable', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function beforePersist(array $data, \Illuminate\Http\Request $request, ?Model $record = null): array
    {
        if (! isset($data['sort_order'])) {
            $data['sort_order'] = $record?->sort_order ?? ((SocialLink::query()->max('sort_order') ?? -1) + 1);
        }

        return $data;
    }
}
