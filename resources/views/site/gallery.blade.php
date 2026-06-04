@extends('layouts.site')

@section('content')
    @php
        $resolveMediaUrl = function (?string $path): string {
            if (! $path) {
                return asset('images/homepage-hero-food-distribution.jpg');
            }

            $storedPath = ltrim($path, '/');

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($storedPath)) {
                return \Illuminate\Support\Facades\Storage::disk('public')->url($storedPath);
            }

            if (\Illuminate\Support\Str::startsWith($storedPath, 'images/')) {
                return asset($storedPath);
            }

            return asset('images/homepage-hero-food-distribution.jpg');
        };
    @endphp

    <section class="py-5">
        <div class="container py-lg-4">
            @include('site.partials.section-heading', ['title' => 'Gallery', 'subtitle' => 'On-the-Ground Moments'])
            <div class="row g-4">
                @forelse ($galleryItems as $item)
                    <div class="col-6 col-lg-3">
                        <div class="gallery-card overflow-hidden h-100">
                            <img class="media-thumb w-100" src="{{ $resolveMediaUrl($item->file_path) }}" alt="{{ $item->title ?? 'Gallery image' }}">
                            <div class="p-3 p-lg-4">
                                <div class="small text-secondary">Community gallery moment</div>
                            </div>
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
