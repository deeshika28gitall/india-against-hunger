@extends('layouts.site')

@section('content')
    @php
        $contactEmail = $contactSection['email'] ?? $contact['email'] ?? '';
        $contactPhone = $contactSection['phone'] ?? $contact['phone'] ?? '';
        $contactAddress = $contactSection['coverage'] ?? $contact['address'] ?? '';
    @endphp

    <section class="hero-landing pt-0 pb-4 pb-lg-5">
        <div class="hero-landing__bg" style="--hero-bg: url('{{ $hero['background_url'] }}');">
            <div class="container hero-landing__content pt-4 pt-lg-4 pb-4 pb-lg-5">
                <div class="hero-landing__inner">
                    @if ($hero['show_badge'])
                        <span class="hero-badge mb-3">{{ $hero['badge_text'] }}</span>
                    @endif
                    <h1 class="hero-title mb-3">
                        {!! $hero['heading_html'] !!}
                    </h1>
                    @if ($hero['show_description'])
                        <p class="hero-subtitle mb-4">
                            {{ $hero['description'] }}
                        </p>
                    @endif
                    @if (! empty($hero['support_line']))
                        <p class="hero-trust-line mb-4">{{ $hero['support_line'] }}</p>
                    @endif
                    @if ($hero['show_stats'])
                        <div class="hero-stat-grid">
                            @foreach ($hero['statistics'] as $stat)
                                <div class="hero-stat-card">
                                    <div class="hero-stat-value">{{ $stat['number'] }}</div>
                                    <div class="hero-stat-label">{{ $stat['label'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            @include('site.partials.section-heading', ['title' => $aboutPreview['title'] ?? '', 'subtitle' => $aboutPreview['subtitle'] ?? ''])
            <div class="row g-4 align-items-stretch">
                        <div class="col-lg-7">
                            <div class="content-card p-4 p-lg-5 h-100">
                        <p class="mb-3">
                            {{ $aboutPreview['intro'] ?? '' }}
                        </p>
                        <p class="section-muted mb-0">
                            {{ $aboutPreview['summary'] ?? '' }}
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
            @include('site.partials.section-heading', ['title' => 'Mission & Vision', 'subtitle' => ''])
            <div class="row g-4">
                @foreach ($missionItems as $item)
                    <div class="col-md-6 col-xl-4">
                        <div class="info-card h-100 p-4">
                            <div class="category-badge mb-3">{{ $item->section_key }}</div>
                            <h3 class="h5 fw-bold">{{ $item->title }}</h3>
                            <p class="section-muted mb-0">{{ $item->content }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => 'Impact Statistics', 'subtitle' => ''])
            <div class="row g-3">
                @foreach ($statistics as $stat)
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
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-4 bg-cream">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => $programsPreview['title'] ?? '', 'subtitle' => $programsPreview['subtitle'] ?? ''])
            @if (! empty($programsPreview['intro'] ?? null))
                <p class="section-muted mb-4">{{ $programsPreview['intro'] }}</p>
            @endif
            <div class="row g-4 align-items-stretch">
                @foreach ($programs as $program)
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
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => $storiesPreview['title'] ?? '', 'subtitle' => $storiesPreview['subtitle'] ?? ''])
            @if (! empty($storiesPreview['intro'] ?? null))
                <p class="section-muted mb-4">{{ $storiesPreview['intro'] }}</p>
            @endif
            <div class="row g-4">
                @foreach ($stories as $story)
                    <div class="col-md-6 col-lg-4">
                        <div class="story-card h-100 overflow-hidden">
                            <img class="media-thumb w-100" src="{{ $story->image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url(ltrim($story->image_path, '/')) : asset('images/homepage-hero-food-distribution.jpg') }}" alt="{{ $story->title }}">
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
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-4 bg-cream">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => $gallerySection['title'] ?? '', 'subtitle' => $gallerySection['subtitle'] ?? ''])
            <div class="row g-4">
                @foreach ($galleryItems as $item)
                    <div class="col-6 col-lg-4">
                        <div class="gallery-card overflow-hidden h-100">
                            <img
                                class="media-thumb w-100"
                                src="{{ \App\Models\Gallery::resolveMediaUrl($item->file_path) ?? asset('images/homepage-hero-food-distribution.jpg') }}"
                                alt="Gallery image"
                            >
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="cta-card p-4 p-lg-5 h-100" style="background: linear-gradient(135deg, rgba(76, 175, 80, 0.11), rgba(245, 250, 245, 0.96));">
                        <span class="section-chip mb-3">{{ $volunteerCta['badge'] ?? '' }}</span>
                        <h2 class="section-title h1 mb-3">{{ $volunteerCta['heading'] ?? '' }}</h2>
                        <p class="section-muted mb-4">{{ $volunteerCta['description'] ?? '' }}</p>
                        <a href="{{ $volunteerCta['button_url'] ?? route('volunteer') }}" class="btn btn-iaih-outline">{{ $volunteerCta['button_text'] ?? '' }}</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="cta-card p-4 p-lg-5 h-100" style="background: linear-gradient(135deg, rgba(243, 156, 18, 0.1), rgba(255, 253, 248, 0.98));">
                        <span class="section-chip mb-3">{{ $donationCta['badge'] ?? '' }}</span>
                        <h2 class="section-title h1 mb-3">{{ $donationCta['heading'] ?? '' }}</h2>
                        <p class="section-muted mb-4">{{ $donationCta['description'] ?? '' }}</p>
                        <a href="{{ $donationCta['button_url'] ?? route('donate') }}" class="btn btn-iaih-primary">{{ $donationCta['button_text'] ?? '' }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 bg-cream">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => $testimonialsPreview['title'] ?? '', 'subtitle' => $testimonialsPreview['subtitle'] ?? ''])
            @if (! empty($testimonialsPreview['intro'] ?? null))
                <p class="section-muted mb-4">{{ $testimonialsPreview['intro'] }}</p>
            @endif
            <div class="row g-4">
                @foreach ($testimonials as $testimonial)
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
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container py-4">
            @include('site.partials.section-heading', ['title' => $contactSection['title'] ?? '', 'subtitle' => $contactSection['subtitle'] ?? ''])
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="content-card p-4 h-100">
                        <h3 class="h5 fw-bold mb-3">{{ $contactSection['title'] ?? 'Contact Information' }}</h3>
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
                                    <button type="submit" class="btn btn-iaih-primary">{{ $contactSection['button_text'] ?? 'Send Message' }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
