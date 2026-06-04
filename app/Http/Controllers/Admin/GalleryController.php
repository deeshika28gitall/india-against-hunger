<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class GalleryController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return Gallery::class;
    }

    protected function moduleTitle(): string
    {
        return 'Gallery';
    }

    protected function routePrefix(): string
    {
        return 'admin.gallery';
    }

    protected function searchable(): array
    {
        return ['title', 'media_type', 'caption'];
    }

    protected function indexQuery(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->with(['uploader'])->latest();
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Thumbnail', 'path' => 'file_path', 'type' => 'image', 'alt' => 'Gallery item'],
            ['label' => 'Title', 'path' => 'title'],
            ['label' => 'Media Type', 'path' => 'media_type', 'type' => 'badge', 'map' => [
                'image' => ['label' => 'Image', 'class' => 'bg-info text-dark'],
                'document' => ['label' => 'Document', 'class' => 'bg-secondary'],
                'video' => ['label' => 'Video', 'class' => 'bg-primary'],
            ]],
            ['label' => 'Caption', 'path' => 'caption'],
            ['label' => 'Featured', 'path' => 'is_featured', 'type' => 'boolean'],
            ['label' => 'Sort Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Uploaded By', 'path' => 'uploader.name'],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    protected function fileFields(): array
    {
        return ['file_path' => 'gallery'];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'media_type' => ['required', Rule::in(['image', 'document', 'video'])],
            'file_path' => [($record ? 'nullable' : 'required'), 'file', 'max:10240'],
            'caption' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'uploaded_by_user_id' => ['nullable', 'exists:users,id'],
        ];
    }
}
