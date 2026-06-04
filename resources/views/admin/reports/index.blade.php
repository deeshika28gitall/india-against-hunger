@extends('layouts.admin')

@section('content')
    <h1 class="h3 mb-3">Reports</h1>
    <p class="text-muted">Use the report views to review recent activity, apply date and status filters, and scan summary totals.</p>

    <div class="list-group">
        <a class="list-group-item list-group-item-action" href="{{ route('admin.reports.donations') }}">Donation Reports</a>
        <a class="list-group-item list-group-item-action" href="{{ route('admin.reports.volunteers') }}">Volunteer Reports</a>
        <a class="list-group-item list-group-item-action" href="{{ route('admin.reports.distributions') }}">Distribution Reports</a>
        <a class="list-group-item list-group-item-action" href="{{ route('admin.reports.campaigns') }}">Campaign Reports</a>
    </div>
@endsection
