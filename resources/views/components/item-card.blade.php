@props(['item'])
<div class="card nh-card h-100">
    <img src="{{ $item->image_url }}" class="card-img-top" alt="{{ $item->title }}">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-1">
            <span class="badge text-bg-primary">{{ $item->category->name ?? 'Item' }}</span>
            @if ($item->is_available)
                <span class="badge text-bg-success">Available</span>
            @else
                <span class="badge text-bg-secondary">Lent out</span>
            @endif
        </div>
        <h5 class="card-title mt-2"><a class="text-decoration-none stretched-link" href="{{ route('items.show', $item) }}">{{ $item->title }}</a></h5>
        <p class="card-text text-muted small mb-0"><i class="bi bi-geo-alt"></i> {{ $item->area }} &middot; {{ ucfirst($item->condition) }}</p>
    </div>
</div>
