@extends('layouts.admin')

@section('content')
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <div>
            <h1 class="h3 mb-1">{{ $title }}</h1>
            <p class="text-muted mb-0">Edit the current site settings group.</p>
        </div>
        <a href="{{ route('admin.cms.index') }}" class="btn btn-outline-secondary">Back to CMS</a>
    </div>

    <form method="post" action="{{ route('admin.cms.section.update', $section) }}">
        @csrf
        @method('put')

        @foreach ($settings as $index => $setting)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Key</label>
                            <input type="text" name="settings[{{ $index }}][key]" value="{{ $setting->key }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Value</label>
                            <textarea name="settings[{{ $index }}][value]" class="form-control" rows="3">{{ $setting->value }}</textarea>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Type</label>
                            <input type="text" name="settings[{{ $index }}][type]" value="{{ $setting->type }}" class="form-control">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">Order</label>
                            <input type="number" name="settings[{{ $index }}][sort_order]" value="{{ $setting->sort_order }}" class="form-control">
                        </div>
                    </div>
                    <div class="form-check mt-3">
                        <input type="hidden" name="settings[{{ $index }}][is_public]" value="0">
                        <input class="form-check-input" type="checkbox" name="settings[{{ $index }}][is_public]" value="1" @checked($setting->is_public)>
                        <label class="form-check-label">Public</label>
                    </div>
                </div>
            </div>
        @endforeach

        <button class="btn btn-primary">Save CMS Section</button>
    </form>
@endsection
