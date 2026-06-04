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

                        $resolveMediaUrl = function (?string $path): ?string {
                            if (! $path) {
                                return null;
                            }

                            $storedPath = ltrim($path, '/');

                            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($storedPath)) {
                                return \Illuminate\Support\Facades\Storage::disk('public')->url($storedPath);
                            }

                            if (\Illuminate\Support\Str::startsWith($storedPath, 'images/')) {
                                return asset($storedPath);
                            }

                            return null;
                        };

                        $accept = $field['accept'] ?? null;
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
                            <input type="file" name="{{ $field['name'] }}" @if($accept) accept="{{ $accept }}" @endif class="form-control @error($field['name']) is-invalid @enderror">
                            @if (! empty($field['value']) && ($currentFileUrl = $resolveMediaUrl($field['value'])))
                                <div class="form-text">Current file: {{ $field['value'] }}</div>
                                <div class="mt-2">
                                    <img src="{{ $currentFileUrl }}" alt="{{ $field['label'] }}" class="img-fluid rounded border" style="max-height: 180px; object-fit: cover;">
                                </div>
                            @elseif (! empty($field['value']))
                                <div class="form-text">Current file: {{ $field['value'] }}</div>
                            @endif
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
