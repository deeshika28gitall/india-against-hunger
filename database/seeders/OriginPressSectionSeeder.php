<?php

namespace Database\Seeders;

use App\Models\OriginPressLink;
use App\Models\OriginPressSection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class OriginPressSectionSeeder extends Seeder
{
    public function run(): void
    {
        if (OriginPressSection::query()->exists()) {
            return;
        }

        $sourceImage = public_path('images/homepage-hero-food-distribution.jpg');
        $bytes = file_exists($sourceImage) ? file_get_contents($sourceImage) : null;

        $items = [
            [
                'section_badge' => 'ORIGIN / PRESS',
                'section_heading' => 'Where the story began',
                'short_description' => 'A quick look at the early story, press references, and the people who helped the mission grow.',
                'story_title' => 'Started through local food relief efforts',
                'story_details' => 'The organization began with volunteers coordinating food support for local communities, then expanded through wider partnerships and public awareness.',
                'image_path' => $bytes ? 'homepage/origin-press/origin-press-1.jpg' : null,
                'sort_order' => 1,
                'is_active' => true,
                'is_featured' => true,
                'links' => [
                    ['label' => 'Read more', 'url' => 'https://www.google.com/search?q=India+Against+Hunger', 'icon_class' => null, 'sort_order' => 0, 'is_active' => true],
                    ['label' => 'Facebook Post', 'url' => 'https://facebook.com', 'icon_class' => null, 'sort_order' => 1, 'is_active' => true],
                ],
            ],
            [
                'section_badge' => 'ORIGIN / PRESS',
                'section_heading' => 'Where the story began',
                'short_description' => 'A quick look at the early story, press references, and the people who helped the mission grow.',
                'story_title' => 'Community stories and social coverage',
                'story_details' => 'Public posts and community coverage helped document the work, share updates, and connect new supporters to the mission.',
                'image_path' => $bytes ? 'homepage/origin-press/origin-press-2.jpg' : null,
                'sort_order' => 2,
                'is_active' => true,
                'is_featured' => false,
                'links' => [
                    ['label' => 'View on Facebook', 'url' => 'https://facebook.com', 'icon_class' => null, 'sort_order' => 0, 'is_active' => true],
                    ['label' => 'Instagram', 'url' => 'https://instagram.com', 'icon_class' => null, 'sort_order' => 1, 'is_active' => true],
                ],
            ],
        ];

        foreach ($items as $item) {
            $links = $item['links'] ?? [];
            unset($item['links']);

            if ($bytes && ! Storage::disk('public')->exists($item['image_path'])) {
                Storage::disk('public')->put($item['image_path'], $bytes);
            }

            $section = OriginPressSection::firstOrCreate(
                ['story_title' => $item['story_title']],
                $item
            );

            foreach ($links as $link) {
                OriginPressLink::firstOrCreate(
                    [
                        'origin_press_section_id' => $section->id,
                        'label' => $link['label'],
                        'url' => $link['url'],
                    ],
                    [
                        'icon_class' => $link['icon_class'] ?? null,
                        'sort_order' => $link['sort_order'] ?? 0,
                        'is_active' => $link['is_active'] ?? true,
                    ]
                );
            }
        }
    }
}
