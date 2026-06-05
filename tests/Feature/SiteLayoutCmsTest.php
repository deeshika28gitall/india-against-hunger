<?php

namespace Tests\Feature;

use App\Models\FooterLink;
use App\Models\FooterSetting;
use App\Models\NavbarLink;
use App\Models\NavbarSetting;
use App\Models\SocialLink;
use App\Models\User;
use Database\Seeders\HeroCmsSeeder;
use Database\Seeders\PublicContentSeeder;
use Database\Seeders\SiteLayoutSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteLayoutCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_layout_cms_pages_render_and_homepage_uses_cms_layout_data(): void
    {
        $this->seed([
            HeroCmsSeeder::class,
            PublicContentSeeder::class,
            SiteLayoutSeeder::class,
        ]);

        $imageBytes = file_get_contents(public_path('images/homepage-hero-food-distribution.jpg'));
        $navbarPath = Storage::disk('public')->putFile('site/navbar', UploadedFile::fake()->createWithContent('navbar.jpg', $imageBytes));
        $footerPath = Storage::disk('public')->putFile('site/footer', UploadedFile::fake()->createWithContent('footer.jpg', $imageBytes));

        $navbar = NavbarSetting::create([
            'logo_path' => $navbarPath,
            'site_name' => 'India Against Hunger',
            'tagline' => 'Fighting hunger with dignity',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $footer = FooterSetting::create([
            'logo_path' => $footerPath,
            'site_name' => 'India Against Hunger',
            'description' => 'Fighting hunger with dignity and care',
            'contact_email' => 'info@indiaagainsthunger.org',
            'contact_phone' => '+91 00000 00000',
            'address' => 'Pan-India community outreach network',
            'copyright_text' => '© 2026 India Against Hunger. All rights reserved.',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        NavbarLink::create(['label' => 'Home', 'url' => '/', 'sort_order' => 1, 'is_active' => true]);
        NavbarLink::create(['label' => 'Gallery', 'url' => '/gallery', 'sort_order' => 2, 'is_active' => true]);
        FooterLink::create(['label' => 'Donate', 'url' => '/donate', 'sort_order' => 1, 'is_active' => true]);
        SocialLink::create(['platform_name' => 'Facebook', 'icon_class' => 'facebook', 'url' => 'https://facebook.com', 'sort_order' => 1, 'is_active' => true]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password',
        ]);

        $navbarSettingsPage = $this->actingAs($admin)->get('/admin/site-layout/navbar-settings');
        $navbarSettingsPage->assertOk();
        $navbarSettingsPage->assertSee('Site Layout CMS', false);
        $navbarSettingsPage->assertSee($navbarPath, false);

        $footerSettingsPage = $this->actingAs($admin)->get('/admin/site-layout/footer-settings');
        $footerSettingsPage->assertOk();
        $footerSettingsPage->assertSee($footerPath, false);

        $navbarLinksPage = $this->actingAs($admin)->get('/admin/site-layout/navbar-links');
        $navbarLinksPage->assertOk();
        $navbarLinksPage->assertSee('Navbar Links', false);

        $footerLinksPage = $this->actingAs($admin)->get('/admin/site-layout/footer-links');
        $footerLinksPage->assertOk();
        $footerLinksPage->assertSee('Footer Links', false);

        $socialLinksPage = $this->actingAs($admin)->get('/admin/site-layout/social-links');
        $socialLinksPage->assertOk();
        $socialLinksPage->assertSee('Social Links', false);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('/storage/'.ltrim($navbarPath, '/'), false);
        $home->assertSee('/storage/'.ltrim($footerPath, '/'), false);
        $home->assertSee('Home', false);
        $home->assertSee('Gallery', false);
        $home->assertSee('Donate', false);
        $home->assertSee('Facebook', false);
        $home->assertDontSee('Programs', false);
        $this->actingAs($admin)->get('/admin/site-layout/navbar-links')->assertDontSee('Programs', false);
        $this->actingAs($admin)->get('/admin/site-layout/footer-links')->assertDontSee('Programs', false);
    }

    public function test_navbar_settings_accepts_empty_site_name_and_keeps_logo_only_on_homepage(): void
    {
        Storage::fake('public');

        $this->seed([
            HeroCmsSeeder::class,
            PublicContentSeeder::class,
            SiteLayoutSeeder::class,
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password',
        ]);

        $imageBytes = file_get_contents(public_path('images/homepage-hero-food-distribution.jpg'));
        $logoPath = Storage::disk('public')->putFile('site/navbar', UploadedFile::fake()->createWithContent('navbar.jpg', $imageBytes));
        $navbar = NavbarSetting::create([
            'logo_path' => $logoPath,
            'site_name' => '',
            'tagline' => null,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $newLogo = UploadedFile::fake()->createWithContent('navbar-updated.jpg', $imageBytes);

        $response = $this->actingAs($admin)->from("/admin/site-layout/navbar-settings/{$navbar->id}/edit")->patch("/admin/site-layout/navbar-settings/{$navbar->id}", [
            'logo_path' => $newLogo,
            'site_name' => '',
            'tagline' => '',
            'is_active' => 1,
            'sort_order' => 0,
        ]);

        $response->assertRedirect('/admin/site-layout/navbar-settings');
        $response->assertSessionHasNoErrors();

        $navbar->refresh();
        $this->assertSame('', (string) $navbar->site_name);
        $this->assertTrue(Storage::disk('public')->exists($navbar->logo_path));

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('/storage/'.ltrim($navbar->logo_path, '/'), false);
        $home->assertDontSee('brand-copy', false);

        $navbarSettingsPage = $this->actingAs($admin)->get('/admin/site-layout/navbar-settings');
        $navbarSettingsPage->assertOk();
        $navbarSettingsPage->assertDontSee('The site name field is required.', false);
    }

    public function test_public_canonical_pages_and_legacy_paths_resolve_without_404s(): void
    {
        $this->seed([
            HeroCmsSeeder::class,
            PublicContentSeeder::class,
            SiteLayoutSeeder::class,
        ]);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('/about', false);
        $home->assertSee('/volunteer', false);
        $home->assertSee('/contact', false);
        $home->assertSee('/donate', false);
        $home->assertDontSee('/programs', false);

        $this->get('/about')->assertOk();
        $this->get('/volunteer')->assertOk();
        $this->get('/donate')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/gallery')->assertOk();

        $this->get('/about-us')->assertRedirect('/about');
        $this->get('/become-a-volunteer')->assertRedirect('/volunteer');
        $this->get('/contact-us')->assertRedirect('/contact');
    }
}
