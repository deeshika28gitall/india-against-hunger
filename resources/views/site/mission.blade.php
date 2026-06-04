@extends('layouts.site')

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            @include('site.partials.section-heading', ['title' => 'Our Mission', 'subtitle' => 'Purpose and Direction'])
            <div class="row g-4">
                @forelse ($missionItems as $item)
                    <div class="col-lg-4">
                        <div class="story-card p-4 h-100">
                            <div class="section-chip mb-3">{{ $item->section_key }}</div>
                            <h3 class="h5 fw-bold">{{ $item->title }}</h3>
                            <p class="section-muted mb-0">{{ $item->content }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="content-card p-4">Mission content is controlled from the CMS.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
