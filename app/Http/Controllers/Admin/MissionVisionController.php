<?php

namespace App\Http\Controllers\Admin;

use App\Models\MissionVision;
use Illuminate\Database\Eloquent\Model;

class MissionVisionController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return MissionVision::class;
    }

    protected function moduleTitle(): string
    {
        return 'Mission & Vision';
    }

    protected function routePrefix(): string
    {
        return 'admin.mission-visions';
    }

    protected function searchable(): array
    {
        return ['section_key', 'title', 'content', 'icon'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Section', 'path' => 'section_key'],
            ['label' => 'Title', 'path' => 'title'],
            ['label' => 'Content', 'path' => 'content'],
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
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
