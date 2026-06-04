<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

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
        return ['title'];
    }

    protected function indexQuery(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->orderBy('sort_order')->latest('id');
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Image', 'path' => 'file_path', 'type' => 'image', 'alt' => 'Gallery image'],
            ['label' => 'Featured', 'path' => 'is_featured', 'type' => 'badge', 'map' => [
                '1' => ['label' => 'Featured', 'class' => 'bg-success'],
                '0' => ['label' => 'Regular', 'class' => 'bg-secondary'],
            ]],
            ['label' => 'Sort Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    protected function formFields(?Model $record = null): array
    {
        return [
            [
                'name' => 'file_path',
                'label' => $record ? 'Replace Image' : 'Gallery Images',
                'type' => $record ? 'file' : 'files',
                'value' => $record?->getAttribute('file_path'),
                'required' => ! (bool) $record,
                'rules' => $record
                    ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240']
                    : ['required', 'array', 'min:1'],
                'accept' => 'image/*',
            ],
            [
                'name' => 'is_featured',
                'label' => 'Is Featured',
                'type' => 'boolean',
                'value' => (bool) $record?->getAttribute('is_featured'),
                'required' => false,
                'rules' => ['nullable', 'boolean'],
            ],
            [
                'name' => 'sort_order',
                'label' => 'Sort Order',
                'type' => 'number',
                'value' => $record?->getAttribute('sort_order') ?? ((Gallery::query()->max('sort_order') ?? 0) + 1),
                'required' => false,
                'rules' => ['nullable', 'integer', 'min:0'],
            ],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        $rules = [
            'file_path' => $record
                ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240']
                : ['required', 'array', 'min:1'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
        ];

        if (! $record) {
            $rules['file_path.*'] = ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'];
        }

        return $rules;
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(null));
        $files = Arr::wrap($request->file('file_path'));
        $baseSortOrder = (int) ($validated['sort_order'] ?? ((Gallery::query()->max('sort_order') ?? 0) + 1));
        $isFeatured = (bool) ($validated['is_featured'] ?? false);
        $records = [];

        DB::transaction(function () use ($files, $baseSortOrder, $isFeatured, $request, &$records): void {
            foreach ($files as $index => $file) {
                if (! $file instanceof UploadedFile) {
                    continue;
                }

                $path = $this->storeFile($file, 'gallery');
                $title = Str::headline(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'Gallery Image';

                $record = Gallery::create([
                    'title' => $title,
                    'media_type' => 'image',
                    'file_path' => $path,
                    'caption' => null,
                    'sort_order' => $baseSortOrder + $index,
                    'is_featured' => $isFeatured,
                    'uploaded_by_user_id' => Auth::id(),
                ]);

                $this->activityLogger->log($this->moduleTitle(), 'created', $record, $record->toArray(), $request);
                $records[] = $record;
            }
        });

        return redirect()
            ->route($this->routePrefix().'.index')
            ->with('success', count($records) > 1 ? 'Gallery images created successfully.' : 'Gallery image created successfully.');
    }

    public function update(Request $request, int $id)
    {
        $record = $this->findRecord($id);
        $validated = $request->validate($this->rules($record));
        $data = [
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'sort_order' => (int) ($validated['sort_order'] ?? $record->sort_order),
        ];

        if ($request->hasFile('file_path') && ($file = $request->file('file_path')) instanceof UploadedFile) {
            $this->deleteStoredFile($record->file_path);

            $data['file_path'] = $this->storeFile($file, 'gallery');
            $data['title'] = Str::headline(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: $record->title;
            $data['media_type'] = 'image';
            $data['caption'] = null;
        }

        $record->fill($data)->save();
        $this->activityLogger->log($this->moduleTitle(), 'updated', $record, $data, $request);

        return redirect()
            ->route($this->routePrefix().'.index')
            ->with('success', $this->moduleTitle().' updated successfully.');
    }

    public function destroy(int $id)
    {
        $record = $this->findRecord($id);
        $this->deleteStoredFile($record->file_path);
        $record->delete();

        $this->activityLogger->log($this->moduleTitle(), 'deleted', $record, [], request());

        return redirect()
            ->route($this->routePrefix().'.index')
            ->with('success', $this->moduleTitle().' deleted successfully.');
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        $storedPath = ltrim($path, '/');

        if (Storage::disk('public')->exists($storedPath)) {
            Storage::disk('public')->delete($storedPath);
        }
    }
}
