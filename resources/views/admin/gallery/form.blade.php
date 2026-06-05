@extends('layouts.admin')

@push('styles')
    <style>
        .gallery-upload-preview {
            min-height: 220px;
        }

        .gallery-upload-preview__placeholder {
            min-height: 220px;
            border: 1px dashed #d1d5db;
            border-radius: 0.85rem;
            background: #f8fafc;
            color: #64748b;
        }

        .gallery-upload-preview__image {
            width: 100%;
            max-width: 320px;
            max-height: 220px;
            object-fit: cover;
            border-radius: 0.85rem;
        }

        .gallery-upload-preview__grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 0.75rem;
        }

        .gallery-upload-preview__thumb {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 0.7rem;
            border: 1px solid #dbe4ee;
            background: #fff;
        }
    </style>
@endpush

@section('content')
    @php
        $isEdit = (bool) $record;
        $previewPlaceholder = 'No image preview available';
        $accept = 'image/jpeg,image/png,image/webp';
    @endphp

    <h1 class="h3 mb-3">{{ $title }}</h1>

    <form
        method="post"
        action="{{ $isEdit ? route($routePrefix.'.update', $record) : route($routePrefix.'.store') }}"
        enctype="multipart/form-data"
        class="card"
        data-gallery-form
    >
        @csrf
        @if ($isEdit)
            @method('put')
        @endif

        <div class="card-body">
            <div class="row g-3">
                <div class="col-lg-8">
                    @if ($isEdit)
                        <label for="gallery-file-path" class="form-label">Replace Image</label>
                        <input
                            id="gallery-file-path"
                            type="file"
                            name="file_path"
                            accept="{{ $accept }}"
                            class="form-control @error('file_path') is-invalid @enderror"
                            data-gallery-single-input
                            data-current-src="{{ $currentFileUrl ?? '' }}"
                        >
                        @if (! empty($currentFilePath))
                            <div class="form-text">Current file: {{ $currentFilePath }}</div>
                        @endif
                        @error('file_path')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    @else
                        <label for="gallery-images" class="form-label">Gallery Images</label>
                        <input
                            id="gallery-images"
                            type="file"
                            name="images[]"
                            accept="{{ $accept }}"
                            class="form-control @error('images') is-invalid @enderror"
                            data-gallery-multi-input
                            multiple
                        >
                        @error('images')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @error('images.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    @endif

                    <div class="mt-3 gallery-upload-preview" data-gallery-preview>
                        @if ($isEdit)
                            @if ($currentFileUrl)
                                <img
                                    src="{{ $currentFileUrl }}"
                                    alt="Gallery image preview"
                                    class="gallery-upload-preview__image"
                                    data-gallery-single-preview-image
                                >
                                <div class="gallery-upload-preview__placeholder d-none align-items-center justify-content-center text-center p-3" data-gallery-single-preview-placeholder>
                                    <span>{{ $previewPlaceholder }}</span>
                                </div>
                            @else
                                <div class="gallery-upload-preview__placeholder d-flex align-items-center justify-content-center text-center p-3" data-gallery-single-preview-placeholder>
                                    <span>{{ $previewPlaceholder }}</span>
                                </div>
                                <img
                                    alt="Gallery image preview"
                                    class="gallery-upload-preview__image d-none"
                                    data-gallery-single-preview-image
                                >
                            @endif
                        @else
                            <div class="gallery-upload-preview__placeholder d-flex align-items-center justify-content-center text-center p-3" data-gallery-multi-placeholder>
                                <span>Selected image previews will appear here.</span>
                            </div>
                            <div class="gallery-upload-preview__grid d-none" data-gallery-multi-list></div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-4">
                    <label class="form-label" for="gallery-is-featured">Is Featured</label>
                    <div class="form-check mb-3">
                        <input type="hidden" name="is_featured" value="0">
                        <input
                            id="gallery-is-featured"
                            class="form-check-input"
                            type="checkbox"
                            name="is_featured"
                            value="1"
                            @checked((bool) old('is_featured', $record?->is_featured ?? false))
                        >
                        <label class="form-check-label" for="gallery-is-featured">Enabled</label>
                    </div>

                    <label class="form-label" for="gallery-sort-order">Sort Order</label>
                    <input
                        id="gallery-sort-order"
                        type="number"
                        min="0"
                        name="sort_order"
                        value="{{ old('sort_order', $record?->sort_order ?? $nextSortOrder) }}"
                        class="form-control @error('sort_order') is-invalid @enderror"
                    >
                    @error('sort_order')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <div class="alert alert-light border mt-3 mb-0">
                        <div class="fw-semibold mb-1">Storage behavior</div>
                        <div class="small text-muted">
                            Uploaded files are stored on the public disk and saved as relative paths such as <code>gallery/example.jpg</code>.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer d-flex gap-2 py-2">
            <button class="btn btn-primary">{{ $isEdit ? 'Update' : 'Create' }}</button>
            <a href="{{ route($routePrefix.'.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            const multiInput = document.querySelector('[data-gallery-multi-input]');
            const singleInput = document.querySelector('[data-gallery-single-input]');

            const readFile = (file) => new Promise((resolve, reject) => {
                const reader = new FileReader();

                reader.onload = (event) => resolve(event.target && typeof event.target.result === 'string' ? event.target.result : '');
                reader.onerror = reject;
                reader.readAsDataURL(file);
            });

            if (multiInput) {
                const list = document.querySelector('[data-gallery-multi-list]');
                const placeholder = document.querySelector('[data-gallery-multi-placeholder]');

                const renderMultiPreview = async () => {
                    const files = Array.from(multiInput.files || []);

                    if (!list || !placeholder) {
                        return;
                    }

                    if (!files.length) {
                        list.innerHTML = '';
                        list.classList.add('d-none');
                        placeholder.classList.remove('d-none');
                        return;
                    }

                    const previews = await Promise.all(files.map(async (file) => ({
                        name: file.name,
                        src: await readFile(file),
                    })));

                    list.innerHTML = previews
                        .map((preview) => `
                            <div>
                                <img src="${preview.src}" alt="${preview.name}" class="gallery-upload-preview__thumb">
                                <div class="small text-muted text-truncate mt-1">${preview.name}</div>
                            </div>
                        `)
                        .join('');
                    placeholder.classList.add('d-none');
                    list.classList.remove('d-none');
                };

                multiInput.addEventListener('change', renderMultiPreview);
            }

            if (singleInput) {
                const image = document.querySelector('[data-gallery-single-preview-image]');
                const placeholder = document.querySelector('[data-gallery-single-preview-placeholder]');
                const currentSrc = singleInput.dataset.currentSrc || '';

                const showPlaceholder = () => {
                    if (image) {
                        image.removeAttribute('src');
                        image.classList.add('d-none');
                    }

                    if (placeholder) {
                        placeholder.classList.remove('d-none');
                        placeholder.classList.add('d-flex');
                    }
                };

                const showImage = (src) => {
                    if (!image) {
                        return;
                    }

                    image.src = src;
                    image.classList.remove('d-none');

                    if (placeholder) {
                        placeholder.classList.add('d-none');
                        placeholder.classList.remove('d-flex');
                    }
                };

                if (image) {
                    image.addEventListener('error', showPlaceholder);
                }

                singleInput.addEventListener('change', async () => {
                    const file = singleInput.files && singleInput.files[0];

                    if (!file) {
                        if (currentSrc) {
                            showImage(currentSrc);
                        } else {
                            showPlaceholder();
                        }

                        return;
                    }

                    try {
                        const src = await readFile(file);
                        if (src) {
                            showImage(src);
                        } else {
                            showPlaceholder();
                        }
                    } catch (error) {
                        showPlaceholder();
                    }
                });
            }
        })();
    </script>
@endpush
