<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Gallery;
use App\Models\HeroSection;
use App\Models\HeroStatistic;
use App\Models\MissionVision;
use App\Models\SiteSetting;
use App\Models\Statistic;
use App\Models\SuccessStory;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    private array $groupPages = [
        'homepage' => [
            'title' => 'Homepage CMS',
            'subtitle' => 'Manage the homepage hero and the main preview modules.',
            'rows' => [
                ['label' => 'Hero Section', 'description' => 'Hero banner, image, highlight words, and visibility toggles.', 'type' => 'resource', 'routePrefix' => 'admin.hero-sections', 'model' => HeroSection::class, 'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Badge', 'path' => 'badge_text'],
                    ['label' => 'Heading', 'path' => 'heading'],
                    ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
                ]],
                ['label' => 'Hero Stats', 'description' => 'Meals served, volunteers, and communities cards.', 'type' => 'resource', 'routePrefix' => 'admin.hero-statistics', 'model' => HeroStatistic::class, 'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Number', 'path' => 'number'],
                    ['label' => 'Label', 'path' => 'label'],
                    ['label' => 'Sort Order', 'path' => 'sort_order', 'type' => 'number'],
                    ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
                ]],
                ['label' => 'About Preview', 'description' => 'Homepage about teaser content.', 'type' => 'settings', 'section' => 'about_preview'],
                ['label' => 'Programs Preview', 'description' => 'Homepage programs teaser content.', 'type' => 'settings', 'section' => 'programs_preview'],
                ['label' => 'Success Stories Preview', 'description' => 'Homepage success story intro and teaser copy.', 'type' => 'settings', 'section' => 'success_stories_preview'],
                ['label' => 'Testimonials Preview', 'description' => 'Homepage testimonial intro and teaser copy.', 'type' => 'settings', 'section' => 'testimonials_preview'],
            ],
        ],
        'about' => [
            'title' => 'About CMS',
            'subtitle' => 'Shape the organization story, mission, and impact.',
            'rows' => [
                ['label' => 'About Hero', 'description' => 'Hero copy and imagery for the About page.', 'type' => 'settings', 'section' => 'about_hero'],
                ['label' => 'About Content', 'description' => 'Primary About page body copy.', 'type' => 'settings', 'section' => 'about_section'],
                ['label' => 'Mission & Vision', 'description' => 'Structured mission and vision blocks.', 'type' => 'resource', 'routePrefix' => 'admin.mission-visions', 'model' => MissionVision::class, 'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Section', 'path' => 'section_key'],
                    ['label' => 'Title', 'path' => 'title'],
                    ['label' => 'Content', 'path' => 'content'],
                    ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
                ]],
                ['label' => 'Statistics', 'description' => 'About page impact numbers.', 'type' => 'resource', 'routePrefix' => 'admin.statistics', 'model' => Statistic::class, 'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Section', 'path' => 'section_key'],
                    ['label' => 'Label', 'path' => 'label'],
                    ['label' => 'Value', 'path' => 'value'],
                    ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
                ]],
            ],
        ],
        'programs' => [
            'title' => 'Programs CMS',
            'subtitle' => 'Manage program hero content and active program cards.',
            'rows' => [
                ['label' => 'Programs Hero', 'description' => 'Top section for the programs page.', 'type' => 'settings', 'section' => 'programs_hero'],
                ['label' => 'Program Cards', 'description' => 'CRUD for campaign / program cards.', 'type' => 'resource', 'routePrefix' => 'admin.campaigns', 'model' => Campaign::class, 'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Title', 'path' => 'title'],
                    ['label' => 'Slug', 'path' => 'slug'],
                    ['label' => 'Status', 'path' => 'status'],
                ]],
                ['label' => 'Program Details', 'description' => 'Supporting narrative and detail content.', 'type' => 'settings', 'section' => 'program_details'],
            ],
        ],
        'gallery' => [
            'title' => 'Gallery CMS',
            'subtitle' => 'Control gallery hero copy and uploaded images.',
            'rows' => [
                ['label' => 'Gallery Hero', 'description' => 'Gallery page banner and intro copy.', 'type' => 'settings', 'section' => 'gallery_hero'],
                ['label' => 'Gallery Images', 'description' => 'Manage all gallery media items.', 'type' => 'resource', 'routePrefix' => 'admin.gallery', 'model' => Gallery::class, 'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Image', 'path' => 'file_path', 'type' => 'image', 'alt' => 'Gallery image'],
                    ['label' => 'Featured', 'path' => 'is_featured', 'type' => 'badge', 'map' => [
                        '1' => ['label' => 'Featured', 'class' => 'bg-success'],
                        '0' => ['label' => 'Regular', 'class' => 'bg-secondary'],
                    ]],
                    ['label' => 'Sort Order', 'path' => 'sort_order', 'type' => 'number'],
                ]],
            ],
        ],
        'volunteer' => [
            'title' => 'Volunteer CMS',
            'subtitle' => 'Manage volunteer landing copy and form settings.',
            'rows' => [
                ['label' => 'Volunteer Hero', 'description' => 'Volunteer page headline and hero copy.', 'type' => 'settings', 'section' => 'volunteer_hero'],
                ['label' => 'Volunteer Content', 'description' => 'Volunteer story, benefits, and support text.', 'type' => 'settings', 'section' => 'volunteer_content'],
                ['label' => 'Volunteer Form Settings', 'description' => 'Form labels and submission details.', 'type' => 'settings', 'section' => 'volunteer_form_settings'],
            ],
        ],
        'donate' => [
            'title' => 'Donate CMS',
            'subtitle' => 'Manage donation page content and donation settings.',
            'rows' => [
                ['label' => 'Donate Hero', 'description' => 'Donation page headline and banner copy.', 'type' => 'settings', 'section' => 'donate_hero'],
                ['label' => 'Donation Content', 'description' => 'Donation story and support messaging.', 'type' => 'settings', 'section' => 'donation_content'],
                ['label' => 'Donation Settings', 'description' => 'Donation form and campaign settings.', 'type' => 'settings', 'section' => 'donation_settings'],
            ],
        ],
        'contact' => [
            'title' => 'Contact CMS',
            'subtitle' => 'Manage contact page details and social links.',
            'rows' => [
                ['label' => 'Contact Hero', 'description' => 'Contact page banner content.', 'type' => 'settings', 'section' => 'contact_hero'],
                ['label' => 'Contact Information', 'description' => 'Email, phone, address, and hours.', 'type' => 'settings', 'section' => 'contact_information'],
                ['label' => 'Social Links', 'description' => 'Public social media profiles.', 'type' => 'settings', 'section' => 'social_media_links'],
            ],
        ],
        'footer' => [
            'title' => 'Footer CMS',
            'subtitle' => 'Manage footer text, links, and social media.',
            'rows' => [
                ['label' => 'Footer Content', 'description' => 'Copyright and footer tagline.', 'type' => 'settings', 'section' => 'footer_settings'],
                ['label' => 'Footer Links', 'description' => 'Footer navigation and resource links.', 'type' => 'settings', 'section' => 'footer_links'],
                ['label' => 'Social Media Links', 'description' => 'Footer and public social profiles.', 'type' => 'settings', 'section' => 'social_media_links'],
            ],
        ],
    ];

    private array $sectionTitles = [
        'about_hero' => 'About Hero',
        'about_preview' => 'About Preview',
        'about_section' => 'About Content',
        'programs_hero' => 'Programs Hero',
        'programs_preview' => 'Programs Preview',
        'programs_section' => 'Programs Section',
        'program_details' => 'Program Details',
        'gallery_hero' => 'Gallery Hero',
        'volunteer_hero' => 'Volunteer Hero',
        'volunteer_content' => 'Volunteer Content',
        'volunteer_form_settings' => 'Volunteer Form Settings',
        'donate_hero' => 'Donate Hero',
        'donation_content' => 'Donation Content',
        'donation_settings' => 'Donation Settings',
        'contact_hero' => 'Contact Hero',
        'contact_information' => 'Contact Information',
        'social_media_links' => 'Social Media Links',
        'footer_settings' => 'Footer Content',
        'footer_links' => 'Footer Links',
        'mission_vision' => 'Mission & Vision',
        'statistics_section' => 'Statistics',
        'success_stories_preview' => 'Success Stories Preview',
        'testimonials_preview' => 'Testimonials Preview',
    ];

    public function index()
    {
        return view('admin.cms.index', [
            'pages' => $this->groupPages,
        ]);
    }

    public function page(string $page)
    {
        abort_unless(array_key_exists($page, $this->groupPages), 404);

        $rows = collect($this->groupPages[$page]['rows'] ?? [])->map(function (array $row): array {
            $row['settings'] = collect();
            $row['records'] = collect();

            if (($row['type'] ?? null) === 'settings') {
                $row['settings'] = SiteSetting::query()
                    ->where('group', $row['section'])
                    ->orderBy('sort_order')
                    ->get();
            }

            if (($row['type'] ?? null) === 'resource') {
                $modelClass = $row['model'];
                $row['records'] = $modelClass::query()->latest()->get();
            }

            return $row;
        })->all();

        return view('admin.cms.page', [
            'pageKey' => $page,
            'page' => $this->groupPages[$page],
            'rows' => $rows,
        ]);
    }

    public function editSection(string $section)
    {
        abort_unless(array_key_exists($section, $this->sectionTitles), 404);

        return view('admin.cms.section', [
            'section' => $section,
            'title' => $this->sectionTitles[$section],
            'settings' => SiteSetting::query()->where('group', $section)->orderBy('sort_order')->get(),
        ]);
    }

    public function updateSection(Request $request, string $section)
    {
        abort_unless(array_key_exists($section, $this->sectionTitles), 404);

        $payload = $request->validate([
            'settings' => ['nullable', 'array'],
            'settings.*.key' => ['required', 'string', 'max:255'],
            'settings.*.value' => ['nullable'],
            'settings.*.type' => ['nullable', 'string', 'max:50'],
            'settings.*.is_public' => ['nullable', 'boolean'],
            'settings.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        foreach ($payload['settings'] ?? [] as $index => $setting) {
            SiteSetting::updateOrCreate(
                [
                    'group' => $section,
                    'key' => $setting['key'],
                ],
                [
                    'value' => is_array($setting['value'] ?? null)
                        ? json_encode($setting['value'], JSON_UNESCAPED_UNICODE)
                        : ($setting['value'] ?? null),
                    'type' => $setting['type'] ?? 'text',
                    'is_public' => (bool) ($setting['is_public'] ?? false),
                    'sort_order' => $setting['sort_order'] ?? $index,
                ]
            );
        }

        return redirect()
            ->route('admin.cms.section', $section)
            ->with('success', $this->sectionTitles[$section].' updated successfully.');
    }
}
