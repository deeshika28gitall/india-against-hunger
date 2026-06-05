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

        .origin-link-row {
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            background: #fff;
        }

        .origin-link-row + .origin-link-row {
            margin-top: 0.75rem;
        }
    </style>
@endpush

@section('content')
    @php
        $linkRows = old('links', $links ?? []);

        if (empty($linkRows)) {
            $linkRows = [[
                'id' => null,
                'label' => '',
                'url' => '',
                'icon_class' => '',
                'sort_order' => $nextSortOrder ?? 0,
                'is_active' => true,
            ]];
        }
    @endphp

    <h1 class="h3 mb-3">{{ $title }}</h1>

    <form
        method="post"
        action="{{ $record ? route($routePrefix.'.update', $record) : route($routePrefix.'.store') }}"
        enctype="multipart/form-data"
        class="card"
    >
        @csrf
        @if ($record)
            @method('put')
        @endif

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Section Badge</label>
                    <input type="text" name="section_badge" value="{{ old('section_badge', $record?->section_badge) }}" class="form-control @error('section_badge') is-invalid @enderror">
                    @error('section_badge')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label">Section Heading</label>
                    <input type="text" name="section_heading" value="{{ old('section_heading', $record?->section_heading) }}" class="form-control @error('section_heading') is-invalid @enderror">
                    @error('section_heading')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $record?->short_description) }}</textarea>
                    @error('short_description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Story Title</label>
                    <input type="text" name="story_title" value="{{ old('story_title', $record?->story_title) }}" class="form-control @error('story_title') is-invalid @enderror">
                    @error('story_title')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $record?->sort_order ?? $nextSortOrder) }}" min="0" class="form-control @error('sort_order') is-invalid @enderror">
                    @error('sort_order')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Story Details</label>
                    <textarea name="story_details" rows="5" class="form-control @error('story_details') is-invalid @enderror">{{ old('story_details', $record?->story_details) }}</textarea>
                    @error('story_details')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Image</label>
                    <input
                        type="file"
                        id="origin-press-image"
                        name="image_path"
                        accept=".jpg,.jpeg,.png,.webp,image/*"
                        class="form-control @error('image_path') is-invalid @enderror"
                        data-file-preview-input
                        data-preview-target="origin-press-preview"
                        data-current-file-url="{{ $currentFileUrl ?? '' }}"
                    >
                    @if (! empty($currentFilePath))
                        <div class="form-text">Current file: {{ $currentFilePath }}</div>
                    @endif
                    @error('image_path')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <div id="origin-press-preview" class="admin-file-preview mt-2" data-file-preview-root>
                        @if ($currentFileUrl)
                            <img
                                src="{{ $currentFileUrl }}"
                                alt="Origin / Press image"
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
                            <img alt="Origin / Press image" class="admin-file-preview__image rounded border d-none" data-preview-image>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Is Active</label>
                    <div class="form-check">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $record?->is_active ?? true))>
                        <label class="form-check-label">Enabled</label>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Is Featured</label>
                        <div class="form-check">
                            <input type="hidden" name="is_featured" value="0">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $record?->is_featured ?? false))>
                            <label class="form-check-label">Enabled</label>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <div>
                            <h2 class="h5 mb-1">External Links Section</h2>
                            <div class="text-muted small">Add any number of reference links for this story.</div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-origin-link">+ Add Link</button>
                    </div>

                    @error('links')
                        <div class="alert alert-danger py-2">{{ $message }}</div>
                    @enderror

                    <div id="origin-link-list" class="d-grid gap-2" data-link-list>
                        @foreach ($linkRows as $index => $link)
                            @php
                                $linkIndex = is_numeric($index) ? $index : $loop->index;
                                $linkData = is_array($link) ? $link : (array) $link;
                            @endphp
                            <div class="origin-link-row p-3" data-link-row>
                                <div class="row g-3">
                                    <input type="hidden" name="links[{{ $linkIndex }}][id]" value="{{ old("links.$linkIndex.id", $linkData['id'] ?? null) }}">
                                    <div class="col-md-4">
                                        <label class="form-label">Label</label>
                                        <input type="text" name="links[{{ $linkIndex }}][label]" value="{{ old("links.$linkIndex.label", $linkData['label'] ?? '') }}" class="form-control @error("links.$linkIndex.label") is-invalid @enderror" placeholder="Read Full Story">
                                        @error("links.$linkIndex.label")
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label">URL</label>
                                        <input type="url" name="links[{{ $linkIndex }}][url]" value="{{ old("links.$linkIndex.url", $linkData['url'] ?? '') }}" class="form-control @error("links.$linkIndex.url") is-invalid @enderror" placeholder="https://...">
                                        @error("links.$linkIndex.url")
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Sort Order</label>
                                        <input type="number" name="links[{{ $linkIndex }}][sort_order]" value="{{ old("links.$linkIndex.sort_order", $linkData['sort_order'] ?? $loop->index) }}" min="0" class="form-control @error("links.$linkIndex.sort_order") is-invalid @enderror">
                                        @error("links.$linkIndex.sort_order")
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end justify-content-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm w-100" data-remove-link>Delete</button>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Icon Class</label>
                                        <input type="text" name="links[{{ $linkIndex }}][icon_class]" value="{{ old("links.$linkIndex.icon_class", $linkData['icon_class'] ?? '') }}" class="form-control @error("links.$linkIndex.icon_class") is-invalid @enderror" placeholder="e.g. bi bi-facebook">
                                        @error("links.$linkIndex.icon_class")
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Active</label>
                                        <div class="form-check">
                                            <input type="hidden" name="links[{{ $linkIndex }}][is_active]" value="0">
                                            <input class="form-check-input" type="checkbox" name="links[{{ $linkIndex }}][is_active]" value="1" @checked((bool) old("links.$linkIndex.is_active", $linkData['is_active'] ?? true))>
                                            <label class="form-check-label">Enabled</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer d-flex gap-2 py-2">
            <button class="btn btn-primary">{{ $record ? 'Update' : 'Create' }}</button>
            <a href="{{ route($routePrefix.'.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </form>

    <template id="origin-link-template">
        <div class="origin-link-row p-3" data-link-row>
            <div class="row g-3">
                <input type="hidden" data-link-field="id" value="">
                <div class="col-md-4">
                    <label class="form-label">Label</label>
                    <input type="text" data-link-field="label" class="form-control" placeholder="Read Full Story">
                </div>
                <div class="col-md-5">
                    <label class="form-label">URL</label>
                    <input type="url" data-link-field="url" class="form-control" placeholder="https://...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sort Order</label>
                    <input type="number" data-link-field="sort_order" min="0" class="form-control" value="0">
                </div>
                <div class="col-md-1 d-flex align-items-end justify-content-end">
                    <button type="button" class="btn btn-outline-danger btn-sm w-100" data-remove-link>Delete</button>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Icon Class</label>
                    <input type="text" data-link-field="icon_class" class="form-control" placeholder="e.g. bi bi-facebook">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Active</label>
                    <div class="form-check">
                        <input type="hidden" data-link-field="is_active_hidden" value="0">
                        <input class="form-check-input" type="checkbox" data-link-field="is_active" value="1" checked>
                        <label class="form-check-label">Enabled</label>
                    </div>
                </div>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
    <script>
        (function () {
            const previewInputs = Array.from(document.querySelectorAll('[data-file-preview-input]'));
            const linkList = document.getElementById('origin-link-list');
            const addLinkButton = document.getElementById('add-origin-link');
            const template = document.getElementById('origin-link-template');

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

            if (!linkList || !addLinkButton || !template) {
                return;
            }

            let nextLinkIndex = linkList.querySelectorAll('[data-link-row]').length;

            const createRow = (values = {}) => {
                const content = template.content.cloneNode(true);
                const row = content.querySelector('[data-link-row]');
                const index = String(nextLinkIndex++);

                row.querySelectorAll('[data-link-field]').forEach((field) => {
                    const fieldName = field.dataset.linkField;

                    if (fieldName === 'is_active_hidden') {
                        field.name = `links[${index}][is_active]`;
                        return;
                    }

                    if (field.type === 'checkbox') {
                        field.name = `links[${index}][is_active]`;
                        field.checked = values.is_active !== undefined ? Boolean(Number(values.is_active)) : true;
                        return;
                    }

                    if (fieldName === 'id') {
                        field.name = `links[${index}][id]`;
                        field.value = values.id ?? '';
                        return;
                    }

                    field.name = `links[${index}][${fieldName}]`;
                    field.value = values[fieldName] ?? '';
                });

                row.querySelector('[data-remove-link]')?.addEventListener('click', () => row.remove());

                return content;
            };

            linkList.querySelectorAll('[data-link-row]').forEach((row) => {
                row.querySelector('[data-remove-link]')?.addEventListener('click', () => row.remove());
            });

            addLinkButton.addEventListener('click', () => {
                linkList.appendChild(createRow());
            });
        })();
    </script>
@endpush
