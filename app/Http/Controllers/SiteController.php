<?php

namespace App\Http\Controllers;

use App\Models\ContactEnquiry;
use App\Models\HeroSection;
use App\Models\HeroStatistic;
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
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SiteController extends Controller
{
    public function home()
    {
        $hero = $this->heroData();
        $missionItems = MissionVision::query()->where('is_active', true)->orderBy('sort_order')->get();
        $statistics = Statistic::query()->where('is_active', true)->orderBy('sort_order')->get();
        $programs = Campaign::query()->whereIn('status', ['active', 'completed', 'paused', 'draft'])->latest()->limit(3)->get();
        $stories = SuccessStory::query()->where('is_featured', true)->latest('published_at')->limit(3)->get();
        $galleryItems = Gallery::query()->where('is_featured', true)->orderBy('sort_order')->latest()->limit(6)->get();
        $testimonials = Testimonial::query()->where('is_published', true)->latest('published_at')->limit(3)->get();

        if ($missionItems->isEmpty()) {
            $missionItems = collect($this->fallbackMissionItems());
        }

        if ($statistics->isEmpty()) {
            $statistics = collect($this->fallbackImpactStatistics());
        }

        if ($programs->isEmpty()) {
            $programs = collect($this->fallbackPrograms());
        }

        if ($stories->isEmpty()) {
            $stories = collect($this->fallbackSuccessStories());
        }

        if ($galleryItems->isEmpty()) {
            $galleryItems = collect($this->fallbackGalleryItems());
        }

        if ($testimonials->isEmpty()) {
            $testimonials = collect($this->fallbackTestimonials());
        }

        return view('site.home', $this->pageData([
            'title' => 'India Against Hunger',
            'hero' => $hero,
            'aboutPreview' => $this->settings('about_preview'),
            'aboutHighlights' => $this->aboutHighlights($this->settings('about_preview')),
            'programsPreview' => $this->settings('programs_preview'),
            'storiesPreview' => $this->settings('success_stories_preview'),
            'testimonialsPreview' => $this->settings('testimonials_preview'),
            'gallerySection' => $this->settings('gallery_section'),
            'volunteerCta' => $this->settings('volunteer_cta'),
            'donationCta' => $this->settings('donation_cta'),
            'contactSection' => $this->settings('contact_section'),
            'contact' => $this->settings('contact_information'),
            'footer' => $this->settings('footer_settings'),
            'social' => $this->settings('social_media_links'),
            'missionItems' => $missionItems,
            'statistics' => $statistics,
            'programs' => $programs,
            'stories' => $stories,
            'galleryItems' => $galleryItems,
            'testimonials' => $testimonials,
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
        if (! Schema::hasTable((new SiteSetting())->getTable())) {
            return [];
        }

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

    private function aboutHighlights(array $aboutPreview): array
    {
        return [
            [
                'title' => $aboutPreview['highlight_1_title'] ?? '',
                'text' => $aboutPreview['highlight_1_text'] ?? '',
                'icon' => '+',
                'tone' => 'orange',
            ],
            [
                'title' => $aboutPreview['highlight_2_title'] ?? '',
                'text' => $aboutPreview['highlight_2_text'] ?? '',
                'icon' => '↗',
                'tone' => 'green',
            ],
            [
                'title' => $aboutPreview['highlight_3_title'] ?? '',
                'text' => $aboutPreview['highlight_3_text'] ?? '',
                'icon' => '✓',
                'tone' => 'orange',
            ],
        ];
    }

    private function heroData(): array
    {
        $heroSectionsTable = (new HeroSection())->getTable();
        $heroStatisticsTable = (new HeroStatistic())->getTable();

        if (! Schema::hasTable($heroSectionsTable) || ! Schema::hasTable($heroStatisticsTable)) {
            return $this->fallbackHeroData();
        }

        $heroSection = HeroSection::query()
            ->with([
                'statistics' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('id'),
            ])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        if (! $heroSection) {
            return $this->fallbackHeroData();
        }

        $heroImage = $this->mediaUrl($heroSection->image_path) ?? asset('images/homepage-hero-food-distribution.jpg');
        $heading = trim((string) ($heroSection->heading ?: ''));
        $heading = $heading !== '' ? $heading : 'Fighting Hunger Across India';
        $statistics = $heroSection->statistics
            ->map(fn (HeroStatistic $stat): array => [
                'number' => $stat->number,
                'label' => $stat->label,
            ])
            ->values()
            ->all();

        if ($statistics === []) {
            $statistics = $this->fallbackHeroStatistics();
        }

        return [
            'badge_text' => $heroSection->badge_text ?: 'FOOD DISTRIBUTION & HUNGER RELIEF',
            'show_badge' => (bool) $heroSection->show_badge,
            'heading' => $heading,
            'heading_html' => $this->highlightHeroHeading(
                $heading,
                $heroSection->highlight_word_1 ?: 'Hunger',
                $heroSection->highlight_word_2 ?: 'India'
            ),
            'description' => $heroSection->description ?: 'Every meal delivered is a moment of care, dignity, and hope for communities facing hunger.',
            'support_line' => $heroSection->support_line ?: 'Supporting food drives, volunteers, and community relief.',
            'show_description' => (bool) $heroSection->show_description,
            'show_stats' => (bool) $heroSection->show_stats,
            'background_url' => $heroImage,
            'image_alt' => 'Volunteers serving food during a community distribution drive',
            'statistics' => $statistics,
        ];
    }

    private function fallbackHeroData(): array
    {
        return [
            'badge_text' => 'FOOD DISTRIBUTION & HUNGER RELIEF',
            'show_badge' => true,
            'heading' => 'Fighting Hunger Across India',
            'heading_html' => $this->highlightHeroHeading('Fighting Hunger Across India', 'Hunger', 'India'),
            'description' => 'Every meal delivered is a moment of care, dignity, and hope for communities facing hunger.',
            'support_line' => 'Supporting food drives, volunteers, and community relief.',
            'show_description' => true,
            'show_stats' => true,
            'background_url' => asset('images/homepage-hero-food-distribution.jpg'),
            'image_alt' => 'Volunteers serving food during a community distribution drive',
            'statistics' => $this->fallbackHeroStatistics(),
        ];
    }

    private function fallbackHeroStatistics(): array
    {
        return [
            ['number' => '50K+', 'label' => 'Meals Distributed'],
            ['number' => '1000+', 'label' => 'Volunteers'],
            ['number' => '100+', 'label' => 'Communities Served'],
        ];
    }

    private function fallbackMissionItems(): array
    {
        return [
            (object) ['section_key' => 'mission', 'title' => 'Reduce hunger with dignity', 'content' => 'To reduce hunger by connecting donors, volunteers, and communities through organized food distribution drives.'],
            (object) ['section_key' => 'vision', 'title' => 'A hunger-free India', 'content' => 'A hunger-free India where every person has access to nutritious meals and community support.'],
            (object) ['section_key' => 'values', 'title' => 'Accountability and care', 'content' => 'We work transparently, respectfully, and consistently with local partners and volunteers.'],
        ];
    }

    private function fallbackImpactStatistics(): array
    {
        return [
            (object) ['value' => '50K+', 'label' => 'Meals Distributed'],
            (object) ['value' => '1000+', 'label' => 'Volunteers'],
            (object) ['value' => '100+', 'label' => 'Communities Served'],
            (object) ['value' => '250+', 'label' => 'Food Drives'],
        ];
    }

    private function fallbackPrograms(): array
    {
        return [
            (object) ['title' => 'Daily Meal Distribution', 'description' => 'Regular meal service for shelters, night-stay communities, and other food-insecure groups.', 'status' => 'active'],
            (object) ['title' => 'Community Food Drives', 'description' => 'Volunteer-led drives that collect and redirect surplus food to local partners.', 'status' => 'active'],
            (object) ['title' => 'Emergency Food Support', 'description' => 'Rapid relief support for urgent needs after local disruptions or crises.', 'status' => 'active'],
        ];
    }

    private function fallbackSuccessStories(): array
    {
        return [
            (object) [
                'title' => 'Shelter meal drive reached 200 residents',
                'summary' => 'A weekend outreach effort helped deliver warm meals to multiple shelter partners across the city.',
                'story' => 'Volunteers coordinated cooking, packing, and delivery so meals arrived on time and with dignity.',
                'image_path' => null,
            ],
            (object) [
                'title' => 'Holiday food kits supported local families',
                'summary' => 'Community partners and donors came together to assemble food kits for families during a school break.',
                'story' => 'The campaign focused on practical support, clear communication, and a respectful distribution process.',
                'image_path' => null,
            ],
            (object) [
                'title' => 'New volunteer teams expanded outreach',
                'summary' => 'Additional volunteer groups helped strengthen distribution coverage in nearby districts.',
                'story' => 'The expanded network improved logistics, outreach, and on-the-ground response time.',
                'image_path' => null,
            ],
        ];
    }

    private function fallbackGalleryItems(): array
    {
        return [
            (object) ['title' => 'Meal packing session', 'caption' => 'Volunteers preparing meals for distribution.', 'file_path' => null],
            (object) ['title' => 'Community distribution', 'caption' => 'Food served to people with care and dignity.', 'file_path' => null],
            (object) ['title' => 'Volunteer outreach', 'caption' => 'Local teams working together on relief efforts.', 'file_path' => null],
            (object) ['title' => 'Relief convoy', 'caption' => 'Meals moving to partner shelters and communities.', 'file_path' => null],
            (object) ['title' => 'Food drive support', 'caption' => 'Organized collection and packing for the next delivery.', 'file_path' => null],
            (object) ['title' => 'Serving together', 'caption' => 'Hands-on support from volunteers and donors.', 'file_path' => null],
        ];
    }

    private function fallbackTestimonials(): array
    {
        return [
            (object) ['name' => 'Anita Sharma', 'designation' => 'Community Volunteer', 'organization' => 'Delhi Outreach', 'message' => 'The team is organized, respectful, and deeply focused on people who need support most.'],
            (object) ['name' => 'Ravi Kumar', 'designation' => 'Local Partner', 'organization' => 'Shelter Network', 'message' => 'They move quickly and keep the process simple for partner organizations.'],
            (object) ['name' => 'Meena Patel', 'designation' => 'Donor Supporter', 'organization' => 'Community Supporter', 'message' => 'It feels reassuring to know donations turn into direct impact in the field.'],
        ];
    }

    private function highlightHeroHeading(string $heading, ?string $orangeWord, ?string $greenWord): string
    {
        $html = e($heading);

        if ($orangeWord) {
            $html = preg_replace(
                '/\b'.preg_quote($orangeWord, '/').'\b/i',
                '<span class="hero-accent hero-accent--orange">$0</span>',
                $html,
                1
            ) ?? $html;
        }

        if ($greenWord) {
            $html = preg_replace(
                '/\b'.preg_quote($greenWord, '/').'\b/i',
                '<span class="hero-accent hero-accent--green">$0</span>',
                $html,
                1
            ) ?? $html;
        }

        return $html;
    }

    public function mediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::disk('public')->url(ltrim($path, '/'));
    }
}
