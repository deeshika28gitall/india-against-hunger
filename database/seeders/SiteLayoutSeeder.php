<?php

namespace Database\Seeders;

use App\Models\FooterLink;
use App\Models\FooterSetting;
use App\Models\NavbarLink;
use App\Models\NavbarSetting;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SiteLayoutSeeder extends Seeder
{
    public function run(): void
    {
        NavbarSetting::firstOrCreate(
            ['site_name' => 'India Against Hunger'],
            [
                'logo_path' => null,
                'tagline' => null,
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        FooterSetting::firstOrCreate(
            ['site_name' => 'India Against Hunger'],
            [
                'logo_path' => null,
                'description' => 'Fighting hunger with dignity and care',
                'contact_email' => 'info@indiaagainsthunger.org',
                'contact_phone' => '+91 00000 00000',
                'address' => 'Pan-India community outreach network',
                'copyright_text' => '© 2026 India Against Hunger. All rights reserved.',
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        $navbarLinks = [
            ['label' => 'Home', 'url' => '/', 'sort_order' => 1],
            ['label' => 'About', 'url' => '/about', 'sort_order' => 2],
            ['label' => 'Gallery', 'url' => '/gallery', 'sort_order' => 3],
            ['label' => 'Volunteer', 'url' => '/volunteer', 'sort_order' => 4],
            ['label' => 'Donate', 'url' => '/donate', 'sort_order' => 5],
            ['label' => 'Contact', 'url' => '/contact', 'sort_order' => 6],
        ];

        foreach ($navbarLinks as $link) {
            NavbarLink::firstOrCreate(
                ['label' => $link['label'], 'url' => $link['url']],
                $link + ['is_active' => true]
            );
        }

        $footerLinks = [
            ['label' => 'Home', 'url' => '/', 'sort_order' => 1],
            ['label' => 'About', 'url' => '/about', 'sort_order' => 2],
            ['label' => 'Gallery', 'url' => '/gallery', 'sort_order' => 3],
            ['label' => 'Volunteer', 'url' => '/volunteer', 'sort_order' => 4],
            ['label' => 'Donate', 'url' => '/donate', 'sort_order' => 5],
            ['label' => 'Contact', 'url' => '/contact', 'sort_order' => 6],
        ];

        foreach ($footerLinks as $link) {
            FooterLink::firstOrCreate(
                ['label' => $link['label'], 'url' => $link['url']],
                $link + ['is_active' => true]
            );
        }

        $socialLinks = [
            ['platform_name' => 'Facebook', 'icon_class' => 'facebook', 'url' => 'https://facebook.com', 'sort_order' => 1],
            ['platform_name' => 'Instagram', 'icon_class' => 'instagram', 'url' => 'https://instagram.com', 'sort_order' => 2],
            ['platform_name' => 'X', 'icon_class' => 'x', 'url' => 'https://x.com', 'sort_order' => 3],
        ];

        foreach ($socialLinks as $link) {
            SocialLink::firstOrCreate(
                ['platform_name' => $link['platform_name'], 'url' => $link['url']],
                $link + ['is_active' => true]
            );
        }

        NavbarLink::query()
            ->where('label', 'Programs')
            ->where('url', '/programs')
            ->update(['is_active' => false]);

        FooterLink::query()
            ->where('label', 'Programs')
            ->where('url', '/programs')
            ->update(['is_active' => false]);
    }
}
