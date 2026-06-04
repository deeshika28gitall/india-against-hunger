<?php

namespace App\Http\Controllers\Admin;

use App\Models\HeroSection;
use App\Models\HeroStatistic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class HeroStatisticController extends AdminResourceController
{
    protected function modelClass(): string
    {
        return HeroStatistic::class;
    }

    protected function moduleTitle(): string
    {
        return 'Hero Statistics';
    }

    protected function routePrefix(): string
    {
        return 'admin.hero-statistics';
    }

    protected function searchable(): array
    {
        return ['number', 'label'];
    }

    protected function indexQuery(Builder $query): Builder
    {
        $this->bootstrapDefaults();

        return $query->orderBy('sort_order')->latest('updated_at');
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
            ['label' => 'Number', 'path' => 'number'],
            ['label' => 'Label', 'path' => 'label'],
            ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
            ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
            ['label' => 'Updated At', 'path' => 'updated_at', 'type' => 'datetime'],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return [
            'number' => ['required', 'string', 'max:50'],
            'label' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function beforePersist(array $data, Request $request, ?Model $record = null): array
    {
        $data['hero_section_id'] = $this->heroSectionId();

        if (! isset($data['sort_order'])) {
            $data['sort_order'] = $record?->sort_order ?? ((HeroStatistic::query()->where('hero_section_id', $data['hero_section_id'])->max('sort_order') ?? -1) + 1);
        }

        return $data;
    }

    private function heroSectionId(): int
    {
        $heroSection = HeroSection::query()->orderByDesc('is_active')->orderBy('sort_order')->first();

        if (! $heroSection) {
            $heroSection = HeroSection::create([
                'badge_text' => 'FOOD DISTRIBUTION & HUNGER RELIEF',
                'heading' => 'Fighting Hunger Across India',
                'highlight_word_1' => 'Hunger',
                'highlight_word_2' => 'India',
                'description' => 'Every meal delivered is a moment of care, dignity, and hope for communities facing hunger.',
                'support_line' => 'Supporting food drives, volunteers, and community relief.',
                'show_badge' => true,
                'show_description' => true,
                'show_stats' => true,
                'is_active' => true,
                'sort_order' => 0,
            ]);
        }

        return (int) $heroSection->id;
    }

    private function bootstrapDefaults(): void
    {
        if (HeroStatistic::query()->exists()) {
            return;
        }

        $heroSectionId = $this->heroSectionId();

        $stats = [
            ['number' => '50K+', 'label' => 'Meals Distributed', 'sort_order' => 1],
            ['number' => '1000+', 'label' => 'Volunteers', 'sort_order' => 2],
            ['number' => '100+', 'label' => 'Communities Served', 'sort_order' => 3],
        ];

        foreach ($stats as $stat) {
            HeroStatistic::create($stat + ['hero_section_id' => $heroSectionId, 'is_active' => true]);
        }
    }
}
