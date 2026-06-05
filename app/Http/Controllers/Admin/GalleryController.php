<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

    public function create()
    {
        return view('admin.gallery.form', [
            'title' => $this->moduleTitle(),
            'routePrefix' => $this->routePrefix(),
            'record' => null,
            'currentFileUrl' => null,
            'currentFilePath' => null,
            'nextSortOrder' => (Gallery::query()->max('sort_order') ?? 0) + 1,
        ]);
    }

    public function edit(int $id)
    {
        $record = $this->findRecord($id);

        return view('admin.gallery.form', [
            'title' => $this->moduleTitle(),
            'routePrefix' => $this->routePrefix(),
            'record' => $record,
            'currentFileUrl' => Gallery::resolveMediaUrl($record->file_path),
            'currentFilePath' => $record->file_path,
            'nextSortOrder' => $record->sort_order ?? ((Gallery::query()->max('sort_order') ?? 0) + 1),
        ]);
    }

    protected function rules(?Model $record = null): array
    {
        if ($record) {
            return [
                'file_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
                'sort_order' => ['nullable', 'integer', 'min:0'],
                'is_featured' => ['nullable', 'boolean'],
            ];
        }

        return [
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(null));
        $files = Arr::wrap($request->file('images'));
        $baseSortOrder = (int) ($validated['sort_order'] ?? ((Gallery::query()->max('sort_order') ?? 0) + 1));
        $isFeatured = (bool) ($validated['is_featured'] ?? false);
        $records = [];

        DB::transaction(function () use ($files, $baseSortOrder, $isFeatured, $request, &$records): void {
            foreach ($files as $index => $file) {
                if (! $file instanceof UploadedFile) {
                    continue;
                }

                $path = Storage::disk('public')->putFile('gallery', $file);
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

                $records[] = $record;

                Log::info('Gallery image stored', [
                    'request_has_file' => $request->hasFile('images'),
                    'stored_relative_path' => $path,
                    'database_path' => $record->file_path,
                    'public_url' => Gallery::resolveMediaUrl($record->file_path),
                    'file_exists' => Storage::disk('public')->exists(ltrim($record->file_path, '/')),
                ]);

                $this->activityLogger->log($this->moduleTitle(), 'created', $record, $record->toArray(), $request);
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
        $previousPath = $record->file_path;
        $newPath = null;

        if ($request->hasFile('file_path') && ($file = $request->file('file_path')) instanceof UploadedFile) {
            $newPath = Storage::disk('public')->putFile('gallery', $file);
            $data['file_path'] = $newPath;
        }

        $record->fill($data)->save();

        if ($newPath && $previousPath && $previousPath !== $newPath) {
            $this->deleteStoredFile($previousPath);
        }

        Log::info('Gallery image updated', [
            'request_has_file' => $request->hasFile('file_path'),
            'stored_relative_path' => $newPath ?? $record->file_path,
            'database_path' => $record->file_path,
            'public_url' => Gallery::resolveMediaUrl($record->file_path),
            'file_exists' => Storage::disk('public')->exists(ltrim($record->file_path, '/')),
        ]);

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
