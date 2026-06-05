<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\HeroSection;
use App\Models\HeroStatistic;
use App\Models\MissionVision;
use App\Models\OriginPressSection;
use App\Models\SiteSetting;
use App\Models\Statistic;
use App\Models\SuccessStory;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomepageCmsController extends Controller
{
    public function show(Request $request, string $page)
    {
        $config = $this->pageConfig($page);

        if (($config['type'] ?? null) === 'settings') {
            return view('admin.homepage.settings', [
                'page' => $page,
                'title' => $config['title'],
                'subtitle' => $config['subtitle'] ?? null,
                'sections' => $config['sections'],
                'values' => $this->loadSettingsGroup($config['group']),
                'backRoute' => $config['backRoute'] ?? null,
            ]);
        }

        $query = $this->resourceQuery($page);
        $search = $request->string('search')->trim()->toString();

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($config, $search): void {
                foreach (($config['searchable'] ?? []) as $column) {
                    $builder->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        $records = $query->paginate(20)->withQueryString();

        return view('admin.homepage.resource', [
            'page' => $page,
            'title' => $config['title'],
            'subtitle' => $config['subtitle'] ?? null,
            'routePrefix' => $config['routePrefix'],
            'createRoute' => $config['createRoute'] ?? ($config['routePrefix'].'.create'),
            'columns' => $config['columns'],
            'records' => $records,
            'search' => $search,
            'emptyMessage' => $config['emptyMessage'] ?? 'No records found.',
            'backRoute' => $config['backRoute'] ?? null,
        ]);
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        $config = $this->pageConfig($page);

        abort_unless(($config['type'] ?? null) === 'settings', 404);

        $flatFields = $this->flattenFields($config['sections']);
        $rules = [];

        foreach ($flatFields as $field) {
            $rules[$field['name']] = $this->fieldRules($field);
        }

        $validated = $request->validate($rules);

        foreach ($flatFields as $index => $field) {
            $value = $validated[$field['name']] ?? null;
            $value = $this->normalizeFieldValue($field, $value);

            SiteSetting::updateOrCreate(
                [
                    'group' => $config['group'],
                    'key' => $field['name'],
                ],
                [
                    'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value,
                    'type' => $field['type'] === 'json' ? 'json' : ($field['type'] ?? 'text'),
                    'is_public' => (bool) ($field['is_public'] ?? true),
                    'sort_order' => $index,
                ]
            );
        }

        return redirect()
            ->route('admin.homepage.'.$page)
            ->with('success', $config['title'].' updated successfully.');
    }

    private function pageConfig(string $page): array
    {
        return match ($page) {
            'hero' => [
                'type' => 'resource',
                'title' => 'Hero Section',
                'subtitle' => 'Manage the homepage hero banner, background image, and active states.',
                'routePrefix' => 'admin.hero-sections',
                'createRoute' => 'admin.hero-sections.create',
                'searchable' => ['badge_text', 'heading', 'highlight_word_1', 'highlight_word_2', 'description', 'support_line'],
                'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Hero Image', 'path' => 'image_path', 'type' => 'image', 'alt' => 'Hero background image'],
                    ['label' => 'Badge', 'path' => 'badge_text'],
                    ['label' => 'Heading', 'path' => 'heading', 'limit' => 48],
                    ['label' => 'Show Badge', 'path' => 'show_badge', 'type' => 'boolean'],
                    ['label' => 'Show Description', 'path' => 'show_description', 'type' => 'boolean'],
                    ['label' => 'Stats', 'path' => 'show_stats', 'type' => 'boolean'],
                    ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
                    ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
                    ['label' => 'Updated At', 'path' => 'updated_at', 'type' => 'datetime'],
                ],
            ],
            'hero-statistics' => [
                'type' => 'resource',
                'title' => 'Hero Statistics',
                'subtitle' => 'Manage the statistic cards shown inside the homepage hero.',
                'routePrefix' => 'admin.hero-statistics',
                'createRoute' => 'admin.hero-statistics.create',
                'searchable' => ['number', 'label'],
                'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Number', 'path' => 'number'],
                    ['label' => 'Label', 'path' => 'label'],
                    ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
                    ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
                    ['label' => 'Updated At', 'path' => 'updated_at', 'type' => 'datetime'],
                ],
            ],
            'about-preview' => [
                'type' => 'settings',
                'title' => 'About Preview',
                'subtitle' => 'Manage the homepage about teaser and feature cards.',
                'group' => 'about_preview',
                'backRoute' => 'admin.homepage.hero',
                'sections' => [
                    [
                        'title' => 'Intro Copy',
                        'fields' => [
                            ['name' => 'title', 'label' => 'Heading', 'type' => 'text'],
                            ['name' => 'subtitle', 'label' => 'Section Label', 'type' => 'text'],
                            ['name' => 'intro', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4],
                            ['name' => 'summary', 'label' => 'Support Copy', 'type' => 'textarea', 'rows' => 4],
                        ],
                    ],
                    [
                        'title' => 'Feature Cards',
                        'fields' => [
                            ['name' => 'highlight_1_title', 'label' => 'Card 1 Title', 'type' => 'text'],
                            ['name' => 'highlight_1_text', 'label' => 'Card 1 Description', 'type' => 'textarea', 'rows' => 3],
                            ['name' => 'highlight_2_title', 'label' => 'Card 2 Title', 'type' => 'text'],
                            ['name' => 'highlight_2_text', 'label' => 'Card 2 Description', 'type' => 'textarea', 'rows' => 3],
                            ['name' => 'highlight_3_title', 'label' => 'Card 3 Title', 'type' => 'text'],
                            ['name' => 'highlight_3_text', 'label' => 'Card 3 Description', 'type' => 'textarea', 'rows' => 3],
                        ],
                    ],
                ],
            ],
            'mission-vision' => [
                'type' => 'resource',
                'title' => 'Mission & Vision',
                'subtitle' => 'Manage the mission, vision, and values cards used on the homepage.',
                'routePrefix' => 'admin.mission-visions',
                'createRoute' => 'admin.mission-visions.create',
                'searchable' => ['section_key', 'title', 'content', 'icon'],
                'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Section', 'path' => 'section_key'],
                    ['label' => 'Title', 'path' => 'title'],
                    ['label' => 'Content', 'path' => 'content'],
                    ['label' => 'Icon', 'path' => 'icon'],
                    ['label' => 'Sort Order', 'path' => 'sort_order', 'type' => 'number'],
                    ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
                    ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
                ],
            ],
            'impact-statistics' => [
                'type' => 'resource',
                'title' => 'Impact Statistics',
                'subtitle' => 'Manage the homepage impact numbers and labels.',
                'routePrefix' => 'admin.statistics',
                'createRoute' => 'admin.statistics.create',
                'searchable' => ['section_key', 'label', 'value', 'icon'],
                'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Section', 'path' => 'section_key'],
                    ['label' => 'Label', 'path' => 'label'],
                    ['label' => 'Value', 'path' => 'value'],
                    ['label' => 'Icon', 'path' => 'icon'],
                    ['label' => 'Sort Order', 'path' => 'sort_order', 'type' => 'number'],
                    ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
                    ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
                ],
            ],
            'origin-press' => [
                'type' => 'resource',
                'title' => 'Origin / Press Section',
                'subtitle' => 'Manage the origin story cards, images, and press links shown before Success Stories.',
                'routePrefix' => 'admin.origin-press-sections',
                'createRoute' => 'admin.origin-press-sections.create',
                'searchable' => ['section_badge', 'section_heading', 'short_description', 'story_title', 'story_details'],
                'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Image', 'path' => 'image_path', 'type' => 'image', 'alt' => 'Origin / Press image'],
                    ['label' => 'Badge', 'path' => 'section_badge', 'limit' => 28],
                    ['label' => 'Heading', 'path' => 'section_heading', 'limit' => 34],
                    ['label' => 'Story Title', 'path' => 'story_title', 'limit' => 40],
                    ['label' => 'Links', 'path' => 'links_count', 'type' => 'number'],
                    ['label' => 'Featured', 'path' => 'is_featured', 'type' => 'boolean'],
                    ['label' => 'Active', 'path' => 'is_active', 'type' => 'boolean'],
                    ['label' => 'Order', 'path' => 'sort_order', 'type' => 'number'],
                    ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
                ],
            ],
            'success-stories' => [
                'type' => 'resource',
                'title' => 'Success Stories',
                'subtitle' => 'Manage the featured stories shown on the homepage.',
                'routePrefix' => 'admin.success-stories',
                'createRoute' => 'admin.success-stories.create',
                'searchable' => ['title', 'summary', 'story'],
                'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Image', 'path' => 'image_path', 'type' => 'image', 'alt' => 'Success story image'],
                    ['label' => 'Title', 'path' => 'title'],
                    ['label' => 'Summary', 'path' => 'summary', 'limit' => 60],
                    ['label' => 'Featured', 'path' => 'is_featured', 'type' => 'boolean'],
                    ['label' => 'Published At', 'path' => 'published_at', 'type' => 'datetime'],
                ],
            ],
            'gallery-preview' => [
                'type' => 'resource',
                'title' => 'Gallery Preview',
                'subtitle' => 'Manage the images used in the homepage gallery preview.',
                'routePrefix' => 'admin.gallery',
                'createRoute' => 'admin.gallery.create',
                'searchable' => ['file_path'],
                'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Image', 'path' => 'file_path', 'type' => 'image', 'alt' => 'Gallery image'],
                    ['label' => 'Featured', 'path' => 'is_featured', 'type' => 'boolean'],
                    ['label' => 'Sort Order', 'path' => 'sort_order', 'type' => 'number'],
                    ['label' => 'Created At', 'path' => 'created_at', 'type' => 'datetime'],
                ],
            ],
            'volunteer-cta' => [
                'type' => 'settings',
                'title' => 'Volunteer CTA',
                'subtitle' => 'Manage the volunteer call-to-action block on the homepage.',
                'group' => 'volunteer_cta',
                'backRoute' => 'admin.homepage.hero',
                'sections' => [
                    [
                        'title' => 'Call to Action',
                        'fields' => [
                            ['name' => 'badge', 'label' => 'Badge', 'type' => 'text'],
                            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4],
                            ['name' => 'button_text', 'label' => 'Button Text', 'type' => 'text'],
                            ['name' => 'button_url', 'label' => 'Button Link', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
            'donation-cta' => [
                'type' => 'settings',
                'title' => 'Donation CTA',
                'subtitle' => 'Manage the donation call-to-action block on the homepage.',
                'group' => 'donation_cta',
                'backRoute' => 'admin.homepage.hero',
                'sections' => [
                    [
                        'title' => 'Call to Action',
                        'fields' => [
                            ['name' => 'badge', 'label' => 'Badge', 'type' => 'text'],
                            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
                            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4],
                            ['name' => 'button_text', 'label' => 'Button Text', 'type' => 'text'],
                            ['name' => 'button_url', 'label' => 'Button Link', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
            'testimonials' => [
                'type' => 'resource',
                'title' => 'Testimonials',
                'subtitle' => 'Manage the homepage testimonials carousel cards.',
                'routePrefix' => 'admin.testimonials',
                'createRoute' => 'admin.testimonials.create',
                'searchable' => ['name', 'designation', 'organization', 'message'],
                'columns' => [
                    ['label' => 'ID', 'path' => 'id', 'type' => 'number'],
                    ['label' => 'Image', 'path' => 'image_path', 'type' => 'image', 'alt' => 'Testimonial photo'],
                    ['label' => 'Name', 'path' => 'name'],
                    ['label' => 'Designation', 'path' => 'designation'],
                    ['label' => 'Organization', 'path' => 'organization'],
                    ['label' => 'Rating', 'path' => 'rating', 'type' => 'number'],
                    ['label' => 'Published', 'path' => 'is_published', 'type' => 'boolean'],
                    ['label' => 'Published At', 'path' => 'published_at', 'type' => 'datetime'],
                ],
            ],
            'contact-section' => [
                'type' => 'settings',
                'title' => 'Contact Section',
                'subtitle' => 'Manage the contact block shown near the bottom of the homepage.',
                'group' => 'contact_section',
                'backRoute' => 'admin.homepage.hero',
                'sections' => [
                    [
                        'title' => 'Section Copy',
                        'fields' => [
                            ['name' => 'title', 'label' => 'Heading', 'type' => 'text'],
                            ['name' => 'subtitle', 'label' => 'Subheading', 'type' => 'text'],
                            ['name' => 'button_text', 'label' => 'Button Text', 'type' => 'text'],
                        ],
                    ],
                    [
                        'title' => 'Contact Details',
                        'fields' => [
                            ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
                            ['name' => 'coverage', 'label' => 'Coverage', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
            default => abort(404),
        };
    }

    private function resourceQuery(string $page): Builder
    {
        return match ($page) {
            'hero' => HeroSection::query()->orderByDesc('is_active')->orderBy('sort_order')->latest('updated_at'),
            'hero-statistics' => HeroStatistic::query()->orderBy('sort_order')->latest('updated_at'),
            'mission-vision' => MissionVision::query()->orderBy('section_key')->orderBy('sort_order')->latest('updated_at'),
            'impact-statistics' => Statistic::query()->orderBy('section_key')->orderBy('sort_order')->latest('updated_at'),
            'origin-press' => OriginPressSection::query()->withCount('links')->orderByDesc('is_featured')->orderBy('sort_order')->latest('updated_at'),
            'success-stories' => SuccessStory::query()->latest('published_at'),
            'gallery-preview' => Gallery::query()->orderBy('sort_order')->latest('updated_at'),
            'testimonials' => Testimonial::query()->latest('published_at'),
            default => abort(404),
        };
    }

    private function loadSettingsGroup(string $group): array
    {
        return SiteSetting::query()
            ->where('group', $group)
            ->orderBy('sort_order')
            ->get()
            ->mapWithKeys(function (SiteSetting $setting): array {
                return [$setting->key => $this->normalizeSettingValue($setting)];
            })
            ->all();
    }

    private function normalizeSettingValue(SiteSetting $setting): mixed
    {
        if (in_array($setting->type, ['json', 'array'], true)) {
            $decoded = json_decode((string) $setting->value, true);

            return json_last_error() === JSON_ERROR_NONE ? $decoded : $setting->value;
        }

        return $setting->value;
    }

    private function flattenFields(array $sections): array
    {
        return collect($sections)
            ->flatMap(fn (array $section) => $section['fields'] ?? [])
            ->values()
            ->all();
    }

    private function fieldRules(array $field): array
    {
        return match ($field['type'] ?? 'text') {
            'email' => ['nullable', 'email', 'max:255'],
            'textarea' => ['nullable', 'string'],
            'number' => ['nullable', 'integer', 'min:0'],
            'json' => ['nullable'],
            default => ['nullable', 'string', 'max:255'],
        };
    }

    private function normalizeFieldValue(array $field, mixed $value): mixed
    {
        if (($field['type'] ?? null) === 'json' && is_string($value)) {
            $decoded = json_decode($value, true);

            return json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
        }

        return $value;
    }
}
