@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $title }}</h1>
        <a href="{{ route($routePrefix.'.create') }}" class="btn btn-primary">Add New</a>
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
