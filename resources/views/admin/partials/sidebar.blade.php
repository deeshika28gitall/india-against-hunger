@php
    $icons = [
        'dashboard' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 13h6V4H4v9Zm10 7h6V11h-6v9ZM14 4v5h6V4h-6ZM4 20h6v-3H4v3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
        'users' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="9" cy="7" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M22 21v-2a3.5 3.5 0 0 0-2.5-3.35" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M16.5 4.2a3 3 0 0 1 0 5.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'volunteers' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 11.5c2.4-2.4 4.5-2.4 6.9 0l1.1 1.1 1.1-1.1c2.4-2.4 4.5-2.4 6.9 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M5 20c1.4-3 3.1-4.5 5-4.5S13.6 17 15 20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M18 9a3 3 0 1 0-6 0c0 2.6 3 4.5 3 4.5s3-1.9 3-4.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
        'donors' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s-7-4.4-9.3-8.3A5.8 5.8 0 0 1 12 6.6a5.8 5.8 0 0 1 9.3 6.1C19 16.6 12 21 12 21Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
        'beneficiaries' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 21v-1.5A5.5 5.5 0 0 1 8.5 14h7A5.5 5.5 0 0 1 21 19.5V21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M17.5 4.5a2.5 2.5 0 0 1 0 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'food-donations' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 8h16v10H4z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M7 8V5h10v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 12h8M8 15h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'food-distributions' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 14h13v4H3z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M16 15h3l2 2v1h-5z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="6" cy="19" r="1.5" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="19" r="1.5" stroke="currentColor" stroke-width="1.8"/><path d="M7 10h4l1 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'campaigns' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 11v2l9 3V8L3 11Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 8h3a4 4 0 0 1 0 8h-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M5 14l1.5 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'gallery' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="5" width="16" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="m8 13 2-2 3 3 2-2 3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="9" r="1" fill="currentColor"/></svg>',
        'testimonials' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 18H5l1.2-4.2A6 6 0 0 1 12 9h0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 18h-3l1.2-4.2A6 6 0 0 1 20 9h0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 3l1.1 2.2 2.4.3-1.7 1.7.4 2.4-2.2-1.2-2.2 1.2.4-2.4-1.7-1.7 2.4-.3L12 3Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>',
        'contact-enquiries' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="m4.5 7.5 7.5 5 7.5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'cms' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h10M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="18" cy="12" r="2" stroke="currentColor" stroke-width="1.8"/></svg>',
        'reports' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 19V5m0 14h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M7 15l3-3 2 2 5-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'settings' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 15.2a3.2 3.2 0 1 0 0-6.4 3.2 3.2 0 0 0 0 6.4Z" stroke="currentColor" stroke-width="1.8"/><path d="M19.4 13a7.7 7.7 0 0 0 .1-2l2-1.2-2-3.4-2.2.6a8 8 0 0 0-1.7-1L15.2 3h-4.4L10 5a8 8 0 0 0-1.7 1l-2.2-.6-2 3.4 2 1.2a7.7 7.7 0 0 0 .1 2l-2 1.2 2 3.4 2.2-.6a8 8 0 0 0 1.7 1l.6 2h4.4l.6-2a8 8 0 0 0 1.7-1l2.2.6 2-3.4-2-1.2Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>',
        'profile' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'logout' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 17H6a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M13 8l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M17 12H9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
    ];

    $menuItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard'],
    ];

    $navGroups = [
        [
            'key' => 'homepage',
            'label' => 'Homepage CMS',
            'icon' => 'cms',
            'children' => [
                ['label' => 'Hero Section', 'route' => 'admin.homepage.hero', 'pattern' => 'admin.homepage.hero', 'icon' => 'cms'],
                ['label' => 'Hero Statistics', 'route' => 'admin.homepage.hero-statistics', 'pattern' => 'admin.homepage.hero-statistics', 'icon' => 'reports'],
                ['label' => 'About Preview', 'route' => 'admin.homepage.about-preview', 'pattern' => 'admin.homepage.about-preview', 'icon' => 'dashboard'],
                ['label' => 'Mission & Vision', 'route' => 'admin.homepage.mission-vision', 'pattern' => 'admin.homepage.mission-vision', 'icon' => 'campaigns'],
                ['label' => 'Impact Statistics', 'route' => 'admin.homepage.impact-statistics', 'pattern' => 'admin.homepage.impact-statistics', 'icon' => 'reports'],
                ['label' => 'Origin / Press Section', 'route' => 'admin.homepage.origin-press', 'pattern' => 'admin.homepage.origin-press', 'icon' => 'reports'],
                ['label' => 'Success Stories', 'route' => 'admin.homepage.success-stories', 'pattern' => 'admin.homepage.success-stories', 'icon' => 'testimonials'],
                ['label' => 'Gallery Preview', 'route' => 'admin.homepage.gallery-preview', 'pattern' => 'admin.homepage.gallery-preview', 'icon' => 'gallery'],
                ['label' => 'Volunteer CTA', 'route' => 'admin.homepage.volunteer-cta', 'pattern' => 'admin.homepage.volunteer-cta', 'icon' => 'volunteers'],
                ['label' => 'Donation CTA', 'route' => 'admin.homepage.donation-cta', 'pattern' => 'admin.homepage.donation-cta', 'icon' => 'donors'],
                ['label' => 'Testimonials', 'route' => 'admin.homepage.testimonials', 'pattern' => 'admin.homepage.testimonials', 'icon' => 'testimonials'],
                ['label' => 'Contact Section', 'route' => 'admin.homepage.contact-section', 'pattern' => 'admin.homepage.contact-section', 'icon' => 'contact-enquiries'],
            ],
        ],
        [
            'key' => 'site-layout',
            'label' => 'Site Layout CMS',
            'icon' => 'cms',
            'children' => [
                ['label' => 'Navbar Settings', 'route' => 'admin.navbar-settings.index', 'pattern' => 'admin.navbar-settings.*', 'icon' => 'settings'],
                ['label' => 'Navbar Links', 'route' => 'admin.navbar-links.index', 'pattern' => 'admin.navbar-links.*', 'icon' => 'gallery'],
                ['label' => 'Footer Settings', 'route' => 'admin.footer-settings.index', 'pattern' => 'admin.footer-settings.*', 'icon' => 'settings'],
                ['label' => 'Footer Links', 'route' => 'admin.footer-links.index', 'pattern' => 'admin.footer-links.*', 'icon' => 'reports'],
                ['label' => 'Social Links', 'route' => 'admin.social-links.index', 'pattern' => 'admin.social-links.*', 'icon' => 'contact-enquiries'],
            ],
        ],
        [
            'key' => 'people',
            'label' => 'People',
            'icon' => 'users',
            'children' => [
                ['label' => 'Users', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'users'],
                ['label' => 'Volunteers', 'route' => 'admin.volunteers.index', 'pattern' => 'admin.volunteers.*', 'icon' => 'volunteers'],
                ['label' => 'Donors', 'route' => 'admin.donors.index', 'pattern' => 'admin.donors.*', 'icon' => 'donors'],
                ['label' => 'Beneficiaries', 'route' => 'admin.beneficiaries.index', 'pattern' => 'admin.beneficiaries.*', 'icon' => 'beneficiaries'],
            ],
        ],
        [
            'key' => 'operations',
            'label' => 'Operations',
            'icon' => 'campaigns',
            'children' => [
                ['label' => 'Food Donations', 'route' => 'admin.food-donations.index', 'pattern' => 'admin.food-donations.*', 'icon' => 'food-donations'],
                ['label' => 'Food Distribution', 'route' => 'admin.food-distributions.index', 'pattern' => 'admin.food-distributions.*', 'icon' => 'food-distributions'],
                ['label' => 'Campaigns', 'route' => 'admin.campaigns.index', 'pattern' => 'admin.campaigns.*', 'icon' => 'campaigns'],
            ],
        ],
        [
            'key' => 'content',
            'label' => 'Content',
            'icon' => 'gallery',
            'children' => [
                ['label' => 'Gallery', 'route' => 'admin.gallery.index', 'pattern' => 'admin.gallery.*', 'icon' => 'gallery'],
                ['label' => 'Testimonials', 'route' => 'admin.testimonials.index', 'pattern' => 'admin.testimonials.*', 'icon' => 'testimonials'],
            ],
        ],
        [
            'key' => 'communication',
            'label' => 'Communication',
            'icon' => 'contact-enquiries',
            'children' => [
                ['label' => 'Contact Enquiries', 'route' => 'admin.contact-enquiries.index', 'pattern' => 'admin.contact-enquiries.*', 'icon' => 'contact-enquiries'],
            ],
        ],
        [
            'key' => 'analytics',
            'label' => 'Analytics',
            'icon' => 'reports',
            'children' => [
                ['label' => 'Reports', 'route' => 'admin.reports.index', 'pattern' => 'admin.reports.*', 'icon' => 'reports'],
            ],
        ],
        [
            'key' => 'system',
            'label' => 'System',
            'icon' => 'settings',
            'children' => [
                ['label' => 'Settings', 'route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'icon' => 'settings'],
                ['label' => 'Profile', 'route' => 'admin.profile.edit', 'pattern' => 'admin.profile.*', 'icon' => 'profile'],
            ],
        ],
    ];
@endphp

<div class="d-flex flex-column h-100">
    <div class="admin-brand">
        <div class="admin-brand-actions">
            <div class="admin-brand-copy">
                <h4 class="mb-0 fw-semibold">India Against Hunger</h4>
                <small class="text-white-50">Admin Panel</small>
            </div>
            <button
                type="button"
                id="admin-sidebar-toggle"
                class="admin-sidebar-toggle"
                aria-expanded="true"
                aria-label="Collapse sidebar"
                title="Collapse sidebar"
            >
                <span class="collapse-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M8 5l8 7-8 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </button>
        </div>
    </div>

    <nav class="nav flex-column admin-nav">
        @foreach ($menuItems as $item)
            @php
                $itemPattern = $item['pattern'] ?? null;
            @endphp
            <a
                class="nav-link {{ $itemPattern && request()->routeIs($itemPattern) ? 'active' : '' }}"
                href="{{ route($item['route']) }}"
                title="{{ $item['label'] }}"
                aria-label="{{ $item['label'] }}"
            >
                <span class="admin-nav-icon">{!! $icons[$item['icon']] !!}</span>
                <span class="admin-nav-label">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="admin-cms-section-label">Navigation</div>
    <div class="admin-cms-groups">
        @foreach ($navGroups as $group)
            @php
                $currentSection = request()->routeIs('admin.cms.section') ? request()->route('section') : null;
                $groupActive = collect($group['children'] ?? [])->contains(function (array $child) use ($currentSection): bool {
                    $childPattern = $child['pattern'] ?? null;
                    $childSection = $child['params']['section'] ?? null;

                    if ($childPattern && request()->routeIs($childPattern)) {
                        return true;
                    }

                    return is_string($currentSection) && $childSection === $currentSection;
                });
            @endphp
            <div class="admin-cms-group {{ $groupActive ? 'is-open' : '' }}" data-cms-group="{{ $group['key'] }}" data-cms-open="{{ $groupActive ? 'true' : 'false' }}">
                <div class="admin-cms-group-head">
                    <button
                        type="button"
                        class="admin-cms-group-link {{ $groupActive ? 'active' : '' }}"
                        data-cms-group-toggle="{{ $group['key'] }}"
                        aria-expanded="{{ $groupActive ? 'true' : 'false' }}"
                        title="{{ $group['label'] }}"
                        aria-label="{{ $group['label'] }}"
                    >
                        <span class="d-flex align-items-center gap-2 min-w-0">
                            <span class="admin-nav-icon">{!! $icons[$group['icon']] !!}</span>
                            <span class="admin-nav-label text-truncate">{{ $group['label'] }}</span>
                        </span>
                        <span class="admin-cms-group-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M8 5l8 7-8 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </button>
                </div>
                <div class="admin-cms-group-panel {{ $groupActive ? 'is-open' : '' }}" data-cms-panel="{{ $group['key'] }}">
                    @foreach ($group['children'] as $child)
                        @php
                            $childSection = $child['params']['section'] ?? null;
                            $childPattern = $child['pattern'] ?? null;
                            $childActive = ($childPattern ? request()->routeIs($childPattern) : false) && ! $childSection;
                            $childActive = $childActive || (is_string($currentSection) && $childSection === $currentSection);
                        @endphp
                        <a
                            href="{{ route($child['route'], $child['params'] ?? []) }}"
                            class="admin-cms-child-link {{ $childActive ? 'active' : '' }}"
                            title="{{ $child['label'] }}"
                            aria-label="{{ $child['label'] }}"
                        >
                            <span class="admin-nav-icon">{!! $icons[$child['icon']] !!}</span>
                            <span class="admin-nav-label">{{ $child['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-auto pt-3">
        <form method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2" title="Logout" aria-label="Logout">
                <span class="admin-nav-icon">{!! $icons['logout'] !!}</span>
                <span class="admin-logout-label">Logout</span>
            </button>
        </form>
    </div>
</div>
