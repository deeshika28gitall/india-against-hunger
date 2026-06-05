@extends('layouts.site')

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            @include('site.partials.section-heading', ['title' => 'Gallery', 'subtitle' => 'On-the-Ground Moments'])
            <div class="row g-4">
                @forelse ($galleryItems as $item)
                    <div class="col-6 col-lg-3">
                        <div class="gallery-card overflow-hidden h-100">
                            <img
                                class="media-thumb w-100"
                                src="{{ \App\Models\Gallery::resolveMediaUrl($item->file_path) ?? asset('images/homepage-hero-food-distribution.jpg') }}"
                                alt="Gallery image"
                            >
                        </div>
                    </div>
                @empty
                    <div class="col-12"><div class="content-card p-4">Gallery content will appear here.</div></div>
                @endforelse
            </div>
            <div class="mt-4">
                {{ $galleryItems->links() }}
            </div>
        </div>
    </section>
@endsection
