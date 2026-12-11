@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row">
    @foreach ([
        ['Users', $users, 'text-bg-primary', 'admin.users.index'],
        ['Items listed', $items, 'text-bg-success', 'admin.items.index'],
        ['Active alerts', $alerts, 'text-bg-warning', 'admin.alerts.index'],
        ['Posts', $posts, 'text-bg-info', 'admin.posts.index'],
    ] as [$label, $count, $class, $route])
        <div class="col-lg-3 col-6">
            <div class="small-box {{ $class }}">
                <div class="inner"><h3>{{ $count }}</h3><p>{{ $label }}</p></div>
                <a href="{{ route($route) }}" class="small-box-footer link-light link-underline-opacity-0">More info <i class="bi bi-arrow-right-circle"></i></a>
            </div>
        </div>
    @endforeach
</div>
<p class="text-muted">Pending borrow requests across the platform: <strong>{{ $requests }}</strong></p>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4"><div class="card-header"><h3 class="card-title">Newest members</h3></div>
        <div class="card-body p-0"><table class="table table-striped mb-0">
            <thead><tr><th>Name</th><th>Area</th><th>Joined</th></tr></thead>
            <tbody>@foreach ($latestUsers as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->area }}</td><td>{{ $u->created_at->diffForHumans() }}</td></tr>@endforeach</tbody>
        </table></div></div>
    </div>
    <div class="col-lg-6">
        <div class="card mb-4"><div class="card-header"><h3 class="card-title">Latest items</h3></div>
        <div class="card-body p-0"><table class="table table-striped mb-0">
            <thead><tr><th>Item</th><th>Owner</th><th>Listed</th></tr></thead>
            <tbody>@foreach ($latestItems as $i)<tr><td>{{ $i->title }}</td><td>{{ $i->owner->name }}</td><td>{{ $i->created_at->diffForHumans() }}</td></tr>@endforeach</tbody>
        </table></div></div>
    </div>
</div>
@endsection
