@extends('layouts.site')

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            @include('site.partials.section-heading', ['title' => 'Contact Us', 'subtitle' => 'We’d Love to Hear From You'])
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="content-card p-4 h-100">
                        <h3 class="h5 fw-bold mb-3">Contact Details</h3>
                        <div class="d-grid gap-3">
                            <div><strong>Email:</strong> {{ $contact['email'] ?? 'info@indiaagainsthunger.org' }}</div>
                            <div><strong>Phone:</strong> {{ $contact['phone'] ?? '+91 00000 00000' }}</div>
                            <div><strong>Address:</strong> {{ $contact['address'] ?? 'Pan-India community outreach network' }}</div>
                            <div><strong>Working Hours:</strong> {{ $contact['hours'] ?? 'Mon-Sat, 9:00 AM to 6:00 PM' }}</div>
                        </div>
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
                        <form action="{{ route('contact.store') }}" method="post">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6"><input name="name" value="{{ old('name') }}" class="form-control form-control-lg @error('name') is-invalid @enderror" placeholder="Your name"></div>
                                <div class="col-md-6"><input name="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="Email address"></div>
                                <div class="col-md-6"><input name="phone" value="{{ old('phone') }}" class="form-control form-control-lg @error('phone') is-invalid @enderror" placeholder="Phone number"></div>
                                <div class="col-md-6"><input name="subject" value="{{ old('subject') }}" class="form-control form-control-lg @error('subject') is-invalid @enderror" placeholder="Subject"></div>
                                <div class="col-12"><textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="5" placeholder="Message">{{ old('message') }}</textarea></div>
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
