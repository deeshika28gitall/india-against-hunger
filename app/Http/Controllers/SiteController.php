<?php

namespace App\Http\Controllers;

use App\Models\ContactEnquiry;
use App\Models\FooterLink;
use App\Models\FooterSetting;
use App\Models\NavbarLink;
use App\Models\NavbarSetting;
use App\Models\HeroSection;
use App\Models\HeroStatistic;
use App\Models\Gallery;
use App\Models\MissionVision;
use App\Models\OriginPressSection;
use App\Models\SiteSetting;
use App\Models\Statistic;
use App\Models\SuccessStory;
use App\Models\Testimonial;
use App\Models\SocialLink;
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
        $originPressItems = OriginPressSection::query()
            ->with(['links' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('id')])
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('updated_at')
            ->get();
        $stories = SuccessStory::query()->where('is_featured', true)->latest('published_at')->limit(3)->get();
        $galleryQuery = Gallery::query();

        if (Schema::hasColumn((new Gallery())->getTable(), 'is_active')) {
            $galleryQuery->where('is_active', true);
        }

        $galleryPreviewItems = $galleryQuery
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->filter(fn (Gallery $item): bool => filled(Gallery::resolveMediaUrl($item->file_path)))
            ->take(5)
            ->values();
        $testimonials = Testimonial::query()->where('is_published', true)->latest('published_at')->limit(3)->get();

        if ($missionItems->isEmpty()) {
            $missionItems = collect($this->fallbackMissionItems());
        }

        if ($statistics->isEmpty()) {
            $statistics = collect($this->fallbackImpactStatistics());
        }

        if ($originPressItems->isEmpty()) {
            $originPressItems = collect($this->fallbackOriginPressItems());
        }

        if ($stories->isEmpty()) {
            $stories = collect($this->fallbackSuccessStories());
        }

        if ($testimonials->isEmpty()) {
            $testimonials = collect($this->fallbackTestimonials());
        }

        return view('site.home', $this->pageData([
            'title' => 'India Against Hunger',
            'hero' => $hero,
            'aboutPreview' => $this->settings('about_preview'),
            'aboutHighlights' => $this->aboutHighlights($this->settings('about_preview')),
            'storiesPreview' => $this->settings('success_stories_preview'),
            'testimonialsPreview' => $this->settings('testimonials_preview'),
            'gallerySection' => $this->settings('gallery_section'),
            'originPressSection' => [
                'badge' => data_get($originPressItems->first(), 'section_badge', 'ORIGIN / PRESS'),
                'heading' => data_get($originPressItems->first(), 'section_heading', 'Origin / Press Section'),
                'description' => data_get($originPressItems->first(), 'short_description', 'Where the organization began, the press references that shaped the journey, and the story behind the work.'),
            ],
            'volunteerCta' => $this->settings('volunteer_cta'),
            'donationCta' => $this->settings('donation_cta'),
            'contactSection' => $this->settings('contact_section'),
            'contact' => $this->settings('contact_information'),
            'missionItems' => $missionItems,
            'statistics' => $statistics,
            'originPressItems' => $originPressItems,
            'stories' => $stories,
            'galleryPreviewItems' => $galleryPreviewItems,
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
        $navbarSettings = $this->layoutNavbarSettings();
        $footerSettings = $this->layoutFooterSettings();

        return array_merge([
            'navbarSettings' => $navbarSettings,
            'navbarLinks' => $this->layoutLinks(NavbarLink::class),
            'navLinks' => $this->layoutLinks(NavbarLink::class),
            'footerSettings' => $footerSettings,
            'footerLinks' => $this->layoutLinks(FooterLink::class),
            'socialLinks' => $this->layoutSocialLinks(),
            'contactInformation' => $this->settings('contact_information'),
            'siteName' => config('app.name'),
        ], $data);
    }

    private function layoutNavbarSettings(): array
    {
        if (! Schema::hasTable((new NavbarSetting())->getTable())) {
            return [
                'logo_path' => null,
                'logo_url' => null,
                'site_name' => config('app.name'),
                'tagline' => null,
                'is_active' => true,
            ];
        }

        $record = NavbarSetting::query()->where('is_active', true)->orderByDesc('updated_at')->orderByDesc('id')->first();

        if (! $record) {
            return [
                'logo_path' => null,
                'logo_url' => null,
                'site_name' => config('app.name'),
                'tagline' => null,
                'is_active' => true,
            ];
        }

        return [
            'logo_path' => $record->logo_path,
            'logo_url' => NavbarSetting::resolveMediaUrl($record->logo_path),
            'site_name' => filled(trim((string) $record->site_name)) ? trim((string) $record->site_name) : null,
            'tagline' => $record->tagline,
            'is_active' => (bool) $record->is_active,
        ];
    }

    private function layoutFooterSettings(): array
    {
        if (! Schema::hasTable((new FooterSetting())->getTable())) {
            return [
                'logo_path' => null,
                'logo_url' => null,
                'site_name' => config('app.name'),
                'description' => 'Fighting hunger with dignity and care',
                'contact_email' => 'info@indiaagainsthunger.org',
                'contact_phone' => '+91 00000 00000',
                'address' => 'India-wide operations',
                'copyright_text' => '© '.now()->year.' '.config('app.name').'. All rights reserved.',
                'is_active' => true,
            ];
        }

        $record = FooterSetting::query()->where('is_active', true)->orderByDesc('updated_at')->orderByDesc('id')->first();

        if (! $record) {
            return [
                'logo_path' => null,
                'logo_url' => null,
                'site_name' => config('app.name'),
                'description' => 'Fighting hunger with dignity and care',
                'contact_email' => 'info@indiaagainsthunger.org',
                'contact_phone' => '+91 00000 00000',
                'address' => 'India-wide operations',
                'copyright_text' => '© '.now()->year.' '.config('app.name').'. All rights reserved.',
                'is_active' => true,
            ];
        }

        return [
            'logo_path' => $record->logo_path,
            'logo_url' => FooterSetting::resolveMediaUrl($record->logo_path),
            'site_name' => $record->site_name ?: config('app.name'),
            'description' => $record->description,
            'contact_email' => $record->contact_email,
            'contact_phone' => $record->contact_phone,
            'address' => $record->address,
            'copyright_text' => $record->copyright_text,
            'is_active' => (bool) $record->is_active,
        ];
    }

    private function layoutLinks(string $modelClass): array
    {
        if (! Schema::hasTable((new $modelClass())->getTable())) {
            return [];
        }

        return $modelClass::query()
            ->where('is_active', true)
            ->where('url', '!=', '/programs')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($link): array => [
                'label' => $link->label,
                'url' => $link->url,
                'sort_order' => $link->sort_order,
                'is_active' => (bool) $link->is_active,
            ])
            ->all();
    }

    private function layoutSocialLinks(): array
    {
        if (! Schema::hasTable((new SocialLink())->getTable())) {
            return [];
        }

        return SocialLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (SocialLink $link): array => [
                'platform_name' => $link->platform_name,
                'icon_class' => $link->icon_class,
                'url' => $link->url,
                'sort_order' => $link->sort_order,
                'is_active' => (bool) $link->is_active,
            ])
            ->all();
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

        $heroImage = HeroSection::resolveMediaUrl($heroSection->image_path) ?? asset('images/homepage-hero-food-distribution.jpg');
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

    private function fallbackOriginPressItems(): array
    {
        return [
            (object) [
                'section_badge' => 'ORIGIN / PRESS',
                'section_heading' => 'Where the story began',
                'short_description' => 'A brief look at the background story and the coverage that helped shape the organization’s public journey.',
                'story_title' => 'Started through local food relief efforts',
                'story_details' => 'The organization began with volunteers coordinating food support for local communities before expanding through wider partnerships and public awareness.',
                'image_path' => 'images/homepage-hero-food-distribution.jpg',
                'links' => [
                    ['label' => 'Read more', 'url' => 'https://www.google.com/search?q=India+Against+Hunger', 'icon_class' => null, 'sort_order' => 0, 'is_active' => true],
                    ['label' => 'Facebook Post', 'url' => 'https://facebook.com', 'icon_class' => null, 'sort_order' => 1, 'is_active' => true],
                ],
                'is_featured' => true,
            ],
            (object) [
                'section_badge' => 'ORIGIN / PRESS',
                'section_heading' => 'Where the story began',
                'short_description' => 'A brief look at the background story and the coverage that helped shape the organization’s public journey.',
                'story_title' => 'Community stories and social coverage',
                'story_details' => 'Public posts and community coverage helped document the work, share updates, and connect new supporters to the mission.',
                'image_path' => 'images/homepage-hero-food-distribution.jpg',
                'links' => [
                    ['label' => 'View on Facebook', 'url' => 'https://facebook.com', 'icon_class' => null, 'sort_order' => 0, 'is_active' => true],
                    ['label' => 'Instagram', 'url' => 'https://instagram.com', 'icon_class' => null, 'sort_order' => 1, 'is_active' => true],
                ],
                'is_featured' => false,
            ],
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

        $storedPath = ltrim($path, '/');
        $url = Storage::disk('public')->url($storedPath);

        return parse_url($url, PHP_URL_PATH) ?: $url;
    }
}
