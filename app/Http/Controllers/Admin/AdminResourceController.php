<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class AdminResourceController extends Controller
{
    public function __construct(protected ActivityLogger $activityLogger)
    {
    }

    abstract protected function modelClass(): string;

    abstract protected function moduleTitle(): string;

    abstract protected function routePrefix(): string;

    abstract protected function rules(?Model $record = null): array;

    protected function searchable(): array
    {
        return [];
    }

    protected function indexQuery(Builder $query): Builder
    {
        return $query->latest();
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [];
    }

    protected function tableEmptyMessage(): string
    {
        return 'No records found.';
    }

    protected function fileFields(): array
    {
        return [];
    }

    protected function fieldLabels(): array
    {
        return [];
    }

    protected function beforePersist(array $data, Request $request, ?Model $record = null): array
    {
        return $data;
    }

    public function index(Request $request)
    {
        $modelClass = $this->modelClass();
        $query = $this->indexQuery($modelClass::query());

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($builder) use ($search): void {
                foreach ($this->searchable() as $column) {
                    $builder->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        $records = $query->paginate(20)->withQueryString();

        return view('admin.resources.index', [
            'title' => $this->moduleTitle(),
            'routePrefix' => $this->routePrefix(),
            'records' => $records,
            'search' => $search ?? '',
            'columns' => $this->tableColumns(),
            'emptyMessage' => $this->tableEmptyMessage(),
        ]);
    }

    public function create()
    {
        return view('admin.resources.form', [
            'title' => $this->moduleTitle(),
            'routePrefix' => $this->routePrefix(),
            'record' => null,
            'formFields' => $this->formFields(),
        ]);
    }

    public function store(Request $request)
    {
        $record = $this->persist($request);

        return redirect()
            ->route($this->routePrefix().'.index')
            ->with('success', $this->moduleTitle().' created successfully.');
    }

    public function edit(int $id)
    {
        $record = $this->findRecord($id);

        return view('admin.resources.form', [
            'title' => $this->moduleTitle(),
            'routePrefix' => $this->routePrefix(),
            'record' => $record,
            'formFields' => $this->formFields($record),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $record = $this->findRecord($id);
        $this->persist($request, $record);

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

    protected function persist(Request $request, ?Model $record = null): Model
    {
        $modelClass = $this->modelClass();
        $this->normalizeInput($request);
        $validated = $request->validate($this->rules($record));
        $data = Arr::where($validated, fn ($value) => $value !== null);
        $data = $this->handleFiles($data, $request);
        $data = $this->beforePersist($data, $request, $record);

        if ($record) {
            $record->fill($data)->save();
            $this->activityLogger->log($this->moduleTitle(), 'updated', $record, $data, $request);

            return $record;
        }

        /** @var Model $record */
        $record = $modelClass::create($data);
        $this->activityLogger->log($this->moduleTitle(), 'created', $record, $data, $request);

        return $record;
    }

    protected function handleFiles(array $data, Request $request): array
    {
        foreach ($this->fileFields() as $field => $directory) {
            if ($request->hasFile($field)) {
                $data[$field] = $this->storeFile($request->file($field), $directory);
            }
        }

        return $data;
    }

    protected function storeFile(UploadedFile $file, string $directory): string
    {
        return Storage::disk('public')->putFile($directory, $file);
    }

    protected function findRecord(int $id): Model
    {
        $modelClass = $this->modelClass();

        return $modelClass::query()->findOrFail($id);
    }

    protected function formFields(?Model $record = null): array
    {
        $fields = [];

        foreach ($this->rules($record) as $name => $rules) {
            if (str_contains($name, '.*')) {
                continue;
            }

            $ruleList = Arr::wrap($rules);
            $fields[] = [
                'name' => $name,
                'label' => $this->fieldLabels()[$name] ?? $this->guessFieldLabel($name),
                'type' => $this->guessFieldType($name, $ruleList, $record),
                'value' => $record?->getAttribute($name),
                'required' => ! in_array('nullable', $ruleList, true),
                'rules' => $ruleList,
            ];
        }

        return $fields;
    }

    protected function guessFieldLabel(string $name): string
    {
        $labelOverrides = [
            'image_path' => 'Image',
            'logo_path' => 'Logo',
            'thumbnail_path' => 'Thumbnail',
            'avatar_path' => 'Avatar',
            'photo_path' => 'Photo',
        ];

        if (isset($labelOverrides[$name])) {
            return $labelOverrides[$name];
        }

        if (str_contains($name, 'image')) {
            return 'Image';
        }

        if (str_contains($name, 'logo')) {
            return 'Logo';
        }

        if (str_contains($name, 'thumbnail')) {
            return 'Thumbnail';
        }

        if (str_contains($name, 'avatar')) {
            return 'Avatar';
        }

        return Str::headline(str_replace('_', ' ', $name));
    }

    protected function guessFieldType(string $name, array $rules, ?Model $record = null): string
    {
        $ruleText = implode('|', array_filter($rules, 'is_string'));
        $nestedRules = $this->rules($record);
        $hasNestedFileRules = collect($nestedRules)
            ->filter(fn ($value, $key) => str_starts_with((string) $key, $name.'.'))
            ->contains(function ($value): bool {
                return str_contains(implode('|', array_filter(Arr::wrap($value), 'is_string')), 'file')
                    || str_contains(implode('|', array_filter(Arr::wrap($value), 'is_string')), 'image');
            });

        if (str_contains($ruleText, 'image') || str_contains($ruleText, 'file')) {
            return 'file';
        }

        if ($hasNestedFileRules) {
            return 'files';
        }

        if (str_contains($ruleText, 'boolean') || str_starts_with($name, 'is_') || str_starts_with($name, 'show_')) {
            return 'boolean';
        }

        if (str_contains($ruleText, 'date')) {
            return 'date';
        }

        if (str_contains($ruleText, 'integer') || str_contains($ruleText, 'numeric') || str_ends_with($name, '_id')) {
            return 'number';
        }

        if (str_contains($ruleText, 'email')) {
            return 'email';
        }

        if (
            in_array($name, ['message', 'description', 'notes', 'content', 'summary', 'story', 'address', 'pickup_address', 'caption'], true)
            || str_contains($name, 'message')
            || str_contains($name, 'description')
            || str_contains($name, 'notes')
            || str_contains($name, 'story')
            || str_contains($name, 'content')
            || str_contains($name, 'address')
        ) {
            return 'textarea';
        }

        if (str_contains($ruleText, 'array') || in_array($name, ['skills', 'food_items', 'documents'], true)) {
            return 'array';
        }

        return 'text';
    }

    protected function normalizeInput(Request $request): void
    {
        foreach (array_keys($this->rules()) as $name) {
            if (str_contains($name, '.*')) {
                continue;
            }

            $value = $request->input($name);

        if (! is_string($value)) {
            continue;
        }

            $rules = Arr::wrap($this->rules()[$name] ?? []);
            $ruleText = implode('|', array_filter($rules, 'is_string'));

            if (! str_contains($ruleText, 'array') && ! in_array($name, ['skills', 'food_items'], true)) {
                continue;
            }

            $parts = collect(preg_split('/[\n,]+/', $value) ?: [])
                ->map(fn (string $item) => trim($item))
                ->filter()
                ->values()
                ->all();

            $request->merge([$name => $parts]);
        }
    }
}
