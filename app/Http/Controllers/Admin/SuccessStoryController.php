<?php

namespace App\Http\Controllers\Admin;

use App\Models\SuccessStory;
use Illuminate\Database\Eloquent\Model;

class SuccessStoryController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return SuccessStory::class;
    }

    protected function moduleTitle(): string
    {
        return 'Success Stories';
    }

    protected function routePrefix(): string
    {
        return 'admin.success-stories';
    }

    protected function searchable(): array
    {
        return ['title', 'summary', 'story'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Image', 'path' => 'image_path', 'type' => 'image', 'alt' => 'Success story image'],
            ['label' => 'Title', 'path' => 'title'],
            ['label' => 'Summary', 'path' => 'summary'],
            ['label' => 'Featured', 'path' => 'is_featured', 'type' => 'boolean'],
            ['label' => 'Published At', 'path' => 'published_at', 'type' => 'datetime'],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    protected function fileFields(): array
    {
        return ['image_path' => 'homepage/success-stories'];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'story' => ['required', 'string'],
            'image_path' => [($record ? 'nullable' : 'required'), 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }
}
