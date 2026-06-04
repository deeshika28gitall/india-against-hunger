<?php

namespace App\Http\Controllers\Admin;

use App\Models\HeroSection;
use App\Models\HeroStatistic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class HeroSectionController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return HeroSection::class;
    }

    protected function moduleTitle(): string
    {
        return 'Hero CMS';
    }

    protected function routePrefix(): string
    {
        return 'admin.hero-sections';
    }

    protected function searchable(): array
    {
        return ['badge_text', 'heading', 'highlight_word_1', 'highlight_word_2', 'description', 'support_line'];
    }

    protected function indexQuery(Builder $query): Builder
    {
        $this->bootstrapDefaults();

        return $query->orderByDesc('is_active')->orderBy('sort_order')->latest('updated_at');
    }

    public function create()
    {
        $this->bootstrapDefaults();

        return parent::create();
    }

    public function edit(int $id)
    {
        $this->bootstrapDefaults();

        return parent::edit($id);
    }

    protected function tableColumns(?Model $record = null): array
    {
        return [
            ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
            ['label' => 'Hero Image', 'path' => 'image_path', 'type' => 'image', 'alt' => 'Hero background image'],
            ['label' => 'Badge', 'path' => 'badge_text'],
            ['label' => 'Heading', 'path' => 'heading', 'limit' => 48],
            ['label' => 'Highlight 1', 'path' => 'highlight_word_1'],
            ['label' => 'Highlight 2', 'path' => 'highlight_word_2'],
            ['label' => 'Support Line', 'path' => 'support_line', 'limit' => 36],
            ['label' => 'Show Badge', 'path' => 'show_badge', 'type' => 'boolean'],
            ['label' => 'Show Description', 'path' => 'show_description', 'type' => 'boolean'],
            ['label' => 'Stats', 'path' => 'show_stats', 'type' => 'boolean'],
            ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
            ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Updated At', 'path' => 'updated_at', 'type' => 'datetime'],
        ];
    }

    protected function fileFields(): array
    {
        return [
            'image_path' => 'hero-sections',
        ];
    }

    protected function fieldLabels(): array
    {
        return [
            'image_path' => 'Hero Image',
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'badge_text' => ['nullable', 'string', 'max:255'],
            'heading' => ['required', 'string', 'max:255'],
            'highlight_word_1' => ['nullable', 'string', 'max:100'],
            'highlight_word_2' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'support_line' => ['nullable', 'string', 'max:255'],
            'image_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'show_badge' => ['nullable', 'boolean'],
            'show_description' => ['nullable', 'boolean'],
            'show_stats' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function beforePersist(array $data, Request $request, ?Model $record = null): array
    {
        if (! isset($data['sort_order'])) {
            $data['sort_order'] = $record?->sort_order ?? ((HeroSection::query()->max('sort_order') ?? -1) + 1);
        }

        return $data;
    }

    private function bootstrapDefaults(): void
    {
        if (HeroSection::query()->exists()) {
            return;
        }

        $heroSection = HeroSection::create([
            'badge_text' => 'FOOD DISTRIBUTION & HUNGER RELIEF',
            'heading' => 'Fighting Hunger Across India',
            'highlight_word_1' => 'Hunger',
            'highlight_word_2' => 'India',
            'description' => 'Every meal delivered is a moment of care, dignity, and hope for communities facing hunger.',
            'support_line' => 'Supporting food drives, volunteers, and community relief.',
            'image_path' => null,
            'show_badge' => true,
            'show_description' => true,
            'show_stats' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $stats = [
            ['number' => '50K+', 'label' => 'Meals Distributed', 'sort_order' => 1],
            ['number' => '1000+', 'label' => 'Volunteers', 'sort_order' => 2],
            ['number' => '100+', 'label' => 'Communities Served', 'sort_order' => 3],
        ];

        foreach ($stats as $stat) {
            HeroStatistic::create($stat + ['hero_section_id' => $heroSection->id, 'is_active' => true]);
        }
    }
}
