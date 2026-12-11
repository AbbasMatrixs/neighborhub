@props(['alert'])
@php
    $colors = ['electricity' => 'warning', 'water' => 'info', 'gas' => 'danger', 'road' => 'secondary'];
    $color = $colors[$alert->type] ?? 'secondary';
@endphp
<div class="card nh-card mb-3 border-start border-4 border-{{ $color }}">
    <div class="card-body d-flex justify-content-between align-items-start">
        <div>
            <span class="badge text-bg-{{ $color }}"><i class="bi {{ $alert->icon }}"></i> {{ ucfirst($alert->type) }}</span>
            @if ($alert->status === 'resolved') <span class="badge text-bg-success">Resolved</span> @endif
            <h5 class="mt-2 mb-1"><a href="{{ route('alerts.show', $alert) }}" class="text-decoration-none stretched-link">{{ $alert->title }}</a></h5>
            <div class="small text-muted"><i class="bi bi-geo-alt"></i> {{ $alert->area }} &middot; {{ $alert->created_at->diffForHumans() }}</div>
        </div>
        <span class="badge rounded-pill text-bg-light border fs-6">{{ $alert->confirmations_count ?? 0 }} <i class="bi bi-people"></i></span>
    </div>
</div>
