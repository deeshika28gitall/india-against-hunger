@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h1 class="h3 mb-1">{{ $title }}</h1>
            @if ($subtitle)
                <p class="text-muted mb-0">{{ $subtitle }}</p>
            @endif
        </div>
        @if ($backRoute)
            <a href="{{ route($backRoute) }}" class="btn btn-outline-secondary">Back</a>
        @endif
    </div>

    <form method="post" action="{{ route('admin.homepage.'.$page.'.update') }}" class="card">
        @csrf
        @method('put')
        <div class="card-body">
            @foreach ($sections as $section)
                <div class="border rounded-4 p-3 p-lg-4 mb-3 bg-white">
                    <div class="fw-semibold mb-3">{{ $section['title'] }}</div>
                    <div class="row g-3">
                        @foreach ($section['fields'] as $field)
                            @php
                                $value = old($field['name'], $values[$field['name']] ?? '');
                                $fieldType = $field['type'] ?? 'text';
                                $rows = $field['rows'] ?? 3;
                            @endphp
                            <div class="{{ $field['column_class'] ?? 'col-md-6' }}">
                                <label class="form-label">{{ $field['label'] }}</label>

                                @if ($fieldType === 'textarea')
                                    <textarea
                                        name="{{ $field['name'] }}"
                                        rows="{{ $rows }}"
                                        class="form-control @error($field['name']) is-invalid @enderror"
                                        placeholder="{{ $field['placeholder'] ?? '' }}"
                                    >{{ $value }}</textarea>
                                @else
                                    <input
                                        type="{{ $fieldType }}"
                                        name="{{ $field['name'] }}"
                                        value="{{ $value }}"
                                        class="form-control @error($field['name']) is-invalid @enderror"
                                        placeholder="{{ $field['placeholder'] ?? '' }}"
                                    >
                                @endif

                                @error($field['name'])
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        <div class="card-footer d-flex gap-2 py-2">
            <button class="btn btn-primary">Save Changes</button>
        </div>
    </form>
@endsection
