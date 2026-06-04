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
        if (MissionVision::query()->exists()) {
            return;
        }

        $items = [
            ['section_key' => 'mission', 'title' => 'Reduce hunger with dignity', 'content' => 'To reduce hunger by connecting donors, volunteers, and communities through organized food distribution drives.', 'icon' => 'leaf', 'sort_order' => 1],
            ['section_key' => 'vision', 'title' => 'A hunger-free India', 'content' => 'A hunger-free India where every person has access to nutritious meals and community support.', 'icon' => 'star', 'sort_order' => 2],
            ['section_key' => 'values', 'title' => 'Accountability and care', 'content' => 'Every campaign, volunteer effort, and donation is handled with transparency, respect, and local partnership.', 'icon' => 'heart', 'sort_order' => 3],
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
        if (Statistic::query()->exists()) {
            return;
        }

        $stats = [
            ['section_key' => 'impact', 'label' => 'Meals Distributed', 'value' => '50K+', 'icon' => 'meal', 'sort_order' => 1],
            ['section_key' => 'impact', 'label' => 'Volunteers', 'value' => '1000+', 'icon' => 'volunteer', 'sort_order' => 2],
            ['section_key' => 'impact', 'label' => 'Communities Served', 'value' => '100+', 'icon' => 'distribution', 'sort_order' => 3],
            ['section_key' => 'impact', 'label' => 'Food Drives', 'value' => '250+', 'icon' => 'location', 'sort_order' => 4],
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
        if (Campaign::query()->exists()) {
            return;
        }

        $programs = [
            ['title' => 'Daily Meal Distribution', 'slug' => 'daily-meal-distribution', 'description' => 'Regular meal service for shelters, night-stay communities, and other food-insecure groups.', 'status' => 'active'],
            ['title' => 'Community Food Drives', 'slug' => 'community-food-drives', 'description' => 'Volunteer-led drives that collect and redirect surplus food to local partners.', 'status' => 'active'],
            ['title' => 'Emergency Food Support', 'slug' => 'emergency-food-support', 'description' => 'Rapid relief support for urgent needs after local disruptions or crises.', 'status' => 'active'],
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
        if (SuccessStory::query()->exists()) {
            return;
        }

        $stories = [
            [
                'title' => 'Shelter meal drive reached 200 residents',
                'summary' => 'A weekend outreach effort helped deliver warm meals to multiple shelter partners across the city.',
                'story' => 'Volunteers coordinated cooking, packing, and delivery so meals arrived on time and with dignity.',
                'image_path' => null,
                'published_at' => now()->subDays(10),
                'is_featured' => true,
            ],
            [
                'title' => 'Holiday food kits supported local families',
                'summary' => 'Community partners and donors came together to assemble food kits for families during a school break.',
                'story' => 'The campaign focused on practical support, clear communication, and a respectful distribution process.',
                'image_path' => null,
                'published_at' => now()->subDays(18),
                'is_featured' => true,
            ],
            [
                'title' => 'New volunteer teams expanded outreach',
                'summary' => 'Additional volunteer groups helped strengthen distribution coverage in nearby districts.',
                'story' => 'The expanded network improved logistics, outreach, and on-the-ground response time.',
                'image_path' => null,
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
        if (Testimonial::query()->exists()) {
            return;
        }

        $testimonials = [
            [
                'name' => 'Anita Sharma',
                'designation' => 'Community Volunteer',
                'organization' => 'Delhi Outreach',
                'message' => 'The team is organized, respectful, and deeply focused on people who need support most.',
                'rating' => 5,
                'image_path' => null,
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'name' => 'Ravi Kumar',
                'designation' => 'Local Partner',
                'organization' => 'Shelter Network',
                'message' => 'They move quickly and keep the process simple for partner organizations.',
                'rating' => 5,
                'image_path' => null,
                'is_published' => true,
                'published_at' => now()->subDays(15),
            ],
            [
                'name' => 'Meena Patel',
                'designation' => 'Donor Supporter',
                'organization' => 'Community Supporter',
                'message' => 'It feels reassuring to know donations turn into direct impact in the field.',
                'rating' => 4,
                'image_path' => null,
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
        if (Gallery::query()->exists()) {
            return;
        }

        $items = [
            ['title' => 'Meal packing session', 'media_type' => 'image', 'file_path' => 'images/homepage-hero-food-distribution.jpg', 'caption' => 'Volunteers preparing meal kits for delivery.', 'sort_order' => 1, 'is_featured' => true],
            ['title' => 'Distribution convoy', 'media_type' => 'image', 'file_path' => 'images/homepage-hero-food-distribution.jpg', 'caption' => 'Meals on the way to partner shelters.', 'sort_order' => 2, 'is_featured' => true],
            ['title' => 'Community outreach', 'media_type' => 'image', 'file_path' => 'images/homepage-hero-food-distribution.jpg', 'caption' => 'Local volunteers engaging with beneficiaries.', 'sort_order' => 3, 'is_featured' => true],
        ];

        foreach ($items as $item) {
            Gallery::firstOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
