@extends('layouts.site')

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            @include('site.partials.section-heading', ['title' => 'Become a Volunteer', 'subtitle' => 'Join The Effort'])
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="content-card p-4 h-100">
                        <h3 class="h5 fw-bold mb-3">Volunteer With Us</h3>
                        <p class="section-muted mb-0">Share your details and we will keep your application in the volunteer queue for review by the admin team.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="content-card p-4">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger mb-3">
                                Please review the form and try again.
                            </div>
                        @endif
                        <form action="{{ route('volunteer.store') }}" method="post">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6"><input name="full_name" value="{{ old('full_name') }}" class="form-control form-control-lg @error('full_name') is-invalid @enderror" placeholder="Full name"></div>
                                <div class="col-md-6"><input name="phone" value="{{ old('phone') }}" class="form-control form-control-lg @error('phone') is-invalid @enderror" placeholder="Phone number"></div>
                                <div class="col-md-6"><input name="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="Email address"></div>
                                <div class="col-md-6"><input name="city" value="{{ old('city') }}" class="form-control form-control-lg @error('city') is-invalid @enderror" placeholder="City"></div>
                                <div class="col-md-6"><input name="availability" value="{{ old('availability') }}" class="form-control form-control-lg @error('availability') is-invalid @enderror" placeholder="Availability"></div>
                                <div class="col-md-6"><input name="skills" value="{{ old('skills') }}" class="form-control form-control-lg @error('skills') is-invalid @enderror" placeholder="Skills, one per line or comma separated"></div>
                                <div class="col-12"><textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Tell us why you'd like to volunteer">{{ old('notes') }}</textarea></div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-iaih-primary">Submit Interest</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
