<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        :root {
            --admin-sidebar-width: clamp(192px, 14.5vw, 226px);
            --admin-sidebar-collapsed-width: 76px;
            --admin-sidebar-width-mobile: 100%;
            --admin-page-font: 14px;
            --admin-sidebar-font: 13.5px;
            --admin-table-font: 13px;
            --admin-bg: #f7f4ee;
            --admin-surface: #ffffff;
            --admin-border: #e8e2d8;
            --admin-text: #1f2937;
            --admin-muted: #6b7280;
            --admin-sidebar-bg: #162033;
            --admin-sidebar-bg-alt: #1b2740;
            --admin-accent: #f28c28;
            --admin-accent-dark: #d97706;
            --admin-success: #2f8f4e;
            --admin-success-soft: #e9f4ec;
            --admin-orange-soft: #fff3e7;
            --admin-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        body.admin-shell {
            font-size: var(--admin-page-font);
            line-height: 1.45;
            background:
                radial-gradient(circle at top right, rgba(242, 140, 40, 0.08), transparent 22%),
                linear-gradient(180deg, #f9f6f0 0%, var(--admin-bg) 100%);
            color: var(--admin-text);
        }

        body.admin-delete-modal-open {
            overflow: hidden;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .admin-sidebar {
            flex: 0 0 var(--admin-sidebar-width);
            width: var(--admin-sidebar-width);
            background:
                linear-gradient(180deg, var(--admin-sidebar-bg) 0%, var(--admin-sidebar-bg-alt) 100%);
            color: #fff;
            padding: 0.95rem 0.8rem;
            position: sticky;
            top: 0;
            align-self: flex-start;
            min-height: 100vh;
            overflow-y: auto;
            transition: width 0.22s ease, flex-basis 0.22s ease, padding 0.22s ease;
        }

        html.admin-sidebar-collapsed .admin-sidebar {
            flex-basis: var(--admin-sidebar-collapsed-width);
            width: var(--admin-sidebar-collapsed-width);
            padding-left: 0.55rem;
            padding-right: 0.55rem;
        }

        .admin-sidebar::after {
            content: '';
            display: block;
            height: 1px;
            margin-top: 0.8rem;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.12), transparent);
        }

        .admin-main {
            flex: 1 1 auto;
            min-width: 0;
            padding: 1rem 1rem 1.1rem;
        }

        .admin-brand {
            margin-bottom: 0.7rem;
        }

        .admin-brand h4 {
            font-size: 1rem;
            line-height: 1.2;
        }

        .admin-brand small {
            font-size: 0.74rem;
        }

        .admin-brand-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.8rem;
        }

        .admin-sidebar-toggle {
            width: 1.95rem;
            height: 1.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            border-radius: 0.55rem;
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }

        .admin-sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.24);
            transform: translateY(-1px);
        }

        .admin-sidebar-toggle svg {
            width: 0.95rem;
            height: 0.95rem;
        }

        .admin-brand-copy {
            min-width: 0;
        }

        .admin-nav {
            gap: 0.15rem;
        }

        .admin-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            border-radius: 0.55rem;
            color: rgba(255, 255, 255, 0.9);
            font-size: var(--admin-sidebar-font);
            font-weight: 500;
            padding: 0.42rem 0.55rem;
            line-height: 1.25;
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            transition: background 0.18s ease, color 0.18s ease, transform 0.18s ease;
        }

        .admin-nav .nav-link:hover,
        .admin-nav .nav-link.active {
            background: rgba(242, 140, 40, 0.12);
            color: #fff;
        }

        .admin-nav .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            bottom: 20%;
            width: 3px;
            border-radius: 999px;
            background: linear-gradient(180deg, var(--admin-accent), var(--admin-success));
        }

        .admin-nav-icon {
            width: 1rem;
            height: 1rem;
            flex: 0 0 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: inherit;
        }

        .admin-nav-icon svg {
            width: 1rem;
            height: 1rem;
            stroke-width: 1.9;
        }

        .admin-nav-label {
            min-width: 0;
        }

        .admin-cms-section-label {
            margin: 0.95rem 0 0.45rem;
            padding: 0 0.25rem;
            font-size: 0.7rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.55);
        }

        .admin-cms-groups {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .admin-cms-group {
            border-radius: 0.7rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            overflow: hidden;
        }

        .admin-cms-group-head {
            display: flex;
            align-items: stretch;
            gap: 0.25rem;
        }

        .admin-cms-group-link,
        .admin-cms-child-link {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
        }

        .admin-cms-group-link {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 0.55rem;
            border: 0;
            background: transparent;
            text-align: left;
            padding: 0.42rem 0.55rem;
            font-size: var(--admin-sidebar-font);
            font-weight: 500;
            line-height: 1.25;
            appearance: none;
            cursor: pointer;
            transition: background 0.18s ease, color 0.18s ease;
        }

        .admin-cms-group-link:hover,
        .admin-cms-group-link.active {
            background: rgba(242, 140, 40, 0.12);
            color: #fff;
        }

        .admin-cms-group-toggle {
            width: 1.9rem;
            flex: 0 0 1.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 0.55rem;
            background: rgba(255, 255, 255, 0.04);
            color: rgba(255, 255, 255, 0.82);
            transition: transform 0.18s ease, background 0.18s ease;
        }

        .admin-cms-group-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .admin-cms-group-toggle svg {
            width: 0.82rem;
            height: 0.82rem;
            transition: transform 0.18s ease;
        }

        .admin-cms-group-chevron svg {
            width: 0.82rem;
            height: 0.82rem;
            transition: transform 0.18s ease;
        }

        .admin-cms-group.is-open .admin-cms-group-chevron svg {
            transform: rotate(90deg);
        }

        .admin-cms-group-panel {
            display: none;
            margin: 0.24rem 0 0.2rem 1.35rem;
            padding-left: 0.35rem;
            border-left: 1px solid rgba(255, 255, 255, 0.08);
        }

        .admin-cms-group-panel.is-open {
            display: flex;
            flex-direction: column;
            gap: 0.14rem;
        }

        .admin-cms-child-link {
            border-radius: 0.5rem;
            padding: 0.34rem 0.48rem;
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.82);
            transition: background 0.18s ease, color 0.18s ease;
        }

        .admin-cms-child-link:hover,
        .admin-cms-child-link.active {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        html.admin-sidebar-collapsed .admin-nav .nav-link {
            justify-content: center;
            gap: 0;
            padding-left: 0.45rem;
            padding-right: 0.45rem;
        }

        html.admin-sidebar-collapsed .admin-nav-label,
        html.admin-sidebar-collapsed .admin-brand-copy,
        html.admin-sidebar-collapsed .admin-logout-label {
            display: none;
        }

        html.admin-sidebar-collapsed .admin-cms-section-label,
        html.admin-sidebar-collapsed .admin-cms-group-panel,
        html.admin-sidebar-collapsed .admin-cms-group-toggle {
            display: none;
        }

        html.admin-sidebar-collapsed .admin-cms-group-link {
            justify-content: center;
            padding-left: 0.45rem;
            padding-right: 0.45rem;
        }

        html.admin-sidebar-collapsed .admin-cms-group-head {
            gap: 0;
        }

        html.admin-sidebar-collapsed .admin-brand-actions {
            justify-content: center;
        }

        html.admin-sidebar-collapsed .admin-brand {
            text-align: center;
        }

        html.admin-sidebar-collapsed .admin-nav-icon {
            margin: 0;
        }

        html.admin-sidebar-collapsed .admin-sidebar-toggle .collapse-icon {
            transform: rotate(180deg);
        }

        .admin-main .alert {
            padding: 0.7rem 0.9rem;
            margin-bottom: 0.9rem;
            font-size: 0.88rem;
            border-radius: 0.7rem;
            border-color: var(--admin-border);
            box-shadow: var(--admin-shadow);
        }

        .admin-main h1.h3,
        .admin-main .h3 {
            font-size: 1.35rem;
            line-height: 1.2;
            margin-bottom: 0.75rem;
        }

        .admin-main .h4 {
            font-size: 1.05rem;
        }

        .admin-main .small {
            font-size: 0.8rem;
        }

        .admin-main .card {
            border-radius: 0.85rem;
            border-color: var(--admin-border);
            box-shadow: var(--admin-shadow);
            background: var(--admin-surface);
        }

        .admin-main .card-body {
            padding: 0.9rem 1rem;
        }

        .admin-main .card-header,
        .admin-main .card-footer {
            padding: 0.7rem 0.95rem;
        }

        .admin-main .list-group-item {
            padding: 0.55rem 0.75rem;
            font-size: 0.88rem;
        }

        .admin-main .btn {
            font-size: 0.85rem;
            padding: 0.32rem 0.68rem;
            border-radius: 0.5rem;
        }

        .admin-main .btn-primary {
            background: var(--admin-accent);
            border-color: var(--admin-accent);
            color: #fff;
        }

        .admin-main .btn-primary:hover,
        .admin-main .btn-primary:focus {
            background: var(--admin-accent-dark);
            border-color: var(--admin-accent-dark);
            color: #fff;
        }

        .admin-main .btn-outline-primary {
            border-color: rgba(31, 41, 55, 0.22);
            color: var(--admin-text);
        }

        .admin-main .btn-outline-primary:hover {
            background: rgba(31, 41, 55, 0.06);
            color: var(--admin-text);
        }

        .admin-main .btn-success {
            background: var(--admin-success);
            border-color: var(--admin-success);
        }

        .admin-main .btn-sm {
            font-size: 0.78rem;
            padding: 0.24rem 0.48rem;
        }

        .admin-main .input-group .form-control,
        .admin-main .input-group .btn {
            min-height: 36px;
        }

        .admin-main .form-control,
        .admin-main .form-select {
            min-height: 36px;
            padding: 0.36rem 0.65rem;
            font-size: 0.86rem;
            border-radius: 0.5rem;
            border-color: var(--admin-border);
        }

        .admin-main .form-label {
            font-size: 0.81rem;
            font-weight: 600;
            margin-bottom: 0.28rem;
        }

        .admin-main .row.g-3 {
            --bs-gutter-x: 0.75rem;
            --bs-gutter-y: 0.75rem;
        }

        .admin-main .table {
            font-size: var(--admin-table-font);
            margin-bottom: 0;
            color: var(--admin-text);
        }

        .admin-main .table > :not(caption) > * > * {
            padding: 0.52rem 0.65rem;
        }

        .admin-main .table thead th {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            white-space: nowrap;
            padding-top: 0.58rem;
            padding-bottom: 0.58rem;
            color: #334155;
            background: #fbf8f3;
            border-bottom-color: var(--admin-border);
        }

        .admin-main .table tbody tr {
            height: 42px;
        }

        .admin-main .table-hover tbody tr:hover {
            background: rgba(242, 140, 40, 0.04);
        }

        .admin-main .badge {
            font-size: 0.68rem;
            padding: 0.28rem 0.48rem;
            border-radius: 999px;
        }

        .admin-main .badge.bg-primary {
            background: rgba(31, 41, 55, 0.1) !important;
            color: #1f2937;
        }

        .admin-main .badge.bg-success {
            background: var(--admin-success-soft) !important;
            color: var(--admin-success);
        }

        .admin-main .badge.bg-warning {
            background: #fff4db !important;
            color: #a16207;
        }

        .admin-main .badge.bg-secondary {
            background: #e5e7eb !important;
            color: #475569;
        }

        .admin-main .badge.bg-danger {
            background: #fee2e2 !important;
            color: #b91c1c;
        }

        .admin-main .badge.bg-info {
            background: #dbeafe !important;
            color: #1d4ed8;
        }

        .admin-main .badge.bg-dark {
            background: #1f2937 !important;
            color: #fff;
        }

        .admin-main .pagination {
            --bs-pagination-padding-y: 0.28rem;
            --bs-pagination-padding-x: 0.55rem;
            --bs-pagination-font-size: 0.8rem;
            --bs-pagination-border-radius: 0.45rem;
        }

        .admin-main .pagination .page-link {
            color: #334155;
            border-color: var(--admin-border);
        }

        .admin-main .pagination .page-item.active .page-link {
            background: var(--admin-accent);
            border-color: var(--admin-accent);
        }

        .admin-main .display-6 {
            font-size: 1.55rem;
        }

        .admin-main .mt-3 {
            margin-top: 0.85rem !important;
        }

        .admin-main .mb-3 {
            margin-bottom: 0.75rem !important;
        }

        .admin-main .mb-4 {
            margin-bottom: 1rem !important;
        }

        @media (max-width: 991.98px) {
            .admin-layout {
                flex-direction: column;
            }

            .admin-sidebar {
                width: var(--admin-sidebar-width-mobile);
                flex-basis: auto;
                padding: 0.85rem 0.95rem;
                position: static;
                min-height: auto;
            }

            html.admin-sidebar-collapsed .admin-sidebar {
                width: var(--admin-sidebar-width-mobile);
                flex-basis: auto;
                padding-left: 0.85rem;
                padding-right: 0.95rem;
            }

            .admin-sidebar-toggle {
                display: none;
            }

            html.admin-sidebar-collapsed .admin-nav .nav-link {
                justify-content: flex-start;
                gap: 0.55rem;
                padding-left: 0.55rem;
                padding-right: 0.55rem;
            }

            html.admin-sidebar-collapsed .admin-nav-label,
            html.admin-sidebar-collapsed .admin-brand-copy,
            html.admin-sidebar-collapsed .admin-logout-label {
                display: inline;
            }

            .admin-main {
                padding: 0.9rem;
            }
        }

        @media (max-width: 575.98px) {
            .admin-main {
                padding: 0.75rem;
            }

            .admin-main .card-body {
                padding: 0.8rem 0.85rem;
            }

            .admin-main .table > :not(caption) > * > * {
                padding: 0.45rem 0.55rem;
            }
        }
    </style>
    <script>
        (function () {
            const storageKey = 'iaih_admin_sidebar_state';
            const savedState = localStorage.getItem(storageKey);

            if (savedState === 'collapsed') {
                document.documentElement.classList.add('admin-sidebar-collapsed');
            }
        })();
    </script>
</head>
<body class="admin-shell">
<div class="admin-layout">
        <aside class="admin-sidebar">
            @include('admin.partials.sidebar')
        </aside>
        <main class="admin-main">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    Please review the highlighted fields and try again.
                </div>
            @endif

            @yield('content')
        </main>
    </div>
@include('admin.partials.delete-confirmation-modal')
<script>
    (function () {
        const storageKey = 'iaih_admin_sidebar_state';
        const root = document.documentElement;
        const toggle = document.getElementById('admin-sidebar-toggle');

        if (!toggle) {
            return;
        }

        const syncToggle = () => {
            const collapsed = root.classList.contains('admin-sidebar-collapsed');
            toggle.setAttribute('aria-expanded', String(!collapsed));
            toggle.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
            toggle.title = collapsed ? 'Expand sidebar' : 'Collapse sidebar';
        };

        syncToggle();

        toggle.addEventListener('click', function () {
            root.classList.toggle('admin-sidebar-collapsed');
            localStorage.setItem(storageKey, root.classList.contains('admin-sidebar-collapsed') ? 'collapsed' : 'expanded');
            syncToggle();
        });
    })();
</script>
<script>
    (function () {
        const storageKey = 'iaih_admin_cms_group';
        const groupNodes = Array.from(document.querySelectorAll('.admin-cms-group'));
        const toggles = Array.from(document.querySelectorAll('[data-cms-group-toggle]'));

        if (!groupNodes.length || !toggles.length) {
            return;
        }

        const closeGroup = (group) => {
            group.classList.remove('is-open');
            group.querySelector('.admin-cms-group-panel')?.classList.remove('is-open');
            group.querySelector('[data-cms-group-toggle]')?.setAttribute('aria-expanded', 'false');
        };

        const openGroup = (key) => {
            groupNodes.forEach((group) => {
                const isTarget = group.dataset.cmsGroup === key;
                if (isTarget) {
                    group.classList.add('is-open');
                    group.querySelector('.admin-cms-group-panel')?.classList.add('is-open');
                    group.querySelector('[data-cms-group-toggle]')?.setAttribute('aria-expanded', 'true');
                } else {
                    closeGroup(group);
                }
            });
            localStorage.setItem(storageKey, key);
        };

        const activeGroup = groupNodes.find((group) => group.dataset.cmsOpen === 'true')?.dataset.cmsGroup;
        const storedGroup = localStorage.getItem(storageKey);

        const initialGroup = activeGroup || storedGroup;
        if (initialGroup) {
            openGroup(initialGroup);
        } else {
            groupNodes.forEach(closeGroup);
        }

        toggles.forEach((toggle) => {
            toggle.addEventListener('click', function () {
                const key = this.dataset.cmsGroupToggle;
                const group = groupNodes.find((item) => item.dataset.cmsGroup === key);
                if (!group) {
                    return;
                }

                if (group.classList.contains('is-open')) {
                    closeGroup(group);
                    localStorage.removeItem(storageKey);
                    return;
                }

                openGroup(key);
            });
        });
    })();
</script>
@stack('scripts')
</body>
</html>
