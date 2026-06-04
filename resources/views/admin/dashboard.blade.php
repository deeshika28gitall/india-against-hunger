@extends('layouts.admin')

@php
    $iconMap = [
        'users' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="9" cy="7" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M22 21v-2a3.5 3.5 0 0 0-2.5-3.35" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M16.5 4.2a3 3 0 0 1 0 5.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'donors' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s-7-4.4-9.3-8.3A5.8 5.8 0 0 1 12 6.6a5.8 5.8 0 0 1 9.3 6.1C19 16.6 12 21 12 21Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
        'beneficiaries' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 21v-1.5A5.5 5.5 0 0 1 8.5 14h7A5.5 5.5 0 0 1 21 19.5V21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"/></svg>',
        'food-donations' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 8h16v10H4z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M7 8V5h10v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 12h8M8 15h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'food-distributions' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 14h13v4H3z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M16 15h3l2 2v1h-5z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="6" cy="19" r="1.5" stroke="currentColor" stroke-width="1.8"/><circle cx="17" cy="19" r="1.5" stroke="currentColor" stroke-width="1.8"/></svg>',
        'campaigns' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 11v2l9 3V8L3 11Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 8h3a4 4 0 0 1 0 8h-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'gallery' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="5" width="16" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="m8 13 2-2 3 3 2-2 3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'testimonials' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3l1.1 2.2 2.4.3-1.7 1.7.4 2.4-2.2-1.2-2.2 1.2.4-2.4-1.7-1.7 2.4-.3L12 3Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/><path d="M8 18H5l1.2-4.2A6 6 0 0 1 12 9h0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'profile' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'contact-enquiries' => '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="m4.5 7.5 7.5 5 7.5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ];

    $toneClass = [
        'orange' => 'dashboard-tile--orange',
        'rose' => 'dashboard-tile--rose',
        'green' => 'dashboard-tile--green',
        'amber' => 'dashboard-tile--amber',
        'blue' => 'dashboard-tile--blue',
        'purple' => 'dashboard-tile--purple',
        'teal' => 'dashboard-tile--teal',
        'slate' => 'dashboard-tile--slate',
    ];
@endphp

@push('styles')
    <style>
        .dashboard-shell {
            display: grid;
            gap: 0.85rem;
        }

        .dashboard-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .dashboard-header__copy h1 {
            margin-bottom: 0.2rem;
        }

        .dashboard-header__subtitle {
            color: var(--admin-muted);
            font-size: 0.86rem;
        }

        .dashboard-meta {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .dashboard-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            border-radius: 999px;
            padding: 0.35rem 0.65rem;
            background: #fff;
            border: 1px solid var(--admin-border);
            color: var(--admin-muted);
            font-size: 0.8rem;
            box-shadow: var(--admin-shadow);
        }

        .dashboard-chip strong {
            color: var(--admin-text);
        }

        .dashboard-tile {
            position: relative;
            overflow: hidden;
            min-height: 92px;
        }

        .dashboard-tile__icon {
            width: 2rem;
            height: 2rem;
            border-radius: 0.65rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.55rem;
        }

        .dashboard-tile__icon svg {
            width: 1rem;
            height: 1rem;
        }

        .dashboard-tile__label {
            color: #475569;
            font-size: 0.8rem;
            line-height: 1.2;
            margin-bottom: 0.18rem;
        }

        .dashboard-tile__value {
            font-size: 1.45rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.04em;
        }

        .dashboard-tile::after {
            content: '';
            position: absolute;
            inset: auto -18px -18px auto;
            width: 68px;
            height: 68px;
            border-radius: 50%;
            opacity: 0.12;
            background: currentColor;
        }

        .dashboard-tile--orange { color: #c2410c; }
        .dashboard-tile--orange .dashboard-tile__icon { background: #fff3e7; color: #c2410c; }
        .dashboard-tile--rose { color: #be123c; }
        .dashboard-tile--rose .dashboard-tile__icon { background: #ffe4e6; color: #be123c; }
        .dashboard-tile--green { color: #2f8f4e; }
        .dashboard-tile--green .dashboard-tile__icon { background: #e9f4ec; color: #2f8f4e; }
        .dashboard-tile--amber { color: #a16207; }
        .dashboard-tile--amber .dashboard-tile__icon { background: #fff7dd; color: #a16207; }
        .dashboard-tile--blue { color: #1d4ed8; }
        .dashboard-tile--blue .dashboard-tile__icon { background: #dbeafe; color: #1d4ed8; }
        .dashboard-tile--purple { color: #7c3aed; }
        .dashboard-tile--purple .dashboard-tile__icon { background: #ede9fe; color: #7c3aed; }
        .dashboard-tile--teal { color: #0f766e; }
        .dashboard-tile--teal .dashboard-tile__icon { background: #ccfbf1; color: #0f766e; }
        .dashboard-tile--slate { color: #334155; }
        .dashboard-tile--slate .dashboard-tile__icon { background: #e2e8f0; color: #334155; }

        .impact-grid {
            display: grid;
            gap: 0.75rem;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .impact-card {
            border: 1px solid var(--admin-border);
            border-radius: 0.85rem;
            background: #fff;
            box-shadow: var(--admin-shadow);
            padding: 0.85rem 0.95rem;
            min-height: 92px;
        }

        .impact-card__label {
            color: var(--admin-muted);
            font-size: 0.78rem;
            margin-bottom: 0.25rem;
        }

        .impact-card__value {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--admin-text);
        }

        .dashboard-section-title {
            font-size: 0.98rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--admin-text);
        }

        .dashboard-activities td,
        .dashboard-activities th {
            vertical-align: middle;
        }

        .dashboard-activities .activity-badge {
            font-size: 0.66rem;
            padding: 0.22rem 0.45rem;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .dashboard-activities .activity-badge--create { background: #e9f4ec; color: var(--admin-success); }
        .dashboard-activities .activity-badge--update { background: #fff4db; color: #a16207; }
        .dashboard-activities .activity-badge--delete { background: #fee2e2; color: #b91c1c; }
        .dashboard-activities .activity-badge--default { background: #e2e8f0; color: #334155; }

        @media (max-width: 991.98px) {
            .impact-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .impact-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="dashboard-shell">
        <div class="dashboard-header">
            <div class="dashboard-header__copy">
                <h1 class="h3 mb-0">Dashboard</h1>
                <div class="dashboard-header__subtitle">
                    Overview of food drives, volunteers, donations, and community impact.
                </div>
            </div>

            <div class="dashboard-meta">
                <div class="dashboard-chip">
                    <span>Today</span>
                    <strong>{{ $currentDate }}</strong>
                </div>
                <div class="dashboard-chip">
                    <span>Admin</span>
                    <strong>{{ $currentAdminName }}</strong>
                </div>
            </div>
        </div>

        <div class="row g-2">
            @foreach ($dashboardCards as $card)
                <div class="col-6 col-lg-4 col-xxl-2">
                    <div class="card dashboard-tile h-100 {{ $toneClass[$card['tone']] ?? '' }}">
                        <div class="card-body">
                            <div class="dashboard-tile__icon">{!! $iconMap[$card['icon']] ?? '' !!}</div>
                            <div class="dashboard-tile__label">{{ $card['label'] }}</div>
                            <div class="dashboard-tile__value">{{ $card['value'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card">
            <div class="card-body">
                <div class="dashboard-section-title">Impact Summary</div>
                <div class="impact-grid">
                    @foreach ($impactSummary as $item)
                        <div class="impact-card">
                            <div class="impact-card__label">{{ $item['label'] }}</div>
                            <div class="impact-card__value">{{ $item['value'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span class="fw-semibold">Recent Activities</span>
                <span class="text-muted small">{{ $recentActivities->count() }} latest</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 dashboard-activities">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Module</th>
                            <th>Action</th>
                            <th>User</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($recentActivities as $activity)
                        @php
                            $action = strtolower((string) $activity->action);
                            $badgeClass = str_contains($action, 'creat') ? 'activity-badge--create' : (str_contains($action, 'del') ? 'activity-badge--delete' : (str_contains($action, 'updat') ? 'activity-badge--update' : 'activity-badge--default'));
                        @endphp
                        <tr>
                            <td>{{ optional($activity->created_at)->format('M d, Y h:i A') }}</td>
                            <td><span class="badge activity-badge activity-badge--default">{{ $activity->module }}</span></td>
                            <td><span class="badge activity-badge {{ $badgeClass }}">{{ $activity->action }}</span></td>
                            <td>{{ $activity->user?->name ?? 'System' }}</td>
                            <td class="text-muted">{{ $activity->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No activity yet.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
