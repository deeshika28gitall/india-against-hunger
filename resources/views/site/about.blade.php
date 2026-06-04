@extends('layouts.site')

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            @include('site.partials.section-heading', ['title' => 'About Us', 'subtitle' => 'Our Story'])
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="content-card p-4 p-lg-5 h-100">
                        <p>
                            {{ $about['intro'] ?? 'India Against Hunger is focused on reducing hunger through responsible food collection, distribution, and community partnerships across India.' }}
                        </p>
                        <p class="section-muted mb-0">
                            {{ $about['summary'] ?? 'This page is CMS-ready and designed to present the organization’s mission and values in a clean, accessible layout.' }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="info-card p-4 h-100">
                        <h3 class="h5 fw-bold mb-3">What We Do</h3>
                        <ul class="list-unstyled d-grid gap-3 mb-0">
                            <li>Food donation collection</li>
                            <li>Community distribution drives</li>
                            <li>Volunteer mobilization</li>
                            <li>Public awareness and outreach</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                @include('site.partials.section-heading', ['title' => 'Impact Statistics', 'subtitle' => 'Progress Snapshot'])
                <div class="row g-3">
                    @forelse ($statistics as $stat)
                        <div class="col-6 col-md-3">
                            <div class="stat-card p-4 text-center h-100">
                                <div class="stat-value text-success">{{ $stat->value }}</div>
                                <div class="stat-label">{{ $stat->label }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12"><div class="content-card p-4">Statistics are managed from the CMS.</div></div>
                    @endforelse
                </div>
            </div>

            <div class="mt-5">
                @include('site.partials.section-heading', ['title' => 'Mission & Vision', 'subtitle' => 'Core Principles'])
                <div class="row g-4">
                    @forelse ($missionItems as $item)
                        <div class="col-md-6">
                            <div class="info-card p-4 h-100">
                                <div class="section-chip mb-3">{{ $item->section_key }}</div>
                                <h3 class="h5 fw-bold">{{ $item->title }}</h3>
                                <p class="section-muted mb-0">{{ $item->content }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-12"><div class="content-card p-4">Mission and vision content will appear here.</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
