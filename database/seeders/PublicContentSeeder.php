<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Gallery;
use App\Models\MissionVision;
use App\Models\Statistic;
use App\Models\SuccessStory;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class PublicContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedMissionAndVision();
        $this->seedStatistics();
        $this->seedPrograms();
        $this->seedStories();
        $this->seedTestimonials();
        $this->seedGallery();
    }

    private function seedMissionAndVision(): void
    {
        $items = [
            ['section_key' => 'mission', 'title' => 'Reduce hunger with dignity', 'content' => 'We connect surplus food with people and communities that need it most.', 'icon' => 'leaf', 'sort_order' => 1],
            ['section_key' => 'vision', 'title' => 'A nourished community', 'content' => 'We imagine a future where no meal is wasted and every family has access to food support.', 'icon' => 'star', 'sort_order' => 2],
            ['section_key' => 'values', 'title' => 'Accountability and care', 'content' => 'Every campaign, volunteer effort, and donation is handled with transparency and respect.', 'icon' => 'heart', 'sort_order' => 3],
        ];

        foreach ($items as $item) {
            MissionVision::firstOrCreate(
                ['section_key' => $item['section_key'], 'title' => $item['title']],
                $item + ['is_active' => true]
            );
        }
    }

    private function seedStatistics(): void
    {
        $stats = [
            ['section_key' => 'impact', 'label' => 'Meals Served', 'value' => '12,500+', 'icon' => 'meal', 'sort_order' => 1],
            ['section_key' => 'impact', 'label' => 'Volunteers', 'value' => '340+', 'icon' => 'volunteer', 'sort_order' => 2],
            ['section_key' => 'impact', 'label' => 'Distribution Drives', 'value' => '180+', 'icon' => 'distribution', 'sort_order' => 3],
            ['section_key' => 'impact', 'label' => 'Communities Reached', 'value' => '75+', 'icon' => 'location', 'sort_order' => 4],
        ];

        foreach ($stats as $stat) {
            Statistic::firstOrCreate(
                ['section_key' => $stat['section_key'], 'label' => $stat['label']],
                $stat + ['is_active' => true]
            );
        }
    }

    private function seedPrograms(): void
    {
        $programs = [
            ['title' => 'Daily Meal Support', 'slug' => 'daily-meal-support', 'description' => 'Regular meal distribution for shelters, street communities, and support homes.', 'status' => 'active'],
            ['title' => 'Community Food Drives', 'slug' => 'community-food-drives', 'description' => 'Structured food collection drives powered by volunteers and local partners.', 'status' => 'active'],
            ['title' => 'Emergency Relief Support', 'slug' => 'emergency-relief-support', 'description' => 'Rapid response meal support for urgent and high-need situations.', 'status' => 'paused'],
        ];

        foreach ($programs as $program) {
            Campaign::firstOrCreate(
                ['slug' => $program['slug']],
                $program
            );
        }
    }

    private function seedStories(): void
    {
        $stories = [
            [
                'title' => 'Hot meals reached 200 shelter residents',
                'summary' => 'A citywide food drive helped deliver warm meals to shelters in one weekend.',
                'story' => 'With volunteer coordination and donor support, we were able to prepare and distribute meals to multiple shelter partners across the city.',
                'image_path' => 'placeholders/content-placeholder.svg',
                'published_at' => now()->subDays(10),
                'is_featured' => true,
            ],
            [
                'title' => 'School holiday drive filled 150 meal kits',
                'summary' => 'Families and students joined hands to support children during the holiday break.',
                'story' => 'The campaign combined public outreach, collection points, and volunteer packing to make meal kits available when schools were closed.',
                'image_path' => 'placeholders/content-placeholder.svg',
                'published_at' => now()->subDays(18),
                'is_featured' => true,
            ],
            [
                'title' => 'Volunteer circle expanded to new districts',
                'summary' => 'Our volunteer network now supports local outreach in several new districts.',
                'story' => 'Community members stepped forward to help coordinate logistics, local partnerships, and public awareness activities for food distribution.',
                'image_path' => 'placeholders/content-placeholder.svg',
                'published_at' => now()->subDays(26),
                'is_featured' => true,
            ],
        ];

        foreach ($stories as $story) {
            SuccessStory::firstOrCreate(
                ['title' => $story['title']],
                $story
            );
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'name' => 'Anita Sharma',
                'designation' => 'Community Volunteer',
                'organization' => 'Delhi Outreach',
                'message' => 'The team stays organized and respectful, and every meal drive feels meaningful from start to finish.',
                'rating' => 5,
                'image_path' => 'placeholders/content-placeholder.svg',
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'name' => 'Ravi Kumar',
                'designation' => 'Local Partner',
                'organization' => 'Shelter Network',
                'message' => 'They coordinate quickly and keep the process simple for the shelters we serve together.',
                'rating' => 5,
                'image_path' => 'placeholders/content-placeholder.svg',
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
            [
                'name' => 'Meena Patel',
                'designation' => 'Donor Supporter',
                'organization' => 'Community Supporter',
                'message' => 'It is reassuring to know donations are matched with direct impact in the field.',
                'rating' => 4,
                'image_path' => 'placeholders/content-placeholder.svg',
                'is_published' => true,
                'published_at' => now()->subDays(21),
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::firstOrCreate(
                ['name' => $testimonial['name'], 'message' => $testimonial['message']],
                $testimonial
            );
        }
    }

    private function seedGallery(): void
    {
        $items = [
            ['title' => 'Meal packing session', 'media_type' => 'image', 'file_path' => 'placeholders/content-placeholder.svg', 'caption' => 'Volunteers preparing meal kits for delivery.', 'sort_order' => 1, 'is_featured' => true],
            ['title' => 'Distribution convoy', 'media_type' => 'image', 'file_path' => 'placeholders/content-placeholder.svg', 'caption' => 'Meals on the way to partner shelters.', 'sort_order' => 2, 'is_featured' => true],
            ['title' => 'Community outreach', 'media_type' => 'image', 'file_path' => 'placeholders/content-placeholder.svg', 'caption' => 'Local volunteers engaging with beneficiaries.', 'sort_order' => 3, 'is_featured' => true],
        ];

        foreach ($items as $item) {
            Gallery::firstOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
