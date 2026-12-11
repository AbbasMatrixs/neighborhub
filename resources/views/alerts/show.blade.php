@extends('layouts.app')
@section('title', $alert->title)

@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card nh-card"><div class="card-body p-4">
    <span class="badge text-bg-warning"><i class="bi {{ $alert->icon }}"></i> {{ ucfirst($alert->type) }}</span>
    <span class="badge {{ $alert->status === 'active' ? 'text-bg-danger' : 'text-bg-success' }}">{{ ucfirst($alert->status) }}</span>
    <h3 class="mt-2">{{ $alert->title }}</h3>
    <p class="text-muted"><i class="bi bi-geo-alt"></i> {{ $alert->area }} &middot; reported by {{ $alert->reporter->name }} {{ $alert->created_at->diffForHumans() }}</p>
    <p>{{ $alert->description }}</p>

    <div class="d-flex align-items-center gap-3 my-4">
        <span class="fs-5"><strong>{{ $alert->confirmations_count }}</strong> {{ Str::plural('neighbour', $alert->confirmations_count) }} say "Same here"</span>
        @auth
            @if ($alert->status === 'active')
                <form method="POST" action="{{ route('alerts.confirm', $alert) }}">
                    @csrf
                    <button class="btn {{ $confirmed ? 'btn-warning' : 'btn-outline-warning' }}">
                        <i class="bi bi-hand-thumbs-up"></i> {{ $confirmed ? 'Confirmed (undo)' : 'Same here' }}
                    </button>
                </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Log in to confirm</a>
        @endauth
    </div>

    @can('update', $alert)
        <hr>
        <a href="{{ route('alerts.edit', $alert) }}" class="btn btn-outline-primary btn-sm">Edit</a>
        <form method="POST" action="{{ route('alerts.resolve', $alert) }}" class="d-inline">
            @csrf @method('PATCH')
            <button class="btn btn-outline-success btn-sm">{{ $alert->status === 'active' ? 'Mark resolved' : 'Re-open' }}</button>
        </form>
        <form method="POST" action="{{ route('alerts.destroy', $alert) }}" class="d-inline" onsubmit="return confirm('Delete this alert?')">
            @csrf @method('DELETE') <button class="btn btn-outline-danger btn-sm">Delete</button>
        </form>
    @endcan
</div></div></div></div>
@endsection
