@extends('layouts.site')

@section('content')
    @php
        $heroCtaText = $hero['cta_text'] ?? 'Donate Food';
        $heroCtaUrl = $hero['cta_url'] ?? route('donate');
        $heroSecondaryCtaText = $hero['secondary_cta_text'] ?? 'Become a Volunteer';
        $heroSecondaryCtaUrl = $hero['secondary_cta_url'] ?? route('volunteer');
        $heroImage = $hero['image_path'] ?? null;
        $heroImageUrl = $heroImage ? \Illuminate\Support\Facades\Storage::disk('public')->url(ltrim($heroImage, '/')) : null;
        $heroImageAlt = $hero['image_alt'] ?? 'India Against Hunger hero image';
        $contactEmail = $contact['email'] ?? 'info@indiaagainsthunger.org';
        $contactPhone = $contact['phone'] ?? '+91 00000 00000';
        $contactAddress = $contact['address'] ?? 'Pan-India community outreach network';

        $aboutHighlights = [
            ['title' => 'Food first', 'text' => $about['highlight_1_text'] ?? 'Collecting and redirecting surplus food to communities that need it most.', 'icon' => '+', 'tone' => 'orange'],
            ['title' => 'Community led', 'text' => $about['highlight_2_text'] ?? 'Volunteer-powered outreach that keeps local response human and responsive.', 'icon' => '↗', 'tone' => 'green'],
            ['title' => 'Transparent CMS', 'text' => $about['highlight_3_text'] ?? 'Editable public content that keeps the story current without changing the site structure.', 'icon' => '✓', 'tone' => 'orange'],
        ];

        $heroSignals = [
            ['title' => $hero['signal_1_title'] ?? 'Food relief', 'text' => $hero['signal_1_text'] ?? 'Donations and distribution campaigns', 'icon' => '↑', 'tone' => 'orange'],
            ['title' => $hero['signal_2_title'] ?? 'Volunteer network', 'text' => $hero['signal_2_text'] ?? 'Community action across India', 'icon' => '↗', 'tone' => 'green'],
            ['title' => $hero['signal_3_title'] ?? 'Live updates', 'text' => $hero['signal_3_text'] ?? 'CMS-managed public storytelling', 'icon' => '◎', 'tone' => 'orange'],
        ];

        $impactIcons = ['🍲', '🌱', '🤝', '📍'];
    @endphp

    <section class="py-5">
        <div class="container py-lg-4">
            <div class="hero-panel rounded-5 p-4 p-lg-5">
                <div class="row align-items-center g-5 position-relative">
                    <div class="col-lg-7">
                        <span class="section-chip mb-3">India Against Hunger</span>
                        <h1 class="display-4 fw-bold section-title mb-3">
                            {{ $hero['headline'] ?? 'Fighting hunger across India with warmth, trust, and action.' }}
                        </h1>
                        <p class="lead section-muted mb-4 pe-lg-5">
                            {{ $hero['subheadline'] ?? 'A human-centered public website for food collection, distribution, volunteers, and impact stories, all driven by CMS content.' }}
                        </p>
                        <div class="d-flex flex-wrap gap-3 mb-4">
                            <a href="{{ $heroCtaUrl }}" class="btn btn-iaih-primary btn-lg">{{ $heroCtaText }}</a>
                            <a href="{{ $heroSecondaryCtaUrl }}" class="btn btn-iaih-outline btn-lg">{{ $heroSecondaryCtaText }}</a>
                        </div>
                        <div class="hero-trust-grid">
                            <div class="hero-trust-item">
                                <strong>Orange-led urgency</strong>
                                <span>Immediate action for hunger relief</span>
                            </div>
                            <div class="hero-trust-item">
                                <strong>Green-led hope</strong>
                                <span>Growth, resilience, and community care</span>
                            </div>
                            <div class="hero-trust-item">
                                <strong>CMS driven</strong>
                                <span>Content can be updated without changing code</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 hero-visual">
                        <div class="content-card p-4 p-lg-4">
                            @if ($heroImageUrl)
                                <img class="media-thumb w-100 mb-4" src="{{ $heroImageUrl }}" alt="{{ $heroImageAlt }}">
                            @else
                                <div class="media-thumb d-grid place-items-center text-muted mb-4">Hero image</div>
                            @endif
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <div class="eyebrow mb-2">CMS Driven</div>
                                    <div class="fw-bold">Hero banner, CTA, and messaging stay editable from the admin panel</div>
                                </div>
                                <span class="badge rounded-pill badge-soft badge-orange">Live</span>
                            </div>
                            <div class="d-grid gap-3">
                                @foreach ($heroSignals as $signal)
                                    <div class="feature-card p-3">
                                        <div class="d-flex gap-3 align-items-start">
                                            <span class="feature-badge feature-badge--{{ $signal['tone'] }}">{{ $signal['icon'] ?? '+' }}</span>
                                            <div>
                                                <div class="fw-bold">{{ $signal['title'] }}</div>
                                                <div class="small text-secondary">{{ $signal['text'] }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            @include('site.partials.section-heading', ['title' => 'About Preview', 'subtitle' => 'Who We Are'])
            <div class="row g-4 align-items-stretch">
                        <div class="col-lg-7">
                            <div class="content-card p-4 p-lg-5 h-100">
                        <p class="mb-3">
                            {{ $about['intro'] ?? 'India Against Hunger is a non-profit organization dedicated to reducing hunger by collecting food donations and distributing food to needy people living on streets, in slums, shelters, orphanages, old-age homes, and underserved communities across India.' }}
                        </p>
                        <p class="section-muted mb-0">
                            {{ $about['summary'] ?? 'The public website is designed to reflect CMS-managed content, giving administrators a simple way to update the organization’s story, mission, and impact.' }}
                        </p>
                            </div>
                        </div>
                <div class="col-lg-5">
                    <div class="feature-grid">
                        @foreach ($aboutHighlights as $highlight)
                            <div class="feature-card p-4">
                                <div class="d-flex gap-3 align-items-start">
                                    <span class="feature-badge feature-badge--{{ $highlight['tone'] }}">{{ $highlight['icon'] }}</span>
                                    <div>
                                        <div class="fw-bold mb-1">{{ $highlight['title'] }}</div>
                                        <div class="section-muted small mb-0">{{ $highlight['text'] }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 bg-cream">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => 'Mission & Vision', 'subtitle' => 'Our Purpose'])
            <div class="row g-4">
                @forelse ($missionItems as $item)
                    <div class="col-md-6 col-xl-4">
                        <div class="info-card h-100 p-4">
                            <div class="category-badge mb-3">{{ $item->section_key }}</div>
                            <h3 class="h5 fw-bold">{{ $item->title }}</h3>
                            <p class="section-muted mb-0">{{ $item->content }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="content-card p-4">CMS-managed mission and vision entries will appear here.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => 'Impact Statistics', 'subtitle' => 'Measuring Change'])
            <div class="row g-3">
                @forelse ($statistics as $stat)
                    <div class="col-6 col-lg-3">
                        <div class="stat-card p-4 h-100">
                            <div class="d-flex align-items-start justify-content-between mb-4">
                                <span class="stat-icon stat-icon--orange">★</span>
                                <span class="badge rounded-pill badge-soft">Impact</span>
                            </div>
                            <div class="stat-value">{{ $stat->value }}</div>
                            <div class="stat-label mt-2">{{ $stat->label }}</div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="content-card p-4">Impact statistics will be managed from the CMS.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-4 bg-cream">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => $programsSection['title'] ?? 'Food Distribution Programs', 'subtitle' => $programsSection['subtitle'] ?? 'Current Outreach'])
            <div class="row g-4 align-items-stretch">
                @forelse ($programs as $program)
                    <div class="col-md-6 col-lg-4">
                        <div class="story-card h-100 overflow-hidden">
                            <div class="p-4 h-100 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="category-badge">{{ $program->status ?? 'active' }}</span>
                                    <span class="stat-icon stat-icon--green">→</span>
                                </div>
                                <h3 class="h5 fw-bold">{{ $program->title }}</h3>
                                <p class="section-muted mb-0 flex-grow-1">{{ \Illuminate\Support\Str::limit($program->description ?? 'Program details will be maintained from the admin panel.', 120) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="content-card p-4">Programs will appear here once campaigns are added in the admin panel.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => $storiesSection['title'] ?? 'Success Stories', 'subtitle' => $storiesSection['subtitle'] ?? 'Community Impact'])
            <div class="row g-4">
                @forelse ($stories as $story)
                    <div class="col-md-6 col-lg-4">
                        <div class="story-card h-100 overflow-hidden">
                            @if ($story->image_path)
                                <img class="media-thumb w-100" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(ltrim($story->image_path, '/')) }}" alt="{{ $story->title }}">
                            @else
                                <div class="media-thumb d-grid place-items-center text-muted">Story image</div>
                            @endif
                            <div class="p-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="category-badge">Story</span>
                                    <span class="small text-secondary">Featured story</span>
                                </div>
                                <h3 class="h5 fw-bold">{{ $story->title }}</h3>
                                <p class="section-muted mb-0">{{ \Illuminate\Support\Str::limit($story->summary ?? $story->story, 120) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="content-card p-4">Success stories will be shown here after CMS updates.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-4 bg-cream">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => $gallerySection['title'] ?? 'Gallery Preview', 'subtitle' => $gallerySection['subtitle'] ?? 'Moments on the Ground'])
            <div class="row g-4">
                @forelse ($galleryItems as $item)
                    <div class="col-6 col-lg-4">
                        <div class="gallery-card overflow-hidden h-100">
                            @if ($item->file_path)
                                <img class="media-thumb w-100" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(ltrim($item->file_path, '/')) }}" alt="{{ $item->title }}">
                            @else
                                <div class="media-thumb d-grid place-items-center text-muted">Gallery media</div>
                            @endif
                            <div class="p-3 p-lg-4">
                                <div class="fw-bold">{{ $item->title }}</div>
                                <div class="small text-secondary">{{ $item->caption ?? 'Gallery item' }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="content-card p-4">Gallery items will be displayed here from the admin panel.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="cta-card p-4 p-lg-5 h-100" style="background: linear-gradient(135deg, rgba(76, 175, 80, 0.11), rgba(245, 250, 245, 0.96));">
                        <span class="section-chip mb-3">Volunteer With Us</span>
                        <h2 class="section-title h1 mb-3">Help us serve more meals and reach more communities.</h2>
                        <p class="section-muted mb-4">Join our volunteer network and support food drives, collection events, and community outreach efforts.</p>
                        <a href="{{ route('volunteer') }}" class="btn btn-iaih-outline">Become a Volunteer</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="cta-card p-4 p-lg-5 h-100" style="background: linear-gradient(135deg, rgba(243, 156, 18, 0.1), rgba(255, 253, 248, 0.98));">
                        <span class="section-chip mb-3">Donate With Purpose</span>
                        <h2 class="section-title h1 mb-3">Support food collection and distribution activities across India.</h2>
                        <p class="section-muted mb-4">This interface is ready for future donation workflows, but for now it keeps the public experience clear and informational.</p>
                        <a href="{{ route('donate') }}" class="btn btn-iaih-primary">Donate</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 bg-cream">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => $testimonialsSection['title'] ?? 'Testimonials', 'subtitle' => $testimonialsSection['subtitle'] ?? 'Voices From the Community'])
            <div class="row g-4">
                @forelse ($testimonials as $testimonial)
                    <div class="col-lg-4">
                        <div class="testimonial-card p-4 h-100">
                            <div class="d-flex gap-3 align-items-center mb-3">
                                <span class="story-icon">“</span>
                                <div>
                                    <div class="fw-bold">{{ $testimonial->name }}</div>
                                    <div class="small text-secondary">{{ $testimonial->designation ?? $testimonial->organization }}</div>
                                </div>
                            </div>
                            <p class="mb-0 section-muted">{{ $testimonial->message }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="content-card p-4">Testimonials will appear after CMS publication.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => $contactSection['title'] ?? 'Contact Section', 'subtitle' => $contactSection['subtitle'] ?? 'Stay Connected'])
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="content-card p-4 h-100">
                        <h3 class="h5 fw-bold mb-3">Contact Information</h3>
                        <div class="d-grid gap-3">
                            <div><strong>Email:</strong> {{ $contactEmail }}</div>
                            <div><strong>Phone:</strong> {{ $contactPhone }}</div>
                            <div><strong>Coverage:</strong> {{ $contactAddress }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="content-card p-4 h-100">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger mb-3">Please review the form and try again.</div>
                        @endif
                        <form action="{{ route('contact.store') }}" method="post">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6"><input name="name" value="{{ old('name') }}" class="form-control form-control-lg @error('name') is-invalid @enderror" placeholder="Your name"></div>
                                <div class="col-md-6"><input name="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="Email address"></div>
                                <div class="col-12"><input name="subject" value="{{ old('subject') }}" class="form-control form-control-lg @error('subject') is-invalid @enderror" placeholder="Subject"></div>
                                <div class="col-12"><textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4" placeholder="Message">{{ old('message') }}</textarea></div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-iaih-primary">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
