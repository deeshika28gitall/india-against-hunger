<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['group' => 'homepage_hero', 'key' => 'headline', 'value' => 'Fighting Hunger Across India', 'type' => 'text', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'homepage_hero', 'key' => 'subheadline', 'value' => 'Food collection and distribution management for donors, volunteers, and beneficiaries.', 'type' => 'textarea', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'homepage_hero', 'key' => 'cta_text', 'value' => 'Donate Food', 'type' => 'text', 'is_public' => true, 'sort_order' => 3],
            ['group' => 'homepage_hero', 'key' => 'cta_url', 'value' => '/donate', 'type' => 'text', 'is_public' => true, 'sort_order' => 4],
            ['group' => 'homepage_hero', 'key' => 'secondary_cta_text', 'value' => 'Become a Volunteer', 'type' => 'text', 'is_public' => true, 'sort_order' => 5],
            ['group' => 'homepage_hero', 'key' => 'secondary_cta_url', 'value' => '/become-a-volunteer', 'type' => 'text', 'is_public' => true, 'sort_order' => 6],
            ['group' => 'homepage_hero', 'key' => 'image_path', 'value' => 'placeholders/content-placeholder.svg', 'type' => 'text', 'is_public' => true, 'sort_order' => 7],
            ['group' => 'homepage_hero', 'key' => 'image_alt', 'value' => 'Community food distribution activity', 'type' => 'text', 'is_public' => true, 'sort_order' => 8],
            ['group' => 'homepage_hero', 'key' => 'signal_1_title', 'value' => 'Food relief', 'type' => 'text', 'is_public' => true, 'sort_order' => 9],
            ['group' => 'homepage_hero', 'key' => 'signal_1_text', 'value' => 'Donations and distribution campaigns', 'type' => 'text', 'is_public' => true, 'sort_order' => 10],
            ['group' => 'homepage_hero', 'key' => 'signal_2_title', 'value' => 'Volunteer network', 'type' => 'text', 'is_public' => true, 'sort_order' => 11],
            ['group' => 'homepage_hero', 'key' => 'signal_2_text', 'value' => 'Community action across India', 'type' => 'text', 'is_public' => true, 'sort_order' => 12],
            ['group' => 'homepage_hero', 'key' => 'signal_3_title', 'value' => 'Live updates', 'type' => 'text', 'is_public' => true, 'sort_order' => 13],
            ['group' => 'homepage_hero', 'key' => 'signal_3_text', 'value' => 'CMS-managed public storytelling', 'type' => 'text', 'is_public' => true, 'sort_order' => 14],
            ['group' => 'about_section', 'key' => 'intro', 'value' => 'India Against Hunger is a non-profit organization dedicated to reducing hunger by collecting food donations and distributing food to needy people living on streets, in slums, shelters, orphanages, old-age homes, and underserved communities across India.', 'type' => 'textarea', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'about_section', 'key' => 'summary', 'value' => 'The public website is designed to reflect CMS-managed content, giving administrators a simple way to update the organization’s story, mission, and impact.', 'type' => 'textarea', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'about_section', 'key' => 'highlight_1_text', 'value' => 'Collecting and redirecting surplus food to communities that need it most.', 'type' => 'textarea', 'is_public' => true, 'sort_order' => 3],
            ['group' => 'about_section', 'key' => 'highlight_2_text', 'value' => 'Volunteer-powered outreach that keeps local response human and responsive.', 'type' => 'textarea', 'is_public' => true, 'sort_order' => 4],
            ['group' => 'about_section', 'key' => 'highlight_3_text', 'value' => 'Editable public content that keeps the story current without changing the site structure.', 'type' => 'textarea', 'is_public' => true, 'sort_order' => 5],
            ['group' => 'programs_section', 'key' => 'title', 'value' => 'Food Distribution Programs', 'type' => 'text', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'programs_section', 'key' => 'subtitle', 'value' => 'Current Outreach', 'type' => 'text', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'success_stories', 'key' => 'title', 'value' => 'Success Stories', 'type' => 'text', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'success_stories', 'key' => 'subtitle', 'value' => 'Community Impact', 'type' => 'text', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'gallery_section', 'key' => 'title', 'value' => 'Gallery Preview', 'type' => 'text', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'gallery_section', 'key' => 'subtitle', 'value' => 'Moments on the Ground', 'type' => 'text', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'testimonials_section', 'key' => 'title', 'value' => 'Testimonials', 'type' => 'text', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'testimonials_section', 'key' => 'subtitle', 'value' => 'Voices From the Community', 'type' => 'text', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'contact_section', 'key' => 'title', 'value' => 'Contact Section', 'type' => 'text', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'contact_section', 'key' => 'subtitle', 'value' => 'Stay Connected', 'type' => 'text', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'contact_information', 'key' => 'email', 'value' => 'info@indiaagainsthunger.org', 'type' => 'text', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'contact_information', 'key' => 'phone', 'value' => '+91 00000 00000', 'type' => 'text', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'contact_information', 'key' => 'address', 'value' => 'Pan-India community outreach network', 'type' => 'textarea', 'is_public' => true, 'sort_order' => 3],
            ['group' => 'contact_information', 'key' => 'hours', 'value' => 'Mon-Sat, 9:00 AM to 6:00 PM', 'type' => 'text', 'is_public' => true, 'sort_order' => 4],
            ['group' => 'footer_settings', 'key' => 'copyright_text', 'value' => 'India Against Hunger', 'type' => 'text', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'footer_settings', 'key' => 'tagline', 'value' => 'Fighting hunger with dignity', 'type' => 'text', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'social_media_links', 'key' => 'facebook', 'value' => 'https://facebook.com', 'type' => 'text', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'social_media_links', 'key' => 'instagram', 'value' => 'https://instagram.com', 'type' => 'text', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'social_media_links', 'key' => 'x', 'value' => 'https://x.com', 'type' => 'text', 'is_public' => true, 'sort_order' => 3],
        ];

        foreach ($defaults as $setting) {
            SiteSetting::firstOrCreate(
                ['group' => $setting['group'], 'key' => $setting['key']],
                $setting
            );
        }
    }
}
