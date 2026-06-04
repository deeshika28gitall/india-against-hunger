<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    private array $sections = [
        'homepage_hero' => 'Homepage Hero Section',
        'about_section' => 'About Section',
        'mission_vision' => 'Mission & Vision',
        'statistics_section' => 'Statistics Section',
        'programs_section' => 'Programs Section',
        'success_stories' => 'Success Stories',
        'gallery_section' => 'Gallery Section',
        'testimonials_section' => 'Testimonials Section',
        'footer_settings' => 'Footer Settings',
        'contact_information' => 'Contact Information',
        'social_media_links' => 'Social Media Links',
    ];

    public function index()
    {
        return view('admin.cms.index', [
            'sections' => $this->sections,
        ]);
    }

    public function edit(string $section)
    {
        abort_unless(array_key_exists($section, $this->sections), 404);

        return view('admin.cms.section', [
            'section' => $section,
            'title' => $this->sections[$section],
            'settings' => SiteSetting::query()->where('group', $section)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, string $section)
    {
        abort_unless(array_key_exists($section, $this->sections), 404);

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
            ->route('admin.cms.edit', $section)
            ->with('success', $this->sections[$section].' updated successfully.');
    }
}
