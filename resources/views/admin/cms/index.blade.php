@extends('layouts.admin')

@section('content')
    <div class="mb-3">
        <h1 class="h3 mb-1">CMS Management</h1>
        <p class="text-muted mb-0">Choose a page group to manage its rows.</p>
    </div>

    <div class="list-group">
        @foreach ($pages as $key => $page)
            <a href="{{ route('admin.cms.'.$key) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span>
                    <strong class="d-block">{{ $page['title'] }}</strong>
                    <span class="text-muted small">{{ $page['subtitle'] }}</span>
                </span>
                <span class="text-muted">›</span>
            </a>
        @endforeach
    </div>
@endsection
