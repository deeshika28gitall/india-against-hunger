<?php

namespace App\Http\Controllers\Admin;

use App\Models\NavbarSetting;
use Illuminate\Database\Eloquent\Model;

class NavbarSettingController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return NavbarSetting::class;
    }

    protected function moduleTitle(): string
    {
        return 'Navbar Settings';
    }

    protected function routePrefix(): string
    {
        return 'admin.navbar-settings';
    }

    protected function searchable(): array
    {
        return ['site_name', 'tagline'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Logo', 'path' => 'logo_path', 'type' => 'image', 'alt' => 'Navbar logo'],
            ['label' => 'Site Name', 'path' => 'site_name'],
            ['label' => 'Tagline', 'path' => 'tagline', 'limit' => 40],
            ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
            ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Updated At', 'path' => 'updated_at', 'type' => 'datetime'],
        ];
    }

    protected function fileFields(): array
    {
        return ['logo_path' => 'site/navbar'];
    }

    protected function fieldLabels(): array
    {
        return ['logo_path' => 'Logo Image'];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'logo_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'site_name' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function beforePersist(array $data, \Illuminate\Http\Request $request, ?Model $record = null): array
    {
        if (! isset($data['sort_order'])) {
            $data['sort_order'] = $record?->sort_order ?? ((NavbarSetting::query()->max('sort_order') ?? -1) + 1);
        }

        $siteName = $request->exists('site_name') ? $request->input('site_name') : ($data['site_name'] ?? '');
        $data['site_name'] = is_string($siteName) ? trim($siteName) : '';

        return $data;
    }
}
