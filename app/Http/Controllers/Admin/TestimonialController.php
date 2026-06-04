<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class TestimonialController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return Testimonial::class;
    }

    protected function moduleTitle(): string
    {
        return 'Testimonials';
    }

    protected function routePrefix(): string
    {
        return 'admin.testimonials';
    }

    protected function searchable(): array
    {
        return ['name', 'designation', 'organization', 'message'];
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Image', 'path' => 'image_path', 'type' => 'image', 'alt' => 'Testimonial photo'],
            ['label' => 'Name', 'path' => 'name'],
            ['label' => 'Designation', 'path' => 'designation'],
            ['label' => 'Organization', 'path' => 'organization'],
            ['label' => 'Rating', 'path' => 'rating', 'type' => 'number'],
            ['label' => 'Published', 'path' => 'is_published', 'type' => 'boolean'],
            ['label' => 'Published At', 'path' => 'published_at', 'type' => 'datetime'],
        ];
    }

    protected function fileFields(): array
    {
        return ['image_path' => 'testimonials'];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'image_path' => [($record ? 'nullable' : 'required'), 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
