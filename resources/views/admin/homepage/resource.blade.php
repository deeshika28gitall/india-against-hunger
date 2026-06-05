@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h1 class="h3 mb-1">{{ $title }}</h1>
            @if ($subtitle)
                <p class="text-muted mb-0">{{ $subtitle }}</p>
            @endif
        </div>
        @if (! empty($createRoute))
            <a href="{{ route($createRoute) }}" class="btn btn-primary">Add New</a>
        @endif
    </div>

    <form method="get" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
    </form>

    <div class="card">
        @include('admin.partials.data-table', [
            'records' => $records,
            'columns' => $columns,
            'routePrefix' => $routePrefix,
            'emptyMessage' => $emptyMessage,
        ])
    </div>

    <div class="mt-3">
        {{ $records->links() }}
    </div>
@endsection
