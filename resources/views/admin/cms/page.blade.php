@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <div>
            <h1 class="h3 mb-1">{{ $page['title'] }}</h1>
            <p class="text-muted mb-0">{{ $page['subtitle'] }}</p>
        </div>
        <a href="{{ route('admin.cms.index') }}" class="btn btn-outline-secondary">Back to CMS</a>
    </div>

    <div class="cms-accordion" data-cms-accordion>
        @foreach ($rows as $index => $row)
            <details class="cms-accordion-item" data-cms-item data-cms-row="{{ $row['section'] ?? $row['label'] }}">
                <summary class="cms-accordion-summary">
                    <span>
                        <strong>{{ $row['label'] }}</strong>
                        <span class="text-muted d-block small">{{ $row['description'] }}</span>
                    </span>
                    <span class="cms-accordion-chevron" aria-hidden="true">⌄</span>
                </summary>
                <div class="cms-accordion-body">
                    @if ($row['type'] === 'settings')
                        <form method="post" action="{{ route('admin.cms.section.update', $row['section']) }}">
                            @csrf
                            @method('put')
                            <div class="row g-3">
                                @forelse ($row['settings'] as $settingIndex => $setting)
                                    <div class="col-12">
                                        <div class="border rounded-3 p-3 bg-white">
                                            <div class="row g-3">
                                                <div class="col-md-3">
                                                    <label class="form-label">Key</label>
                                                    <input type="text" name="settings[{{ $settingIndex }}][key]" value="{{ $setting->key }}" class="form-control">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Value</label>
                                                    <textarea name="settings[{{ $settingIndex }}][value]" class="form-control" rows="3">{{ $setting->value }}</textarea>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Type</label>
                                                    <input type="text" name="settings[{{ $settingIndex }}][type]" value="{{ $setting->type }}" class="form-control">
                                                </div>
                                                <div class="col-md-1">
                                                    <label class="form-label">Order</label>
                                                    <input type="number" name="settings[{{ $settingIndex }}][sort_order]" value="{{ $setting->sort_order }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="form-check mt-3">
                                                <input type="hidden" name="settings[{{ $settingIndex }}][is_public]" value="0">
                                                <input class="form-check-input" type="checkbox" name="settings[{{ $settingIndex }}][is_public]" value="1" @checked($setting->is_public)>
                                                <label class="form-check-label">Public</label>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-light mb-0">No settings found. Seed or add records from the admin panel.</div>
                                    </div>
                                @endforelse
                            </div>
                            <div class="mt-3">
                                <button class="btn btn-primary">Save Section</button>
                            </div>
                        </form>
                    @else
                        <div class="card border-0 shadow-none">
                            <div class="card-body p-0">
                                @include('admin.partials.data-table', [
                                    'records' => $row['records'],
                                    'columns' => $row['columns'],
                                    'routePrefix' => $row['routePrefix'],
                                    'emptyMessage' => 'No records found.',
                                ])
                            </div>
                        </div>
                    @endif
                </div>
            </details>
        @endforeach
    </div>

    @push('styles')
        <style>
            .cms-accordion {
                display: grid;
                gap: 0.75rem;
            }

            .cms-accordion-item {
                border: 1px solid var(--admin-border);
                border-radius: 0.9rem;
                background: var(--admin-surface);
                box-shadow: var(--admin-shadow);
                overflow: hidden;
            }

            .cms-accordion-summary {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                cursor: pointer;
                padding: 0.95rem 1rem;
                list-style: none;
            }

            .cms-accordion-summary::-webkit-details-marker {
                display: none;
            }

            .cms-accordion-chevron {
                font-size: 1.15rem;
                line-height: 1;
                transition: transform 0.18s ease;
            }

            .cms-accordion-item[open] .cms-accordion-chevron {
                transform: rotate(180deg);
            }

            .cms-accordion-body {
                border-top: 1px solid var(--admin-border);
                padding: 1rem;
                background: #fffdf9;
            }
        </style>
    @endpush

    <script>
        (function () {
            const accordion = document.querySelector('[data-cms-accordion]');
            if (!accordion) {
                return;
            }

            const items = Array.from(accordion.querySelectorAll('[data-cms-item]'));
            const focus = new URLSearchParams(window.location.search).get('focus');
            const targetItem = focus
                ? items.find((item) => item.getAttribute('data-cms-row') === focus)
                : null;

            items.forEach((item) => {
                item.addEventListener('toggle', function () {
                    if (!this.open) {
                        return;
                    }
                    items.forEach((other) => {
                        if (other !== this) {
                            other.open = false;
                        }
                    });
                });
                item.open = false;
            });

            if (targetItem) {
                targetItem.open = true;
                targetItem.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        })();
    </script>
@endsection
