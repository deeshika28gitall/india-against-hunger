@extends('layouts.admin')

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
                            <input type="file" name="{{ $field['name'] }}" class="form-control @error($field['name']) is-invalid @enderror">
                            @if (! empty($field['value']))
                                <div class="form-text">Current file: {{ $field['value'] }}</div>
                            @endif
                        @elseif ($field['type'] === 'files')
                            <input type="file" name="{{ $field['name'] }}[]" class="form-control @error($field['name']) is-invalid @enderror" multiple>
                            @if (! empty($field['value']))
                                <div class="form-text">Existing files: {{ is_array($field['value']) ? implode(', ', $field['value']) : $field['value'] }}</div>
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

                        @error($field['name'])
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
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
