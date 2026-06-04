<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' | '.config('app.name') : config('app.name') }}</title>
    <meta name="description" content="India Against Hunger is a non-profit organization focused on reducing hunger through food collection and distribution across India.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/site.css') }}">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect rx='16' ry='16' width='64' height='64' fill='%23f97316'/%3E%3Cpath d='M32 12c7.2 6.8 12 14.4 12 22.1 0 7.4-5.4 15.3-12 19.9-6.6-4.6-12-12.5-12-19.9C20 26.4 24.8 18.8 32 12z' fill='white' opacity='.95'/%3E%3Cpath d='M32 24c3.7 3.6 6 7.5 6 11.2 0 3.7-2.7 7.7-6 10-3.3-2.3-6-6.3-6-10 0-3.7 2.3-7.6 6-11.2z' fill='%2316a34a'/%3E%3C/svg%3E">
</head>
<body class="site-shell">
<nav class="navbar navbar-expand-lg navbar-light site-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center text-dark" href="{{ route('home') }}" aria-label="{{ config('app.name') }} home">
            <span class="brand-mark">IAH</span>
            <span class="brand-copy">
                <strong>{{ config('app.name') }}</strong>
                <span>Orange for nourishment, green for growth</span>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="siteNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                @foreach ($navLinks as $link)
                    <li class="nav-item">
                        <a class="nav-link px-lg-3 py-2 {{ request()->routeIs($link['route']) ? 'active' : '' }}" href="{{ route($link['route']) }}" @if(request()->routeIs($link['route'])) aria-current="page" @endif>
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>

<main class="site-main">
    @yield('content')
</main>

<footer class="footer-panel mt-5 pt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="brand-mark">IAH</span>
                <div>
                    <div class="fw-bold">{{ config('app.name') }}</div>
                    <div class="small text-white-50">{{ $footerSettings['tagline'] ?? 'Fighting hunger with dignity' }}</div>
                </div>
            </div>
            <p class="text-white-50 mb-0">
                    {{ $footerSettings['copyright_text'] ?? 'India Against Hunger' }}
                </p>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="text-uppercase small text-white-50 mb-3">Quick Links</h6>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    @foreach ($navLinks as $link)
                        <li><a href="{{ route($link['route']) }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="text-uppercase small text-white-50 mb-3">Contact Information</h6>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><span class="text-white-50">Email:</span> {{ $contactInformation['email'] ?? 'info@indiaagainsthunger.org' }}</li>
                    <li><span class="text-white-50">Phone:</span> {{ $contactInformation['phone'] ?? '+91 00000 00000' }}</li>
                    <li><span class="text-white-50">{{ $contactInformation['address'] ?? 'India-wide operations' }}</span></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-uppercase small text-white-50 mb-3">Social Links</h6>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($socialLinks as $label => $url)
                        @if (! empty($url))
                            <a class="badge rounded-pill text-bg-light text-dark" href="{{ $url }}" target="_blank" rel="noopener">{{ ucfirst($label) }}</a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        <div class="soft-divider my-4"></div>
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 pb-4 small text-white-50">
            <span>© {{ now()->year }} {{ config('app.name') }}. All rights reserved.</span>
            <span>Built for responsive public information display.</span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
