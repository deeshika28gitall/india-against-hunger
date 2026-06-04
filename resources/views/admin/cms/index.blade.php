@extends('layouts.admin')

@section('content')
    <h1 class="h3 mb-3">CMS Management</h1>
    <div class="list-group">
        @foreach ($sections as $key => $label)
            <a class="list-group-item list-group-item-action" href="{{ route('admin.cms.edit', $key) }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
@endsection
