<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_renders_dedicated_gallery_view_and_multi_preview_markup(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password',
        ]);

        $response = $this->actingAs($admin)->get('/admin/gallery/create');

        $response->assertOk();
        $response->assertSee('name="images[]"', false);
        $response->assertSee('multiple', false);
        $response->assertSee('data-gallery-multi-input', false);
        $response->assertSee('data-gallery-multi-placeholder', false);
    }

    public function test_edit_page_renders_saved_image_preview_from_public_storage(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password',
        ]);

        Storage::disk('public')->put('gallery/test-edit.jpg', 'test-image-content');

        $gallery = Gallery::create([
            'title' => 'Test Edit',
            'media_type' => 'image',
            'file_path' => 'gallery/test-edit.jpg',
            'caption' => null,
            'sort_order' => 1,
            'is_featured' => true,
            'uploaded_by_user_id' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->get("/admin/gallery/{$gallery->id}/edit");

        $response->assertOk();
        $response->assertSee('name="file_path"', false);
        $response->assertSee('data-gallery-single-input', false);
        $response->assertSee('data-gallery-single-preview-image', false);
        $response->assertSee('src="/storage/gallery/test-edit.jpg"', false);
    }

    public function test_store_and_update_replace_file_path_and_render_new_thumbnail_everywhere(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password',
        ]);

        $createResponse = $this->actingAs($admin)->post('/admin/gallery', [
            'images' => [$this->fakeImageUpload('create-gallery.jpg')],
            'sort_order' => 0,
            'is_featured' => 1,
        ]);

        $createResponse->assertRedirect('/admin/gallery');

        $gallery = Gallery::query()->latest('id')->firstOrFail();
        $beforePath = $gallery->file_path;
        $beforeUrl = Storage::disk('public')->url($beforePath);
        $beforeBrowserPath = parse_url($beforeUrl, PHP_URL_PATH) ?: $beforeUrl;

        $this->assertSame('gallery', str_starts_with($beforePath, 'gallery/') ? 'gallery' : '');
        $this->assertTrue(Storage::disk('public')->exists($beforePath));

        $indexResponse = $this->actingAs($admin)->get('/admin/gallery');
        $indexResponse->assertOk();
        $indexResponse->assertSee($beforeBrowserPath, false);

        $updateResponse = $this->actingAs($admin)->put("/admin/gallery/{$gallery->id}", [
            'file_path' => $this->fakeImageUpload('updated-gallery.jpg'),
            'sort_order' => 0,
            'is_featured' => 1,
        ]);

        $updateResponse->assertRedirect('/admin/gallery');

        $gallery->refresh();
        $afterPath = $gallery->file_path;
        $afterUrl = Storage::disk('public')->url($afterPath);
        $afterBrowserPath = parse_url($afterUrl, PHP_URL_PATH) ?: $afterUrl;

        $this->assertNotSame($beforePath, $afterPath);
        $this->assertTrue(Storage::disk('public')->exists($afterPath));
        $this->assertFalse(Storage::disk('public')->exists($beforePath));

        $editResponse = $this->actingAs($admin)->get("/admin/gallery/{$gallery->id}/edit");
        $editResponse->assertOk();
        $editResponse->assertSee($afterBrowserPath, false);

        $publicGalleryResponse = $this->get('/gallery');
        $publicGalleryResponse->assertOk();
        $publicGalleryResponse->assertSee($afterBrowserPath, false);

        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee($afterBrowserPath, false);
    }

    public function test_admin_listing_uses_shared_delete_modal_without_browser_confirm(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password',
        ]);

        $response = $this->actingAs($admin)->get('/admin/gallery');

        $response->assertOk();
        $response->assertSee('data-delete-modal', false);
        $response->assertSee('style="display:none; position:fixed; inset:0; z-index:1080;', false);
        $response->assertSee('width:min(92vw, 400px)', false);
        $response->assertSee('data-delete-trigger', false);
        $response->assertDontSee('confirm(\'Delete this record?\')', false);
        $response->assertDontSee('onclick="return confirm', false);
    }

    private function fakeImageUpload(string $name): UploadedFile
    {
        $jpeg = base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxAQEBAQEA8QEA8PDw8PDw8PDw8PDw8PFRUWFhURFRUYHSggGBolGxUVITEhJSkrLi4uFx8zODMtNygtLisBCgoKDg0OGxAQGy0lICYtLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLf/AABEIAAEAAQMBIgACEQEDEQH/xAAbAAABBQEBAAAAAAAAAAAAAAADAAECBAYFB//EADsQAAIBAgQDBgQEBgEFAQAAAAECAAMRBBIhMQVBUQYiYXGBEzKRobHB0fAHFCNSYnKSwSMzU+EVM0NTY3PC/8QAGQEAAwEBAQAAAAAAAAAAAAAAAAECAwQF/8QAJBEAAgICAgIDAQEAAAAAAAAAAAECEQMhEjEEE0FRImFxkaH/2gAMAwEAAhEDEQA/APq0rQAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA//Z');

        return UploadedFile::fake()->createWithContent($name, $jpeg);
    }
}
