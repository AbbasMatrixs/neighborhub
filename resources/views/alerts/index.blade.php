@extends('layouts.app')
@section('title', 'Community Alerts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Community Alerts</h3>
    @auth <a href="{{ route('alerts.create') }}" class="btn btn-primary"><i class="bi bi-megaphone"></i> Report an issue</a> @endauth
</div>

<form method="GET" class="card card-body mb-4 border-0 shadow-sm"><div class="row g-2">
    <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search..."></div>
    <div class="col-md-2">
        <select name="type" class="form-select"><option value="">All types</option>
            @foreach (\App\Models\Alert::TYPES as $t) <option value="{{ $t }}" @selected(request('type') === $t)>{{ ucfirst($t) }}</option> @endforeach
        </select>
    </div>
    <div class="col-md-3"><input name="area" list="areas" value="{{ request('area') }}" class="form-control" placeholder="Area">@include('partials.areas')</div>
    <div class="col-md-2">
        <select name="status" class="form-select"><option value="">Any status</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option>
        </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-primary">Filter</button></div>
</div></form>

@forelse ($alerts as $alert) <x-alert-card :alert="$alert" /> @empty <div class="alert alert-light border">No alerts found.</div> @endforelse
{{ $alerts->links() }}
@endsection
