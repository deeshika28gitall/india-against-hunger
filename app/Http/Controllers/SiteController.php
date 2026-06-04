<?php

namespace App\Http\Controllers;

use App\Models\ContactEnquiry;
use App\Models\Gallery;
use App\Models\MissionVision;
use App\Models\Campaign;
use App\Models\SiteSetting;
use App\Models\Statistic;
use App\Models\SuccessStory;
use App\Models\Testimonial;
use App\Models\Volunteer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', $this->pageData([
            'title' => 'India Against Hunger',
            'hero' => $this->settings('homepage_hero'),
            'about' => $this->settings('about_section'),
            'programsSection' => $this->settings('programs_section'),
            'storiesSection' => $this->settings('success_stories'),
            'gallerySection' => $this->settings('gallery_section'),
            'testimonialsSection' => $this->settings('testimonials_section'),
            'contactSection' => $this->settings('contact_section'),
            'contact' => $this->settings('contact_information'),
            'footer' => $this->settings('footer_settings'),
            'social' => $this->settings('social_media_links'),
            'missionItems' => MissionVision::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'statistics' => Statistic::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'programs' => Campaign::query()->whereIn('status', ['active', 'completed', 'paused', 'draft'])->latest()->limit(3)->get(),
            'stories' => SuccessStory::query()->where('is_featured', true)->latest('published_at')->limit(3)->get(),
            'galleryItems' => Gallery::query()->where('is_featured', true)->orderBy('sort_order')->latest()->limit(6)->get(),
            'testimonials' => Testimonial::query()->where('is_published', true)->latest('published_at')->limit(3)->get(),
        ]));
    }

    public function about()
    {
        return view('site.about', $this->pageData([
            'title' => 'About Us',
            'about' => $this->settings('about_section'),
            'missionItems' => MissionVision::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'statistics' => Statistic::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]));
    }

    public function mission()
    {
        return view('site.mission', $this->pageData([
            'title' => 'Our Mission',
            'missionItems' => MissionVision::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]));
    }

    public function programs()
    {
        return view('site.programs', $this->pageData([
            'title' => 'Food Distribution Programs',
            'programs' => Campaign::query()->latest()->paginate(9),
        ]));
    }

    public function gallery()
    {
        return view('site.gallery', $this->pageData([
            'title' => 'Gallery',
            'galleryItems' => Gallery::query()->orderBy('sort_order')->latest()->paginate(12),
        ]));
    }

    public function successStories()
    {
        return view('site.success-stories', $this->pageData([
            'title' => 'Success Stories',
            'stories' => SuccessStory::query()->latest('published_at')->paginate(9),
        ]));
    }

    public function volunteer()
    {
        return view('site.volunteer', $this->pageData([
            'title' => 'Become a Volunteer',
        ]));
    }

    public function donate()
    {
        return view('site.donate', $this->pageData([
            'title' => 'Donate',
        ]));
    }

    public function contact()
    {
        return view('site.contact', $this->pageData([
            'title' => 'Contact Us',
            'contact' => $this->settings('contact_information'),
        ]));
    }

    public function storeVolunteer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'availability' => ['nullable', 'string', 'max:100'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'notes' => ['required', 'string', 'max:2000'],
        ]);

        Volunteer::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'city' => $validated['city'],
            'availability' => $validated['availability'] ?? null,
            'skills' => $this->normalizeList($validated['skills'] ?? null),
            'notes' => $validated['notes'],
            'status' => 'pending',
            'joined_at' => now()->toDateString(),
        ]);

        return back()->with('success', 'Your volunteer application has been submitted successfully.');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactEnquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return back()->with('success', 'Your enquiry has been sent successfully.');
    }

    private function pageData(array $data): array
    {
        return array_merge([
            'navLinks' => [
                ['label' => 'Home', 'route' => 'home'],
                ['label' => 'About', 'route' => 'about'],
                ['label' => 'Programs', 'route' => 'programs'],
                ['label' => 'Gallery', 'route' => 'gallery'],
                ['label' => 'Volunteer', 'route' => 'volunteer'],
                ['label' => 'Donate', 'route' => 'donate'],
                ['label' => 'Contact', 'route' => 'contact'],
            ],
            'socialLinks' => $this->settings('social_media_links'),
            'footerSettings' => $this->settings('footer_settings'),
            'contactInformation' => $this->settings('contact_information'),
            'siteName' => config('app.name'),
        ], $data);
    }

    private function settings(string $group): array
    {
        return SiteSetting::query()
            ->where('group', $group)
            ->orderBy('sort_order')
            ->get()
            ->mapWithKeys(function (SiteSetting $setting): array {
                return [$setting->key => $this->normalizeValue($setting)];
            })
            ->all();
    }

    private function normalizeValue(SiteSetting $setting): mixed
    {
        if (in_array($setting->type, ['json', 'array'], true)) {
            $decoded = json_decode((string) $setting->value, true);

            return json_last_error() === JSON_ERROR_NONE ? $decoded : $setting->value;
        }

        return $setting->value;
    }

    private function normalizeList(?string $value): ?array
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        return collect(preg_split('/[\n,]+/', $value) ?: [])
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    public function mediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::disk('public')->url(ltrim($path, '/'));
    }
}
