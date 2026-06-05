@extends('layouts.admin')

@push('styles')
    <style>
        .admin-file-preview {
            min-height: 180px;
        }

        .admin-file-preview__image {
            width: 100%;
            max-width: 320px;
            max-height: 180px;
            object-fit: cover;
        }

        .admin-file-preview__placeholder {
            min-height: 180px;
            border: 1px dashed #d1d5db;
            border-radius: 0.75rem;
            background: #f8fafc;
            color: #6b7280;
        }
    </style>
@endpush

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    <form method="post" action="{{ $record ? route($routePrefix.'.update', $record) : route($routePrefix.'.store') }}" enctype="multipart/form-data" class="card">
        @csrf
        @if ($record)
            @method('put')
        @endif
        <div class="card-body">
            <div class="row g-2">
                @foreach ($formFields as $field)
                    @php
                        $fieldError = $errors->first($field['name']);

                        if (! $fieldError) {
                            $fieldError = collect($errors->getMessages())
                                ->filter(function (array $messages, string $key) use ($field): bool {
                                    return \Illuminate\Support\Str::startsWith($key, $field['name'].'.');
                                })
                                ->flatten()
                                ->first();
                        }

                        $resolveMediaUrl = function (?string $path) use ($record): ?string {
                            if (! $path) {
                                return null;
                            }

                            $storedPath = ltrim($path, '/');

                            if ($record && is_callable([$record::class, 'resolveMediaUrl'])) {
                                return $record::resolveMediaUrl($storedPath);
                            }

                            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($storedPath)) {
                                $url = \Illuminate\Support\Facades\Storage::disk('public')->url($storedPath);

                                return parse_url($url, PHP_URL_PATH) ?: $url;
                            }

                            if (\Illuminate\Support\Str::startsWith($storedPath, 'images/')) {
                                return asset($storedPath);
                            }

                            return null;
                        };

                        $accept = $field['accept'] ?? null;
                        $fieldId = 'field-'.$field['name'];
                        $previewId = 'preview-'.$field['name'];
                        $currentFileUrl = null;

                        if ($field['type'] === 'file' && ! empty($field['value'])) {
                            $currentFileUrl = $resolveMediaUrl($field['value']);
                        }
                    @endphp

                    <div class="{{ $field['type'] === 'textarea' || $field['type'] === 'array' ? 'col-12' : 'col-md-6' }}">
                        <label class="form-label">{{ $field['label'] }}</label>

                        @if ($field['type'] === 'textarea')
                            <textarea name="{{ $field['name'] }}" rows="4" class="form-control @error($field['name']) is-invalid @enderror">{{ old($field['name'], $field['value']) }}</textarea>
                        @elseif ($field['type'] === 'array')
                            <textarea name="{{ $field['name'] }}" rows="4" class="form-control @error($field['name']) is-invalid @enderror">{{ old($field['name'], is_array($field['value']) ? implode("\n", $field['value']) : $field['value']) }}</textarea>
                            <div class="form-text">Enter one item per line or separate items with commas.</div>
                        @elseif ($field['type'] === 'boolean')
                            <div class="form-check">
                                <input type="hidden" name="{{ $field['name'] }}" value="0">
                                <input class="form-check-input" type="checkbox" name="{{ $field['name'] }}" value="1" @checked((bool) old($field['name'], $field['value']))>
                                <label class="form-check-label">Enabled</label>
                            </div>
                        @elseif ($field['type'] === 'file')
                            <input
                                type="file"
                                id="{{ $fieldId }}"
                                name="{{ $field['name'] }}"
                                @if($accept) accept="{{ $accept }}" @endif
                                class="form-control @error($field['name']) is-invalid @enderror"
                                data-file-preview-input
                                data-preview-target="{{ $previewId }}"
                                data-current-file-url="{{ $currentFileUrl ?? '' }}"
                            >
                            @if (! empty($field['value']))
                                <div class="form-text">Current file: {{ $field['value'] }}</div>
                            @endif
                            <div id="{{ $previewId }}" class="admin-file-preview mt-2" data-file-preview-root>
                                @if ($currentFileUrl)
                                    <img
                                        src="{{ $currentFileUrl }}"
                                        alt="{{ $field['label'] }}"
                                        class="admin-file-preview__image rounded border"
                                        data-preview-image
                                    >
                                    <div class="admin-file-preview__placeholder d-none d-flex align-items-center justify-content-center text-center p-3" data-preview-placeholder>
                                        <span>No image preview available</span>
                                    </div>
                                @else
                                    <div class="admin-file-preview__placeholder d-flex align-items-center justify-content-center text-center p-3" data-preview-placeholder>
                                        <span>No image preview available</span>
                                    </div>
                                    <img
                                        alt="{{ $field['label'] }}"
                                        class="admin-file-preview__image rounded border d-none"
                                        data-preview-image
                                    >
                                @endif
                            </div>
                        @elseif ($field['type'] === 'files')
                            <input type="file" name="{{ $field['name'] }}[]" @if($accept) accept="{{ $accept }}" @endif class="form-control @error($field['name']) is-invalid @enderror" multiple>
                            @if (! empty($field['value']))
                                @php
                                    $values = is_array($field['value']) ? $field['value'] : [$field['value']];
                                @endphp
                                <div class="form-text">Existing files: {{ implode(', ', array_filter($values)) }}</div>
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach ($values as $value)
                                        @php $currentFileUrl = $resolveMediaUrl($value); @endphp
                                        @if ($currentFileUrl)
                                            <img src="{{ $currentFileUrl }}" alt="{{ $field['label'] }}" class="img-fluid rounded border" style="width: 120px; height: 90px; object-fit: cover;">
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <input
                                type="{{ $field['type'] }}"
                                name="{{ $field['name'] }}"
                                value="{{ old($field['name'], $field['value']) }}"
                                @readonly(!empty($field['readonly']))
                                class="form-control @error($field['name']) is-invalid @enderror"
                            >
                        @endif

                        @if ($fieldError)
                            <div class="invalid-feedback d-block">{{ $fieldError }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        <div class="card-footer d-flex gap-2 py-2">
            <button class="btn btn-primary">{{ $record ? 'Update' : 'Create' }}</button>
            <a href="{{ route($routePrefix.'.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            const previewInputs = Array.from(document.querySelectorAll('[data-file-preview-input]'));

            if (!previewInputs.length) {
                return;
            }

            const showPlaceholder = (root) => {
                const image = root.querySelector('[data-preview-image]');
                const placeholder = root.querySelector('[data-preview-placeholder]');

                if (image) {
                    image.removeAttribute('src');
                    image.classList.add('d-none');
                }

                if (placeholder) {
                    placeholder.classList.remove('d-none');
                }
            };

            const showImage = (root, src) => {
                const image = root.querySelector('[data-preview-image]');
                const placeholder = root.querySelector('[data-preview-placeholder]');

                if (!image) {
                    return;
                }

                image.src = src;
                image.classList.remove('d-none');

                if (placeholder) {
                    placeholder.classList.add('d-none');
                }
            };

            previewInputs.forEach((input) => {
                const root = document.getElementById(input.dataset.previewTarget);

                if (!root) {
                    return;
                }

                const existingSrc = input.dataset.currentFileUrl || '';
                const image = root.querySelector('[data-preview-image]');

                if (image) {
                    image.addEventListener('error', () => showPlaceholder(root));
                }

                input.addEventListener('change', () => {
                    const file = input.files && input.files[0];

                    if (!file) {
                        if (existingSrc) {
                            showImage(root, existingSrc);
                        } else {
                            showPlaceholder(root);
                        }

                        return;
                    }

                    const reader = new FileReader();

                    reader.onload = (event) => {
                        const result = event.target && typeof event.target.result === 'string' ? event.target.result : '';

                        if (result) {
                            showImage(root, result);
                        } else {
                            showPlaceholder(root);
                        }
                    };

                    reader.onerror = () => showPlaceholder(root);
                    reader.readAsDataURL(file);
                });
            });
        })();
    </script>
@endpush
