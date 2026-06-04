@extends('layouts.site')

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            @include('site.partials.section-heading', ['title' => 'Food Distribution Programs', 'subtitle' => 'Outreach Initiatives'])
            <div class="row g-4">
                @forelse ($programs as $program)
                    <div class="col-md-6 col-lg-4">
                        <div class="story-card p-4 h-100">
                            <span class="badge rounded-pill badge-soft mb-3">{{ $program->status ?? 'active' }}</span>
                            <h3 class="h5 fw-bold">{{ $program->title }}</h3>
                            <p class="section-muted mb-0">{{ $program->description ?? 'Program details will be updated from the admin CMS.' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><div class="content-card p-4">Programs will appear here after campaigns are added.</div></div>
                @endforelse
            </div>
            <div class="mt-4">
                {{ $programs->links() }}
            </div>
        </div>
    </section>
@endsection
