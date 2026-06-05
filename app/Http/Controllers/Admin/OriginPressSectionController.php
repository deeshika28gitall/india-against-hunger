<?php

namespace App\Http\Controllers\Admin;

use App\Models\OriginPressLink;
use App\Models\OriginPressSection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OriginPressSectionController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return OriginPressSection::class;
    }

    protected function moduleTitle(): string
    {
        return 'Origin / Press Section';
    }

    protected function routePrefix(): string
    {
        return 'admin.origin-press-sections';
    }

    protected function searchable(): array
    {
        return [
            'section_badge',
            'section_heading',
            'short_description',
            'story_title',
            'story_details',
        ];
    }

    protected function indexQuery(Builder $query): Builder
    {
        return $query
            ->withCount('links')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('updated_at');
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Image', 'path' => 'image_path', 'type' => 'image', 'alt' => 'Origin / Press image'],
            ['label' => 'Badge', 'path' => 'section_badge', 'limit' => 28],
            ['label' => 'Heading', 'path' => 'section_heading', 'limit' => 34],
            ['label' => 'Story Title', 'path' => 'story_title', 'limit' => 40],
            ['label' => 'Links', 'path' => 'links_count', 'type' => 'number'],
            ['label' => 'Featured', 'path' => 'is_featured', 'type' => 'boolean'],
            ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
            ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
        ];
    }

    protected function fileFields(): array
    {
        return ['image_path' => 'homepage/origin-press'];
    }

    protected function fieldLabels(): array
    {
        return ['image_path' => 'Image'];
    }

    protected function rules(?Model $record = null): array
    {
        $imageRules = $record ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'] : ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

        return [
            'section_badge' => ['nullable', 'string', 'max:255'],
            'section_heading' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'story_title' => ['required', 'string', 'max:255'],
            'story_details' => ['required', 'string'],
            'image_path' => $imageRules,
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'links' => ['nullable', 'array'],
            'links.*.id' => ['nullable', 'integer', 'exists:origin_press_links,id'],
            'links.*.label' => ['nullable', 'string', 'max:255'],
            'links.*.url' => ['nullable', 'url', 'max:2048'],
            'links.*.icon_class' => ['nullable', 'string', 'max:255'],
            'links.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'links.*.is_active' => ['nullable', 'boolean'],
        ];
    }

    public function create()
    {
        return view('admin.origin-press-sections.form', [
            'title' => $this->moduleTitle(),
            'routePrefix' => $this->routePrefix(),
            'record' => null,
            'currentFileUrl' => null,
            'currentFilePath' => null,
            'nextSortOrder' => (OriginPressSection::query()->max('sort_order') ?? 0) + 1,
            'links' => [],
        ]);
    }

    public function edit(int $id)
    {
        $record = $this->findRecord($id);
        $record->load(['links' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);

        return view('admin.origin-press-sections.form', [
            'title' => $this->moduleTitle(),
            'routePrefix' => $this->routePrefix(),
            'record' => $record,
            'currentFileUrl' => OriginPressSection::resolveMediaUrl($record->image_path),
            'currentFilePath' => $record->image_path,
            'nextSortOrder' => $record->sort_order ?? ((OriginPressSection::query()->max('sort_order') ?? 0) + 1),
            'links' => $record->links->map(fn (OriginPressLink $link): array => [
                'id' => $link->id,
                'label' => $link->label,
                'url' => $link->url,
                'icon_class' => $link->icon_class,
                'sort_order' => $link->sort_order,
                'is_active' => (bool) $link->is_active,
            ])->values()->all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(null));
        $data = $this->basePayload($validated, $request);
        $record = DB::transaction(function () use ($data, $validated, $request): OriginPressSection {
            $record = OriginPressSection::create($data);
            $this->syncLinks($record, $validated['links'] ?? []);

            return $record;
        });

        $this->logAction($request, 'created', $record);

        return redirect()
            ->route($this->routePrefix().'.index')
            ->with('success', $this->moduleTitle().' created successfully.');
    }

    public function update(Request $request, int $id)
    {
        $record = $this->findRecord($id);
        $validated = $request->validate($this->rules($record));
        $data = $this->basePayload($validated, $request, $record);

        DB::transaction(function () use ($record, $data, $validated): void {
            $record->fill($data)->save();
            $this->syncLinks($record, $validated['links'] ?? []);
        });

        $record->refresh()->load('links');
        $this->logAction($request, 'updated', $record, $data);

        return redirect()
            ->route($this->routePrefix().'.index')
            ->with('success', $this->moduleTitle().' updated successfully.');
    }

    public function destroy(int $id)
    {
        $record = $this->findRecord($id);
        $record->delete();

        $this->activityLogger->log($this->moduleTitle(), 'deleted', $record, [], request());

        return redirect()
            ->route($this->routePrefix().'.index')
            ->with('success', $this->moduleTitle().' deleted successfully.');
    }

    private function basePayload(array $validated, Request $request, ?Model $record = null): array
    {
        $data = [
            'section_badge' => $validated['section_badge'] ?? null,
            'section_heading' => $validated['section_heading'],
            'short_description' => $validated['short_description'] ?? null,
            'story_title' => $validated['story_title'],
            'story_details' => $validated['story_details'],
            'sort_order' => isset($validated['sort_order'])
                ? (int) $validated['sort_order']
                : ($record?->sort_order ?? ((OriginPressSection::query()->max('sort_order') ?? 0) + 1)),
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
        ];

        if ($request->hasFile('image_path') && ($file = $request->file('image_path')) instanceof UploadedFile) {
            $newPath = Storage::disk('public')->putFile('homepage/origin-press', $file);
            $data['image_path'] = $newPath;
        } elseif ($record) {
            $data['image_path'] = $record->image_path;
        }

        return $data;
    }

    private function syncLinks(OriginPressSection $record, array $links): void
    {
        $existingIds = [];
        $normalizedLinks = collect($links)
            ->map(function ($link, $index): array {
                $label = trim((string) data_get($link, 'label', ''));
                $url = trim((string) data_get($link, 'url', ''));
                $iconClass = trim((string) data_get($link, 'icon_class', ''));

                return [
                    'id' => data_get($link, 'id'),
                    'label' => $label,
                    'url' => $url,
                    'icon_class' => $iconClass !== '' ? $iconClass : null,
                    'sort_order' => (int) data_get($link, 'sort_order', $index),
                    'is_active' => (bool) data_get($link, 'is_active', false),
                ];
            })
            ->filter(function (array $link): bool {
                return $link['label'] !== '' || $link['url'] !== '' || $link['icon_class'] !== null;
            })
            ->values();

        foreach ($normalizedLinks as $linkData) {
            if ($linkData['url'] === '') {
                continue;
            }

            $payload = [
                'label' => $linkData['label'] !== '' ? $linkData['label'] : 'Open link',
                'url' => $linkData['url'],
                'icon_class' => $linkData['icon_class'],
                'sort_order' => $linkData['sort_order'],
                'is_active' => $linkData['is_active'],
            ];

            if (! empty($linkData['id'])) {
                $link = $record->links()->whereKey((int) $linkData['id'])->first();

                if ($link) {
                    $link->fill($payload)->save();
                    $existingIds[] = $link->id;
                    continue;
                }
            }

            $link = $record->links()->create($payload);
            $existingIds[] = $link->id;
        }

        $record->links()
            ->when($existingIds !== [], fn ($query) => $query->whereNotIn('id', $existingIds), fn ($query) => $query)
            ->delete();
    }

    private function logAction(Request $request, string $action, OriginPressSection $record, array $payload = []): void
    {
        Log::info('Origin / Press Section '.$action, [
            'record_id' => $record->id,
            'request_has_file' => $request->hasFile('image_path'),
            'stored_relative_path' => $record->image_path,
            'database_path' => $record->image_path,
            'public_url' => OriginPressSection::resolveMediaUrl($record->image_path),
            'file_exists' => $record->image_path ? Storage::disk('public')->exists(ltrim($record->image_path, '/')) : false,
            'links_count' => $record->links()->count(),
        ]);

        $this->activityLogger->log($this->moduleTitle(), $action, $record, $payload ?: $record->toArray(), $request);
    }
}
