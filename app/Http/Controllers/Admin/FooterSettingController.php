<?php

namespace App\Http\Controllers\Admin;

use App\Models\FooterSetting;
use Illuminate\Database\Eloquent\Model;

class FooterSettingController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return FooterSetting::class;
    }

    protected function moduleTitle(): string
    {
        return 'Footer Settings';
    }

    protected function routePrefix(): string
    {
        return 'admin.footer-settings';
    }

    protected function searchable(): array
    {
        return ['site_name', 'description', 'contact_email', 'contact_phone', 'address', 'copyright_text'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Logo', 'path' => 'logo_path', 'type' => 'image', 'alt' => 'Footer logo'],
            ['label' => 'Site Name', 'path' => 'site_name'],
            ['label' => 'Email', 'path' => 'contact_email', 'limit' => 30],
            ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
            ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Updated At', 'path' => 'updated_at', 'type' => 'datetime'],
        ];
    }

    protected function fileFields(): array
    {
        return ['logo_path' => 'site/footer'];
    }

    protected function fieldLabels(): array
    {
        return ['logo_path' => 'Footer Logo'];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'logo_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'site_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'copyright_text' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function beforePersist(array $data, \Illuminate\Http\Request $request, ?Model $record = null): array
    {
        if (! isset($data['sort_order'])) {
            $data['sort_order'] = $record?->sort_order ?? ((FooterSetting::query()->max('sort_order') ?? -1) + 1);
        }

        return $data;
    }
}
