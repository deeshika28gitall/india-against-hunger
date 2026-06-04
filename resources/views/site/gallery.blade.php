@extends('layouts.site')

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            @include('site.partials.section-heading', ['title' => 'Gallery', 'subtitle' => 'On-the-Ground Moments'])
            <div class="row g-4">
                @forelse ($galleryItems as $item)
                    <div class="col-6 col-lg-3">
                        <div class="gallery-card overflow-hidden h-100">
                            @if ($item->file_path)
                                <img class="media-thumb w-100" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(ltrim($item->file_path, '/')) }}" alt="{{ $item->title }}">
                            @else
                                <div class="media-thumb d-grid place-items-center text-muted">Gallery item</div>
                            @endif
                            <div class="p-3">
                                <div class="fw-bold">{{ $item->title }}</div>
                                <div class="small text-secondary">{{ $item->caption ?? 'Public gallery media' }}</div>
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
