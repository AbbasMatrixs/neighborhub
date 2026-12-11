@extends('layouts.app')
@section('title', $item->title)

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <img src="{{ $item->image_url }}" class="img-fluid rounded shadow-sm w-100" alt="{{ $item->title }}" style="max-height:420px;object-fit:cover">
    </div>
    <div class="col-lg-5">
        <span class="badge text-bg-primary">{{ $item->category->name }}</span>
        <span class="badge {{ $item->is_available ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $item->is_available ? 'Available' : 'Lent out' }}</span>
        <h2 class="mt-2">{{ $item->title }}</h2>
        <p class="text-muted"><i class="bi bi-geo-alt"></i> {{ $item->area }} &middot; Condition: {{ ucfirst($item->condition) }}</p>
        <p>{{ $item->description }}</p>

        <div class="d-flex align-items-center mb-3">
            <img src="{{ $item->owner->avatar_url }}" class="nh-avatar me-2" alt="">
            <div><div class="fw-semibold">{{ $item->owner->name }}</div><small class="text-muted">Owner &middot; {{ $item->owner->area }}</small></div>
        </div>

        {{-- Owner / admin controls --}}
        @can('update', $item)
            <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
            <form method="POST" action="{{ route('items.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this item?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger btn-sm">Delete</button>
            </form>
            <hr>
        @endcan

        {{-- Borrow form --}}
        @guest
            <div class="alert alert-info">Please <a href="{{ route('login') }}">log in</a> to request this item.</div>
        @else
            @if ($item->user_id === auth()->id())
                <div class="alert alert-light border">This is your item. Manage requests in <a href="{{ route('borrow.index') }}">Borrow requests</a>.</div>
            @elseif (! $item->is_available)
                <div class="alert alert-secondary">This item is currently lent out.</div>
            @elseif ($pending)
                <div class="alert alert-warning">You already have a pending request for this item.</div>
            @else
                <div class="card card-body bg-white border-0 shadow-sm">
                    <h5>Request to borrow</h5>
                    <form method="POST" action="{{ route('borrow.store', $item) }}">
                        @csrf
                        <div class="row">
                            <div class="col-6 mb-2">
                                <label class="form-label small">From</label>
                                <input type="date" name="from_date" min="{{ date('Y-m-d') }}" value="{{ old('from_date') }}" class="form-control @error('from_date') is-invalid @enderror">
                                @error('from_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6 mb-2">
                                <label class="form-label small">To</label>
                                <input type="date" name="to_date" value="{{ old('to_date') }}" class="form-control @error('to_date') is-invalid @enderror">
                                @error('to_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <textarea name="message" rows="2" placeholder="Message to the owner (optional)" class="form-control mb-2 @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                        @error('message') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        <button class="btn btn-primary w-100">Send request</button>
                    </form>
                </div>
            @endif
        @endguest
    </div>
</div>
@endsection
