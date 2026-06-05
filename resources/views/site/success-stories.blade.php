@extends('layouts.site')

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            @include('site.partials.section-heading', ['title' => 'Success Stories', 'subtitle' => 'Real-World Impact'])
            <div class="row g-4">
                @forelse ($stories as $story)
                    <div class="col-md-6 col-lg-4">
                        <div class="story-card h-100 overflow-hidden">
                            @php
                                $storyImage = \App\Models\SuccessStory::resolveMediaUrl($story->image_path);
                            @endphp
                            @if ($storyImage)
                                <img class="media-thumb w-100" src="{{ $storyImage }}" alt="{{ $story->title }}">
                            @else
                                <div class="media-thumb d-grid place-items-center text-muted">Story image</div>
                            @endif
                            <div class="p-4">
                                <h3 class="h5 fw-bold">{{ $story->title }}</h3>
                                <p class="section-muted mb-0">{{ $story->summary ?? \Illuminate\Support\Str::limit($story->story, 140) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><div class="content-card p-4">Success stories will appear here once published in CMS.</div></div>
                @endforelse
            </div>
            <div class="mt-4">
                {{ $stories->links() }}
            </div>
        </div>
    </section>
@endsection
