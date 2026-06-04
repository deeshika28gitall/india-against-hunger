<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use App\Models\HeroStatistic;
use Illuminate\Database\Seeder;

class HeroCmsSeeder extends Seeder
{
    public function run(): void
    {
        if (HeroSection::query()->exists()) {
            return;
        }

        $heroSection = HeroSection::updateOrCreate(
            ['heading' => 'Fighting Hunger Across India'],
            [
                'badge_text' => 'FOOD DISTRIBUTION & HUNGER RELIEF',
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
            ]
        );

        $stats = [
            ['number' => '50K+', 'label' => 'Meals Distributed', 'sort_order' => 1],
            ['number' => '1000+', 'label' => 'Volunteers', 'sort_order' => 2],
            ['number' => '100+', 'label' => 'Communities Served', 'sort_order' => 3],
        ];

        foreach ($stats as $stat) {
            HeroStatistic::updateOrCreate(
                ['hero_section_id' => $heroSection->id, 'label' => $stat['label']],
                $stat + ['is_active' => true]
            );
        }
    }
}
