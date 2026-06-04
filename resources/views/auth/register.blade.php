@extends('layouts.guest')

@push('styles')
    <style>
        :root {
            --iaih-orange: #f97316;
            --iaih-orange-deep: #ea580c;
            --iaih-green: #16a34a;
            --iaih-ink: #1f2937;
            --iaih-muted: #6b7280;
        }

        .auth-login-page {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            background:
                radial-gradient(circle at 18% 18%, rgba(255, 240, 226, 0.24), transparent 20%),
                radial-gradient(circle at 80% 20%, rgba(255, 228, 192, 0.16), transparent 22%),
                linear-gradient(135deg, #6f1d1b 0%, #c04f14 32%, #e86a10 58%, #d68a10 100%);
        }

        .auth-login-grid {
            position: relative;
            z-index: 2;
            width: min(1060px, 100%);
            display: grid;
            grid-template-columns: 0.9fr 1fr;
            gap: 16px;
            align-items: center;
        }

        .auth-login-orb {
            position: absolute;
            border-radius: 999px;
            filter: blur(18px);
            opacity: 0.5;
            animation: authFloat 10s ease-in-out infinite;
        }

        .auth-login-orb--orange {
            width: 210px;
            height: 210px;
            top: -60px;
            left: -56px;
            background: rgba(255, 255, 255, 0.14);
        }

        .auth-login-orb--green {
            width: 170px;
            height: 170px;
            right: -30px;
            bottom: 10px;
            background: rgba(220, 252, 231, 0.16);
            animation-delay: -4s;
        }

        .auth-login-hero {
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .auth-login-hero__inner {
            max-width: 490px;
        }

        .auth-kicker {
            display: inline-flex;
            align-items: center;
            padding: 0.3rem 0.68rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(12px);
            font-size: 0.64rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .auth-hero-title {
            margin: 0.45rem 0 0.28rem;
            font-size: clamp(1.9rem, 2.9vw, 2.95rem);
            line-height: 0.94;
            font-weight: 900;
            letter-spacing: -0.06em;
        }

        .auth-hero-copy {
            margin-bottom: 0.6rem;
            font-size: 0.88rem;
            line-height: 1.45;
            color: rgba(255, 255, 255, 0.9);
            max-width: 450px;
        }

        .auth-badge-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.38rem;
            margin-bottom: 0.62rem;
        }

        .auth-stat-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.34rem 0.64rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(12px);
            font-size: 0.69rem;
            font-weight: 700;
        }

        .auth-illustration-card {
            position: relative;
            max-height: 220px;
            padding: 0.6rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(18px);
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.18);
        }

        .auth-illustration {
            border-radius: 14px;
            overflow: hidden;
        }

        .auth-illustration svg {
            display: block;
            width: 100%;
            height: 156px;
            object-fit: cover;
        }

        .auth-floating-card {
            position: absolute;
            display: grid;
            gap: 0.08rem;
            padding: 0.48rem 0.64rem;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--iaih-ink);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.12);
            backdrop-filter: blur(14px);
            animation: authFloat 6.5s ease-in-out infinite;
        }

        .auth-floating-card--top {
            top: -10px;
            right: 10px;
        }

        .auth-floating-card--bottom {
            bottom: -8px;
            left: 14px;
            animation-delay: -2.8s;
        }

        .auth-floating-card__label {
            color: var(--iaih-muted);
            font-size: 0.58rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .auth-login-panel {
            display: flex;
            justify-content: center;
        }

        .auth-login-card {
            width: min(100%, 500px);
            padding: 16px 18px 14px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.24);
            box-shadow: 0 24px 60px rgba(17, 24, 39, 0.2);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
        }

        .auth-login-brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 0.6rem;
        }

        .auth-logo-wrap {
            width: 42px;
            height: 42px;
            flex: 0 0 auto;
        }

        .auth-logo-image,
        .auth-logo-fallback {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            object-fit: cover;
            display: grid;
            place-items: center;
        }

        .auth-logo-fallback {
            background: linear-gradient(135deg, var(--iaih-orange), #ef4444 52%, var(--iaih-green) 100%);
            color: #fff;
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .auth-brand-title {
            color: #fff;
            font-size: 0.88rem;
            font-weight: 900;
            letter-spacing: -0.03em;
        }

        .auth-brand-subtitle {
            color: rgba(255, 255, 255, 0.82);
            font-size: 0.72rem;
        }

        .auth-login-copy {
            margin-bottom: 0.5rem;
        }

        .auth-panel-title {
            color: #fff;
            font-size: clamp(1.2rem, 1.7vw, 1.45rem);
            font-weight: 900;
            letter-spacing: -0.04em;
            margin-bottom: 0.1rem;
        }

        .auth-panel-text {
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.35;
            font-size: 0.8rem;
        }

        .auth-alert {
            border: 0;
            border-radius: 14px;
            margin-bottom: 0.5rem;
        }

        .auth-field {
            margin-bottom: 0.38rem;
        }

        .auth-label {
            color: rgba(255, 255, 255, 0.92);
            font-weight: 700;
            margin-bottom: 0.22rem;
            font-size: 0.76rem;
        }

        .auth-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.38rem 0.65rem;
        }

        .auth-span-2 {
            grid-column: 1 / -1;
        }

        .auth-input-shell {
            position: relative;
        }

        .auth-input-icon {
            position: absolute;
            left: 14px;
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
            height: 44px;
            border-radius: 13px;
            border: 1px solid rgba(255, 255, 255, 0.36);
            background: rgba(255, 255, 255, 0.94);
            padding-left: 2.75rem;
            padding-right: 4.5rem;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7), 0 10px 20px rgba(15, 23, 42, 0.05);
            font-size: 0.84rem;
        }

        .auth-control.form-control:focus {
            border-color: rgba(249, 115, 22, 0.8);
            box-shadow: 0 0 0 0.25rem rgba(249, 115, 22, 0.14);
        }

        .auth-password-toggle {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            border-radius: 999px;
            background: rgba(234, 88, 12, 0.09);
            color: var(--iaih-orange-deep);
            font-size: 0.64rem;
            font-weight: 800;
            padding: 0.28rem 0.58rem;
        }

        .auth-submit-btn {
            height: 44px;
            border-radius: 13px;
            border: 0;
            color: #fff;
            font-weight: 900;
            font-size: 0.86rem;
            background: linear-gradient(135deg, #c94e11 0%, #ea6f14 48%, #1f8f47 100%);
        }

        .auth-submit-btn:hover {
            color: #fff;
        }

        .auth-footer-note {
            margin-top: 0.5rem;
            color: rgba(255, 255, 255, 0.84);
            font-size: 0.72rem;
            line-height: 1.35;
        }

        .auth-alt-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            margin-top: 0.4rem;
            color: rgba(255, 255, 255, 0.86);
            font-size: 0.72rem;
        }

        .auth-alt-link a {
            color: #fff;
            font-weight: 800;
            text-decoration: none;
        }

        .auth-alt-link a:hover {
            text-decoration: underline;
        }

        .auth-mini-footer {
            margin-top: 0.5rem;
            padding-top: 0.45rem;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            color: rgba(255, 255, 255, 0.76);
            font-size: 0.68rem;
        }

        @keyframes authFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        @media (max-width: 991.98px) {
            .auth-login-page {
                height: auto;
                min-height: 100vh;
                overflow-y: auto;
                padding: 18px 12px;
            }

            .auth-login-grid {
                grid-template-columns: 1fr;
                max-width: 540px;
            }

            .auth-login-hero {
                min-height: auto;
            }

            .auth-login-card {
                width: 100%;
            }
        }

        @media (max-width: 575.98px) {
            .auth-login-page {
                padding: 12px 10px;
            }

            .auth-login-card {
                padding: 14px;
                border-radius: 20px;
            }

            .auth-form-grid {
                grid-template-columns: 1fr;
            }

            .auth-floating-card {
                display: none;
            }

            .auth-control.form-control,
            .auth-submit-btn {
                height: 46px;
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
                        Create an admin account to manage food drives, volunteer coordination, and community impact reporting.
                    </p>

                    <div class="auth-badge-row">
                        <span class="auth-stat-badge">Food Drives</span>
                        <span class="auth-stat-badge">Volunteers</span>
                        <span class="auth-stat-badge">Communities Served</span>
                    </div>

                    <div class="auth-illustration-card">
                        <div class="auth-floating-card auth-floating-card--top">
                            <span class="auth-floating-card__label">Community Support</span>
                            <strong>Volunteer Onboarding</strong>
                        </div>
                        <div class="auth-illustration" aria-hidden="true">
                            <svg viewBox="0 0 640 420" role="img">
                                <defs>
                                    <linearGradient id="loginHeroGradientRegister" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#fff3e6" />
                                        <stop offset="55%" stop-color="#ffe0bd" />
                                        <stop offset="100%" stop-color="#d9f4df" />
                                    </linearGradient>
                                </defs>
                                <rect x="0" y="0" width="640" height="420" rx="32" fill="url(#loginHeroGradientRegister)"></rect>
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
                            <span class="auth-floating-card__label">Impact Network</span>
                            <strong>Community First</strong>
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
                        <h1 class="auth-panel-title">Create Account</h1>
                        <p class="auth-panel-text mb-0">
                            Register a secure admin account for CMS modules, reports, and volunteer operations.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger auth-alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="admin-register-form" method="post" action="{{ route('admin.register.store') }}" novalidate>
                        @csrf

                        <div class="auth-form-grid">
                            <div class="auth-field">
                                <label class="form-label auth-label" for="name">Name</label>
                                <div class="auth-input-shell">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Z" stroke="currentColor" stroke-width="1.8"/>
                                            <path d="M4 20c1.9-3.6 5-5.5 8-5.5s6.1 1.9 8 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        </svg>
                                    </span>
                                    <input id="name" type="text" name="name" class="form-control auth-control" value="{{ old('name') }}" placeholder="Full name" required autocomplete="name">
                                </div>
                            </div>

                            <div class="auth-field">
                                <label class="form-label auth-label" for="email">Email</label>
                                <div class="auth-input-shell">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M4 6h16v12H4z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                            <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <input id="email" type="email" name="email" class="form-control auth-control" value="{{ old('email') }}" placeholder="admin@indiaagainsthunger.org" required autocomplete="email">
                                </div>
                            </div>

                            <div class="auth-field">
                                <label class="form-label auth-label" for="phone">Phone <span class="small fw-normal opacity-75">(optional)</span></label>
                                <div class="auth-input-shell">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M7 4h3l2 5-2 2a13 13 0 0 0 5 5l2-2 5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 4 6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <input id="phone" type="tel" name="phone" class="form-control auth-control" value="{{ old('phone') }}" placeholder="Phone number" autocomplete="tel">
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
                                    <input id="password" type="password" name="password" class="form-control auth-control auth-control--password" placeholder="Create a password" required autocomplete="new-password">
                                    <button type="button" class="auth-password-toggle" id="toggle-password" aria-label="Show password">Show</button>
                                </div>
                            </div>

                            <div class="auth-field auth-span-2">
                                <label class="form-label auth-label" for="password_confirmation">Confirm Password</label>
                                <div class="auth-input-shell">
                                    <span class="auth-input-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M7 11V8a5 5 0 0 1 10 0v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                            <rect x="5" y="11" width="14" height="10" rx="3" stroke="currentColor" stroke-width="1.8"/>
                                        </svg>
                                    </span>
                                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control auth-control" placeholder="Confirm your password" required autocomplete="new-password">
                                </div>
                            </div>
                        </div>

                        <button class="btn auth-submit-btn w-100 mt-1" type="submit" id="register-submit">
                            <span class="auth-submit-text">Create Account</span>
                            <span class="auth-submit-spinner spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </form>

                    <div class="auth-footer-note">
                        <span>Use this account to access the same admin dashboard, CMS, and reports as the existing login flow.</span>
                    </div>

                    @if (Route::has('admin.login'))
                        <div class="auth-alt-link">
                            <span>Already have an account?</span>
                            <a href="{{ route('admin.login') }}">Login</a>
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
            const form = document.getElementById('admin-register-form');
            const submitBtn = document.getElementById('register-submit');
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
                    submitText.textContent = 'Creating account...';
                });
            }
        })();
    </script>
@endsection
