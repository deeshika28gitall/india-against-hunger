@extends('layouts.guest')

@push('styles')
    <style>
        :root {
            --iaih-orange: #f97316;
            --iaih-orange-deep: #ea580c;
            --iaih-green: #16a34a;
            --iaih-green-deep: #15803d;
            --iaih-ink: #1f2937;
            --iaih-muted: #6b7280;
            --iaih-shadow: 0 18px 50px rgba(15, 23, 42, 0.08);
        }

        .auth-login-page {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: stretch;
            justify-content: center;
            padding: clamp(8px, 1.4vw, 16px);
            background:
                radial-gradient(circle at 18% 18%, rgba(255, 240, 226, 0.28), transparent 20%),
                radial-gradient(circle at 80% 20%, rgba(255, 228, 192, 0.18), transparent 22%),
                linear-gradient(135deg, #6f1d1b 0%, #c04f14 32%, #e86a10 58%, #d68a10 100%);
        }

        .auth-login-grid {
            position: relative;
            z-index: 2;
            width: min(1080px, 100%);
            display: grid;
            grid-template-columns: minmax(0, 0.87fr) minmax(0, 0.97fr);
            gap: clamp(12px, 1.6vw, 22px);
            align-items: center;
            margin: auto;
        }

        .auth-login-orb {
            position: absolute;
            border-radius: 999px;
            filter: blur(20px);
            opacity: 0.55;
            animation: authFloat 10s ease-in-out infinite;
        }

        .auth-login-orb--orange {
            width: 260px;
            height: 260px;
            top: -70px;
            left: -78px;
            background: rgba(255, 255, 255, 0.14);
        }

        .auth-login-orb--green {
            width: 210px;
            height: 210px;
            right: -48px;
            bottom: 18px;
            background: rgba(220, 252, 231, 0.16);
            animation-delay: -4s;
        }

        .auth-login-hero {
            color: #fff;
            align-items: center;
            min-height: 100vh;
        }

        .auth-login-hero__inner {
            max-width: 520px;
            padding: clamp(6px, 1vw, 12px);
        }

        .auth-kicker {
            display: inline-flex;
            align-items: center;
            padding: 0.36rem 0.72rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(12px);
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.11em;
            text-transform: uppercase;
        }

        .auth-hero-title {
            margin: 0.58rem 0 0.34rem;
            font-size: clamp(2rem, 3.35vw, 3.34rem);
            line-height: 0.95;
            font-weight: 900;
            letter-spacing: -0.06em;
            text-shadow: 0 18px 48px rgba(17, 24, 39, 0.22);
        }

        .auth-hero-copy {
            max-width: 500px;
            margin-bottom: 0.72rem;
            font-size: 0.94rem;
            line-height: 1.56;
            color: rgba(255, 255, 255, 0.9);
        }

        .auth-badge-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-bottom: 0.72rem;
        }

        .auth-stat-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.42rem 0.72rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(12px);
            box-shadow: 0 10px 30px rgba(17, 24, 39, 0.12);
            font-size: 0.75rem;
            font-weight: 700;
        }

        .auth-illustration-card {
            position: relative;
            padding: 0.74rem;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(18px);
            box-shadow: 0 28px 70px rgba(15, 23, 42, 0.18);
            max-height: 286px;
        }

        .auth-illustration {
            border-radius: 18px;
            overflow: hidden;
        }

        .auth-illustration svg {
            width: 100%;
            height: 214px;
            display: block;
            object-fit: cover;
        }

        .auth-floating-card {
            position: absolute;
            display: grid;
            gap: 0.12rem;
            padding: 0.58rem 0.74rem;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--iaih-ink);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.14);
            backdrop-filter: blur(14px);
            animation: authFloat 6.5s ease-in-out infinite;
        }

        .auth-floating-card--top {
            top: -10px;
            right: 10px;
        }

        .auth-floating-card--bottom {
            bottom: -10px;
            left: 16px;
            animation-delay: -2.8s;
        }

        .auth-floating-card__label {
            color: var(--iaih-muted);
            font-size: 0.64rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .auth-login-panel {
            display: flex;
            justify-content: center;
        }

        .auth-login-card {
            width: min(100%, 458px);
            padding: clamp(18px, 1.9vw, 24px);
            border-radius: 26px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.24);
            box-shadow: 0 26px 70px rgba(17, 24, 39, 0.22);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
        }

        .auth-login-brand {
            display: flex;
            align-items: center;
            gap: 0.78rem;
            margin-bottom: 0.78rem;
        }

        .auth-logo-wrap {
            width: 48px;
            height: 48px;
            flex: 0 0 auto;
        }

        .auth-logo-image,
        .auth-logo-fallback {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            object-fit: cover;
            display: grid;
            place-items: center;
        }

        .auth-logo-fallback {
            background: linear-gradient(135deg, var(--iaih-orange), #ef4444 52%, var(--iaih-green) 100%);
            color: #fff;
            font-weight: 900;
            letter-spacing: -0.04em;
            box-shadow: 0 16px 34px rgba(17, 24, 39, 0.18);
        }

        .auth-brand-title {
            color: #fff;
            font-size: 0.98rem;
            font-weight: 900;
            letter-spacing: -0.03em;
        }

        .auth-brand-subtitle {
            color: rgba(255, 255, 255, 0.82);
            font-size: 0.78rem;
        }

        .auth-login-copy {
            margin-bottom: 0.72rem;
        }

        .auth-panel-title {
            color: #fff;
            font-size: clamp(1.42rem, 2.05vw, 1.78rem);
            font-weight: 900;
            letter-spacing: -0.04em;
            margin-bottom: 0.16rem;
        }

        .auth-panel-text {
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.5;
            font-size: 0.89rem;
        }

        .auth-alert {
            border: 0;
            border-radius: 18px;
            backdrop-filter: blur(12px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.12);
        }

        .auth-field {
            margin-bottom: 0.58rem;
        }

        .auth-label {
            color: rgba(255, 255, 255, 0.92);
            font-weight: 700;
            margin-bottom: 0.36rem;
            font-size: 0.84rem;
        }

        .auth-input-shell {
            position: relative;
        }

        .auth-input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: rgba(31, 41, 55, 0.55);
            pointer-events: none;
        }

        .auth-input-icon svg {
            width: 18px;
            height: 18px;
        }

        .auth-control.form-control {
            height: 47px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.36);
            background: rgba(255, 255, 255, 0.94);
            padding-left: 3rem;
            padding-right: 5.4rem;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7), 0 10px 22px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            font-size: 0.92rem;
        }

        .auth-control.form-control:focus {
            border-color: rgba(249, 115, 22, 0.8);
            box-shadow: 0 0 0 0.25rem rgba(249, 115, 22, 0.16), 0 12px 24px rgba(15, 23, 42, 0.08);
            transform: translateY(-1px);
        }

        .auth-control::placeholder {
            color: #9ca3af;
        }

        .auth-password-toggle {
            position: absolute;
            right: 9px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            border-radius: 999px;
            background: rgba(234, 88, 12, 0.09);
            color: var(--iaih-orange-deep);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            padding: 0.3rem 0.66rem;
            transition: background 0.2s ease, transform 0.2s ease, color 0.2s ease;
        }

        .auth-password-toggle:hover {
            background: rgba(249, 115, 22, 0.18);
            transform: translateY(-50%) translateY(-1px);
        }

        .auth-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin: 0.68rem 0 0.82rem;
        }

        .auth-check {
            min-height: 1.4rem;
            margin-bottom: 0;
            padding-left: 1.8rem;
        }

        .auth-check-input {
            width: 1.12rem;
            height: 1.12rem;
            margin-top: 0.12rem;
            border-radius: 0.42rem;
            border: 1px solid rgba(255, 255, 255, 0.5);
            background-color: rgba(255, 255, 255, 0.86);
        }

        .auth-check-input:checked {
            background-color: var(--iaih-orange);
            border-color: var(--iaih-orange);
        }

        .auth-check-label {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 0.86rem;
        }

        .auth-forgot-link {
            color: rgba(255, 255, 255, 0.92);
            font-weight: 700;
            text-decoration: none;
        }

        .auth-forgot-link:hover {
            color: #fff;
            text-decoration: underline;
        }

        .auth-submit-btn {
            height: 47px;
            border: 0;
            border-radius: 15px;
            color: #fff;
            font-weight: 900;
            letter-spacing: 0.02em;
            background: linear-gradient(135deg, #c94e11 0%, #ea6f14 48%, #1f8f47 100%);
            box-shadow: 0 18px 34px rgba(194, 78, 17, 0.26);
            transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease;
            font-size: 0.92rem;
        }

        .auth-submit-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 24px 42px rgba(234, 88, 12, 0.34);
            filter: brightness(1.02);
        }

        .auth-submit-btn:disabled {
            opacity: 0.92;
            cursor: wait;
            transform: none;
        }

        .auth-footer-note {
            margin-top: 0.8rem;
            color: rgba(255, 255, 255, 0.84);
            font-size: 0.83rem;
            line-height: 1.48;
        }

        .auth-mini-footer {
            margin-top: 0.76rem;
            padding-top: 0.7rem;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            color: rgba(255, 255, 255, 0.76);
            font-size: 0.75rem;
        }

        .auth-alt-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            margin-top: 0.72rem;
            color: rgba(255, 255, 255, 0.86);
            font-size: 0.83rem;
        }

        .auth-alt-link a {
            color: #fff;
            font-weight: 800;
            text-decoration: none;
        }

        .auth-alt-link a:hover {
            text-decoration: underline;
        }

        @keyframes authFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        @media (max-width: 991.98px) {
            .auth-login-page { padding: 18px; }
            .auth-login-grid {
                grid-template-columns: 1fr;
                max-width: 540px;
            }
            .auth-login-panel {
                width: 100%;
            }
            .auth-login-card {
                width: 100%;
                background: rgba(255, 255, 255, 0.2);
            }
        }

        @media (max-width: 575.98px) {
            .auth-login-page { padding: 12px; }
            .auth-login-card {
                padding: 16px;
                border-radius: 22px;
            }
            .auth-brand-title { font-size: 1rem; }
            .auth-brand-subtitle { font-size: 0.82rem; }
            .auth-control.form-control {
                height: 48px;
                border-radius: 14px;
            }
            .auth-submit-btn {
                height: 48px;
                border-radius: 14px;
            }
            .auth-meta-row {
                flex-direction: column;
                align-items: flex-start;
                margin-bottom: 0.86rem;
            }
            .auth-floating-card {
                display: none;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $logoRecord = \App\Models\SiteSetting::query()
            ->whereIn('key', ['logo_path', 'logo', 'brand_logo', 'site_logo'])
            ->orderByRaw("CASE `key` WHEN 'logo_path' THEN 0 WHEN 'logo' THEN 1 WHEN 'brand_logo' THEN 2 WHEN 'site_logo' THEN 3 ELSE 4 END")
            ->first();

        $logoPath = $logoRecord?->value ? \Illuminate\Support\Facades\Storage::disk('public')->url(ltrim((string) $logoRecord->value, '/')) : null;
    @endphp

    <main class="auth-login-page">
        <div class="auth-login-orb auth-login-orb--orange"></div>
        <div class="auth-login-orb auth-login-orb--green"></div>
        <div class="auth-login-grid">
            <section class="auth-login-hero d-none d-lg-flex">
                <div class="auth-login-hero__inner">
                    <span class="auth-kicker">Food Distribution & Hunger Relief</span>
                    <h1 class="auth-hero-title">India Against Hunger</h1>
                    <p class="auth-hero-copy">
                        A modern control center for food drives, volunteer coordination, and community impact reporting.
                    </p>

                    <div class="auth-badge-row">
                        <span class="auth-stat-badge">Food Drives</span>
                        <span class="auth-stat-badge">Volunteers</span>
                        <span class="auth-stat-badge">Communities Served</span>
                    </div>

                    <div class="auth-illustration-card">
                        <div class="auth-floating-card auth-floating-card--top">
                            <span class="auth-floating-card__label">Live Campaigns</span>
                            <strong>12 Active Drives</strong>
                        </div>
                        <div class="auth-illustration" aria-hidden="true">
                            <svg viewBox="0 0 640 420" role="img">
                                <defs>
                                    <linearGradient id="loginHeroGradient" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#fff3e6" />
                                        <stop offset="55%" stop-color="#ffe0bd" />
                                        <stop offset="100%" stop-color="#d9f4df" />
                                    </linearGradient>
                                </defs>
                                <rect x="0" y="0" width="640" height="420" rx="32" fill="url(#loginHeroGradient)"></rect>
                                <circle cx="115" cy="110" r="54" fill="#f97316" opacity=".18"></circle>
                                <circle cx="520" cy="95" r="72" fill="#16a34a" opacity=".16"></circle>
                                <circle cx="510" cy="300" r="118" fill="#f97316" opacity=".12"></circle>
                                <path d="M152 278c39-30 77-53 114-69 20-9 41-13 61-12 20 1 40 7 59 18 18 11 37 19 57 25 31 9 61 9 91 0" fill="none" stroke="#ea580c" stroke-width="18" stroke-linecap="round" opacity=".38"></path>
                                <path d="M128 286c29-12 56-18 81-18 24 0 46 5 67 16 20 11 41 16 62 16 21 0 42-5 64-15 22-10 43-15 62-15 20 0 42 6 66 18" fill="none" stroke="#16a34a" stroke-width="14" stroke-linecap="round" opacity=".35"></path>
                                <g transform="translate(165 134)">
                                    <rect x="0" y="0" width="120" height="162" rx="26" fill="#fff" opacity=".95"></rect>
                                    <rect x="20" y="24" width="80" height="10" rx="5" fill="#fed7aa"></rect>
                                    <rect x="20" y="48" width="56" height="10" rx="5" fill="#bbf7d0"></rect>
                                    <rect x="20" y="78" width="86" height="10" rx="5" fill="#ffd6b0"></rect>
                                    <rect x="20" y="102" width="66" height="10" rx="5" fill="#bbf7d0"></rect>
                                    <circle cx="60" cy="134" r="18" fill="#f97316"></circle>
                                </g>
                                <g transform="translate(328 112)">
                                    <rect x="0" y="0" width="152" height="186" rx="30" fill="#fff" opacity=".92"></rect>
                                    <circle cx="76" cy="52" r="28" fill="#16a34a" opacity=".9"></circle>
                                    <path d="M52 118c14-16 30-24 48-24s34 8 48 24" stroke="#1f2937" stroke-width="10" stroke-linecap="round" fill="none" opacity=".7"></path>
                                    <rect x="28" y="140" width="96" height="12" rx="6" fill="#f97316" opacity=".55"></rect>
                                </g>
                                <g transform="translate(86 216)">
                                    <rect x="0" y="0" width="118" height="140" rx="26" fill="#fff" opacity=".9"></rect>
                                    <path d="M22 58h74M22 82h52M22 106h66" stroke="#16a34a" stroke-width="12" stroke-linecap="round" opacity=".55"></path>
                                    <circle cx="86" cy="34" r="14" fill="#f97316" opacity=".8"></circle>
                                </g>
                            </svg>
                        </div>
                        <div class="auth-floating-card auth-floating-card--bottom">
                            <span class="auth-floating-card__label">Community Reach</span>
                            <strong>48 Districts</strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="auth-login-panel">
                <div class="auth-login-card">
                    <div class="auth-login-brand">
                        <div class="auth-logo-wrap">
                            @if ($logoPath)
                                <img src="{{ $logoPath }}" alt="India Against Hunger logo" class="auth-logo-image">
                            @else
                                <div class="auth-logo-fallback">IAH</div>
                            @endif
                        </div>
                        <div>
                            <div class="auth-brand-title">India Against Hunger</div>
                            <div class="auth-brand-subtitle">Food Distribution & Hunger Relief Platform</div>
                        </div>
                    </div>

                    <div class="auth-login-copy">
                        <h1 class="auth-panel-title">Admin Login</h1>
                        <p class="auth-panel-text mb-0">
                            Sign in to manage CMS content, reports, enquiries, and volunteer operations.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-info auth-alert">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger auth-alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="admin-login-form" method="post" action="{{ route('admin.login.store') }}" novalidate>
                        @csrf

                        <div class="auth-field">
                            <label class="form-label auth-label" for="email">Email</label>
                            <div class="auth-input-shell">
                                <span class="auth-input-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M4 6h16v12H4z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                        <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    class="form-control auth-control"
                                    value="{{ old('email') }}"
                                    placeholder="admin@indiaagainsthunger.org"
                                    required
                                    autocomplete="email"
                                >
                            </div>
                        </div>

                        <div class="auth-field">
                            <label class="form-label auth-label" for="password">Password</label>
                            <div class="auth-input-shell">
                                <span class="auth-input-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <path d="M7 11V8a5 5 0 0 1 10 0v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        <rect x="5" y="11" width="14" height="10" rx="3" stroke="currentColor" stroke-width="1.8"/>
                                    </svg>
                                </span>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    class="form-control auth-control auth-control--password"
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="current-password"
                                >
                                <button type="button" class="auth-password-toggle" id="toggle-password" aria-label="Show password">
                                    Show
                                </button>
                            </div>
                        </div>

                        <div class="auth-meta-row">
                            <div class="form-check auth-check">
                                <input class="form-check-input auth-check-input" type="checkbox" name="remember" value="1" id="remember">
                                <label class="form-check-label auth-check-label" for="remember">Remember me</label>
                            </div>

                            @if (Route::has('password.request'))
                                <a class="auth-forgot-link" href="{{ route('password.request') }}">Forgot password?</a>
                            @endif
                        </div>

                        <button class="btn auth-submit-btn w-100" type="submit" id="login-submit">
                            <span class="auth-submit-text">Login to Dashboard</span>
                            <span class="auth-submit-spinner spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </form>

                    <div class="auth-footer-note">
                        <span>Secure admin access for content, reports, and volunteer management.</span>
                    </div>

                    @if (Route::has('admin.register'))
                        <div class="auth-alt-link">
                            <span>Don’t have an account?</span>
                            <a href="{{ route('admin.register') }}">Create account</a>
                        </div>
                    @endif

                    <footer class="auth-mini-footer">
                        <span>&copy; India Against Hunger</span>
                    </footer>
                </div>
            </section>
        </div>
    </main>

    <script>
        (function () {
            const form = document.getElementById('admin-login-form');
            const submitBtn = document.getElementById('login-submit');
            const spinner = submitBtn.querySelector('.auth-submit-spinner');
            const submitText = submitBtn.querySelector('.auth-submit-text');
            const password = document.getElementById('password');
            const toggle = document.getElementById('toggle-password');

            if (toggle && password) {
                toggle.addEventListener('click', function () {
                    const isHidden = password.type === 'password';
                    password.type = isHidden ? 'text' : 'password';
                    toggle.textContent = isHidden ? 'Hide' : 'Show';
                    toggle.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
                });
            }

            if (form && submitBtn && spinner && submitText) {
                form.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    spinner.classList.remove('d-none');
                    submitText.textContent = 'Signing in...';
                });
            }
        })();
    </script>
@endsection
