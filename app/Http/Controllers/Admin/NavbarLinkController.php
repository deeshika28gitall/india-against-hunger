<?php

namespace App\Http\Controllers\Admin;

use App\Models\NavbarLink;
use Illuminate\Database\Eloquent\Model;

class NavbarLinkController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return NavbarLink::class;
    }

    protected function moduleTitle(): string
    {
        return 'Navbar Links';
    }

    protected function routePrefix(): string
    {
        return 'admin.navbar-links';
    }

    protected function searchable(): array
    {
        return ['label', 'url'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Label', 'path' => 'label'],
            ['label' => 'URL', 'path' => 'url', 'limit' => 42],
            ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
            ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function beforePersist(array $data, \Illuminate\Http\Request $request, ?Model $record = null): array
    {
        if (! isset($data['sort_order'])) {
            $data['sort_order'] = $record?->sort_order ?? ((NavbarLink::query()->max('sort_order') ?? -1) + 1);
        }

        return $data;
    }
}
