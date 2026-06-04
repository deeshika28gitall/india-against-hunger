@extends('layouts.site')

@section('content')
    <section class="py-5">
        <div class="container py-lg-4">
            @include('site.partials.section-heading', ['title' => 'Donate', 'subtitle' => 'Support Food Relief'])
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="cta-card p-4 h-100">
                        <h3 class="h5 fw-bold mb-3">Food donations, awareness support, and community partnerships</h3>
                        <p class="section-muted mb-0">This page is a design placeholder for future donation journeys. It explains the mission clearly without introducing payment processing yet.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="content-card p-4">
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6"><input class="form-control form-control-lg" placeholder="Name / Organization"></div>
                                <div class="col-md-6"><input class="form-control form-control-lg" placeholder="Email address"></div>
                                <div class="col-md-6"><input class="form-control form-control-lg" placeholder="Phone number"></div>
                                <div class="col-md-6"><input class="form-control form-control-lg" placeholder="Donation type"></div>
                                <div class="col-12"><textarea class="form-control" rows="4" placeholder="Tell us about your donation"></textarea></div>
                                <div class="col-12">
                                    <button type="button" class="btn btn-iaih-primary">Proceed</button>
                                    <button type="button" class="btn btn-iaih-outline ms-2">Contact Us Instead</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
