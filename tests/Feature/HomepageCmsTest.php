<?php

namespace Tests\Feature;

use App\Models\HeroSection;
use App\Models\HeroStatistic;
use App\Models\Gallery;
use App\Models\OriginPressLink;
use App\Models\OriginPressSection;
use App\Models\SuccessStory;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\HeroCmsSeeder;
use Database\Seeders\PublicContentSeeder;
use Database\Seeders\SiteSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
        $aboutPreview->assertDontSee('Programs', false);

        $heroPage = $this->actingAs($admin)->get('/admin/homepage/hero');
        $heroPage->assertOk();
        $heroPage->assertSee(route('admin.hero-sections.create'), false);
        $heroPage->assertSee('data-delete-trigger', false);
        $originPressPage = $this->actingAs($admin)->get('/admin/homepage/origin-press');
        $originPressPage->assertOk();
        $originPressPage->assertSee('Origin / Press Section', false);
        $originPressPage->assertSee(route('admin.origin-press-sections.create'), false);
        $originPressPage->assertSee('Links', false);
        $this->actingAs($admin)->get('/admin/cms')->assertDontSee('Programs Preview', false);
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
        $response->assertDontSee('Programs', false);
    }

    public function test_homepage_hero_and_story_images_render_browser_safe_storage_urls(): void
    {
        Storage::fake('public');

        $heroPath = Storage::disk('public')->putFile('homepage/hero', UploadedFile::fake()->create('hero.jpg', 10, 'image/jpeg'));
        $storyPath = Storage::disk('public')->putFile('homepage/success-stories', UploadedFile::fake()->create('story.jpg', 10, 'image/jpeg'));

        $hero = HeroSection::create([
            'badge_text' => 'FOOD DISTRIBUTION & HUNGER RELIEF',
            'heading' => 'Fighting Hunger Across India',
            'highlight_word_1' => 'Hunger',
            'highlight_word_2' => 'India',
            'description' => 'Every meal delivered is a moment of care.',
            'support_line' => 'Supporting food drives, volunteers, and community relief.',
            'image_path' => $heroPath,
            'show_badge' => true,
            'show_description' => true,
            'show_stats' => true,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        HeroStatistic::create([
            'hero_section_id' => $hero->id,
            'number' => '50K+',
            'label' => 'Meals Distributed',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $story = SuccessStory::create([
            'title' => 'Shelter meal drive reached 200 residents',
            'summary' => 'A weekend outreach effort helped deliver warm meals.',
            'story' => 'A weekend outreach effort helped deliver warm meals to multiple shelter partners across the city.',
            'image_path' => $storyPath,
            'published_at' => now(),
            'is_featured' => true,
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password',
        ]);

        $heroUrl = parse_url(Storage::disk('public')->url($heroPath), PHP_URL_PATH) ?: '';
        $storyUrl = parse_url(Storage::disk('public')->url($storyPath), PHP_URL_PATH) ?: '';

        $heroIndex = $this->actingAs($admin)->get('/admin/hero-sections');
        $heroIndex->assertOk();
        $heroIndex->assertSee($heroUrl, false);

        $heroEdit = $this->actingAs($admin)->get('/admin/hero-sections/'.$hero->id.'/edit');
        $heroEdit->assertOk();
        $heroEdit->assertSee($heroUrl, false);

        $storyIndex = $this->actingAs($admin)->get('/admin/success-stories');
        $storyIndex->assertOk();
        $storyIndex->assertSee($storyUrl, false);

        $storyEdit = $this->actingAs($admin)->get('/admin/success-stories/'.$story->id.'/edit');
        $storyEdit->assertOk();
        $storyEdit->assertSee($storyUrl, false);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee($heroUrl, false);
        $home->assertSee($storyUrl, false);
    }

    public function test_homepage_origin_press_section_renders_before_success_stories(): void
    {
        Storage::fake('public');

        $originImage = Storage::disk('public')->putFile(
            'homepage/origin-press',
            UploadedFile::fake()->create('origin-press-1.jpg', 10, 'image/jpeg')
        );
        $secondImage = Storage::disk('public')->putFile(
            'homepage/origin-press',
            UploadedFile::fake()->create('origin-press-2.jpg', 10, 'image/jpeg')
        );

        $originPress = OriginPressSection::create([
            'section_badge' => 'ORIGIN / PRESS',
            'section_heading' => 'Where the story began',
            'short_description' => 'A brief look at the background story and references.',
            'story_title' => 'Started through local food relief efforts',
            'story_details' => 'The organization began with volunteers coordinating food support for local communities.',
            'image_path' => $originImage,
            'sort_order' => 1,
            'is_active' => true,
            'is_featured' => true,
        ]);

        OriginPressLink::create([
            'origin_press_section_id' => $originPress->id,
            'label' => 'Read more',
            'url' => 'https://www.google.com/search?q=India+Against+Hunger',
            'icon_class' => null,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        OriginPressLink::create([
            'origin_press_section_id' => $originPress->id,
            'label' => 'Facebook Post',
            'url' => 'https://facebook.com',
            'icon_class' => null,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $secondOriginPress = OriginPressSection::create([
            'section_badge' => 'ORIGIN / PRESS',
            'section_heading' => 'Where the story began',
            'short_description' => 'A brief look at the background story and references.',
            'story_title' => 'Community stories and social coverage',
            'story_details' => 'Public coverage helped document the work and connect new supporters.',
            'image_path' => $secondImage,
            'sort_order' => 2,
            'is_active' => true,
            'is_featured' => false,
        ]);

        OriginPressLink::create([
            'origin_press_section_id' => $secondOriginPress->id,
            'label' => 'View on Facebook',
            'url' => 'https://facebook.com',
            'icon_class' => null,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        OriginPressLink::create([
            'origin_press_section_id' => $secondOriginPress->id,
            'label' => 'Instagram',
            'url' => 'https://instagram.com',
            'icon_class' => null,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $home = $this->get('/');

        $home->assertOk();
        $home->assertSee('/storage/'.ltrim($originImage, '/'), false);
        $home->assertSee('/storage/'.ltrim($secondImage, '/'), false);
        $home->assertSeeInOrder(['ORIGIN / PRESS', 'Shelter meal drive reached 200 residents'], false);
        $home->assertSee('Read more', false);
        $home->assertSee('Facebook Post', false);
        $home->assertSee('target="_blank"', false);
    }

    public function test_origin_press_section_admin_crud_works_with_storage_paths(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password',
        ]);

        $createPage = $this->actingAs($admin)->get('/admin/origin-press-sections/create');
        $createPage->assertOk();
        $createPage->assertSee('External Links Section', false);
        $createPage->assertSee('+ Add Link', false);
        $createPage->assertDontSee('External Link Label', false);

        $this->actingAs($admin)->post('/admin/origin-press-sections', [
            'section_badge' => 'ORIGIN / PRESS',
            'section_heading' => 'Where the story began',
            'short_description' => 'Background story and press references.',
            'story_title' => 'Started through local food relief efforts',
            'story_details' => 'The organization began with volunteers coordinating food support for local communities.',
            'image_path' => UploadedFile::fake()->create('origin-press-create.jpg', 10, 'image/jpeg'),
            'sort_order' => 1,
            'is_active' => 1,
            'is_featured' => 1,
            'links' => [
                [
                    'label' => 'Read more',
                    'url' => 'https://www.google.com/search?q=India+Against+Hunger',
                    'icon_class' => null,
                    'sort_order' => 0,
                    'is_active' => 1,
                ],
                [
                    'label' => 'Facebook Post',
                    'url' => 'https://facebook.com',
                    'icon_class' => null,
                    'sort_order' => 1,
                    'is_active' => 1,
                ],
            ],
        ])->assertRedirect(route('admin.origin-press-sections.index'));

        $record = OriginPressSection::query()->firstOrFail();
        $this->assertStringStartsWith('homepage/origin-press/', $record->image_path);
        $this->assertTrue(Storage::disk('public')->exists($record->image_path));
        $this->assertSame(2, $record->links()->count());

        $index = $this->actingAs($admin)->get('/admin/origin-press-sections');
        $index->assertOk();
        $index->assertSee('/storage/'.ltrim($record->image_path, '/'), false);
        $oldPath = $record->image_path;

        $this->actingAs($admin)->put('/admin/origin-press-sections/'.$record->id, [
            'section_badge' => 'ORIGIN / PRESS',
            'section_heading' => 'Where the story began',
            'short_description' => 'Background story and press references.',
            'story_title' => 'Started through local food relief efforts',
            'story_details' => 'The organization began with volunteers coordinating food support for local communities.',
            'image_path' => UploadedFile::fake()->create('origin-press-edit.jpg', 10, 'image/jpeg'),
            'sort_order' => 2,
            'is_active' => 1,
            'is_featured' => 0,
            'links' => [
                [
                    'id' => $record->links()->orderBy('sort_order')->first()->id,
                    'label' => 'Updated link',
                    'url' => 'https://www.google.com/search?q=Origin+Press',
                    'icon_class' => null,
                    'sort_order' => 0,
                    'is_active' => 1,
                ],
                [
                    'label' => 'Instagram',
                    'url' => 'https://instagram.com',
                    'icon_class' => null,
                    'sort_order' => 1,
                    'is_active' => 1,
                ],
            ],
        ])->assertRedirect(route('admin.origin-press-sections.index'));

        $record->refresh();
        $this->assertStringStartsWith('homepage/origin-press/', $record->image_path);
        $this->assertNotSame($oldPath, $record->image_path);
        $this->assertTrue(Storage::disk('public')->exists($record->image_path));
        $this->assertSame(2, $record->links()->count());

        $this->actingAs($admin)->delete('/admin/origin-press-sections/'.$record->id)
            ->assertRedirect(route('admin.origin-press-sections.index'));

        $this->assertDatabaseMissing('origin_press_sections', ['id' => $record->id]);
    }

    public function test_homepage_gallery_preview_uses_featured_images_slider_and_limits_to_five(): void
    {
        Storage::fake('public');

        $featuredUrls = [];
        $fillUrls = [];

        for ($i = 1; $i <= 2; $i++) {
            $path = Storage::disk('public')->putFile(
                'gallery',
                UploadedFile::fake()->create("featured-{$i}.jpg", 10, 'image/jpeg')
            );

            $featuredUrls[] = Storage::disk('public')->url($path);

            Gallery::create([
                'title' => "Featured Gallery {$i}",
                'media_type' => 'image',
                'file_path' => $path,
                'caption' => null,
                'sort_order' => $i,
                'is_featured' => true,
                'uploaded_by_user_id' => null,
            ]);
        }

        for ($i = 3; $i <= 5; $i++) {
            $path = Storage::disk('public')->putFile(
                'gallery',
                UploadedFile::fake()->create("gallery-{$i}.jpg", 10, 'image/jpeg')
            );

            $fillUrls[] = Storage::disk('public')->url($path);

            Gallery::create([
                'title' => "Gallery {$i}",
                'media_type' => 'image',
                'file_path' => $path,
                'caption' => null,
                'sort_order' => $i,
                'is_featured' => false,
                'uploaded_by_user_id' => null,
            ]);
        }

        $missingPath = 'gallery/missing-gallery-preview.jpg';

        Gallery::create([
            'title' => 'Missing Gallery Preview',
            'media_type' => 'image',
            'file_path' => $missingPath,
            'caption' => null,
            'sort_order' => 99,
            'is_featured' => false,
            'uploaded_by_user_id' => null,
        ]);

        $home = $this->get('/');

        $home->assertOk();
        $home->assertSee(route('gallery'), false);
        $home->assertSee('↗', false);
        $home->assertDontSee('View Gallery', false);
        $home->assertSeeInOrder(array_merge($featuredUrls, $fillUrls), false);
        $home->assertDontSee('/storage/'.$missingPath, false);
    }
}
