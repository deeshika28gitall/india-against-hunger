@extends('layouts.admin')

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    <div class="row g-2 mb-3">
        @foreach ($summaryCards as $card)
            <div class="col-md-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-uppercase small text-muted">{{ $card['label'] }}</div>
                        <div class="display-6 fw-bold">{{ $card['value'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if (! empty($analytics))
        <div class="row g-2 mb-3">
            @foreach ($analytics as $item)
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="text-uppercase small text-muted">{{ $item['label'] }}</div>
                            <div class="h4 mb-0">{{ $item['value'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if (! empty($filters))
        <form method="get" class="card mb-3">
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    @foreach ($filters as $filter)
                        <div class="col-md-3">
                            <label class="form-label">{{ $filter['label'] }}</label>
                            @if ($filter['type'] === 'select')
                                <select name="{{ $filter['name'] }}" class="form-select">
                                    <option value="">All</option>
                                    @foreach ($filter['options'] as $value => $label)
                                        <option value="{{ $value }}" @selected((string) $filter['value'] === (string) $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input
                                    type="{{ $filter['type'] }}"
                                    name="{{ $filter['name'] }}"
                                    value="{{ $filter['value'] }}"
                                    class="form-control"
                                >
                            @endif
                        </div>
                    @endforeach
                    <div class="col-md-3">
                        <button class="btn btn-primary">Apply Filters</button>
                        <a href="{{ url()->current() }}" class="btn btn-link">Reset</a>
                    </div>
                </div>
            </div>
        </form>
    @endif

    <div class="card">
        @include('admin.partials.data-table', [
            'records' => $records,
            'columns' => $columns,
            'showActions' => false,
            'emptyMessage' => 'No records found.',
        ])
    </div>

    <div class="mt-3">
        {{ $records->links() }}
    </div>
@endsection
