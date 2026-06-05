<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\HeroCmsSeeder;
use Database\Seeders\PublicContentSeeder;
use Database\Seeders\SiteSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_cms_sidebar_and_pages_render(): void
    {
        $this->seed([
            HeroCmsSeeder::class,
            PublicContentSeeder::class,
            SiteSettingsSeeder::class,
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password',
        ]);

        $aboutPreview = $this->actingAs($admin)->get('/admin/homepage/about-preview');
        $aboutPreview->assertOk();
        $aboutPreview->assertSee('Homepage CMS', false);
        $aboutPreview->assertSee('name="title"', false);
        $aboutPreview->assertSee('name="highlight_1_title"', false);
        $aboutPreview->assertSee(route('admin.homepage.about-preview.update'), false);

        $heroPage = $this->actingAs($admin)->get('/admin/homepage/hero');
        $heroPage->assertOk();
        $heroPage->assertSee(route('admin.hero-sections.create'), false);
        $heroPage->assertSee('data-delete-trigger', false);
    }

    public function test_homepage_uses_cms_values_for_ctas_and_contact_block(): void
    {
        $this->seed([
            HeroCmsSeeder::class,
            PublicContentSeeder::class,
            SiteSettingsSeeder::class,
        ]);

        SiteSetting::updateOrCreate(
            ['group' => 'volunteer_cta', 'key' => 'heading'],
            ['value' => 'Join the field team today', 'type' => 'text', 'is_public' => true, 'sort_order' => 2]
        );
        SiteSetting::updateOrCreate(
            ['group' => 'volunteer_cta', 'key' => 'button_text'],
            ['value' => 'Volunteer Now', 'type' => 'text', 'is_public' => true, 'sort_order' => 4]
        );
        SiteSetting::updateOrCreate(
            ['group' => 'donation_cta', 'key' => 'heading'],
            ['value' => 'Help fund more meals', 'type' => 'text', 'is_public' => true, 'sort_order' => 2]
        );
        SiteSetting::updateOrCreate(
            ['group' => 'donation_cta', 'key' => 'button_text'],
            ['value' => 'Give Today', 'type' => 'text', 'is_public' => true, 'sort_order' => 4]
        );
        SiteSetting::updateOrCreate(
            ['group' => 'contact_section', 'key' => 'email'],
            ['value' => 'cms-contact@indiaagainsthunger.org', 'type' => 'text', 'is_public' => true, 'sort_order' => 4]
        );
        SiteSetting::updateOrCreate(
            ['group' => 'contact_section', 'key' => 'button_text'],
            ['value' => 'Send CMS Message', 'type' => 'text', 'is_public' => true, 'sort_order' => 3]
        );

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Join the field team today', false);
        $response->assertSee('Volunteer Now', false);
        $response->assertSee('Help fund more meals', false);
        $response->assertSee('Give Today', false);
        $response->assertSee('cms-contact@indiaagainsthunger.org', false);
        $response->assertSee('Send CMS Message', false);
    }
}
