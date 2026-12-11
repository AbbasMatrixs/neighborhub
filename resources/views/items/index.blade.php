@extends('layouts.app')
@section('title', 'Share & Borrow')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Share &amp; Borrow</h3>
    @auth <a href="{{ route('items.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> List an item</a> @endauth
</div>

{{-- Search + filters --}}
<form method="GET" class="card card-body mb-4 border-0 shadow-sm">
    <div class="row g-2">
        <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search drill, ladder, book..."></div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><input name="area" list="areas" value="{{ request('area') }}" class="form-control" placeholder="Area">@include('partials.areas')</div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary">Search</button></div>
    </div>
</form>

<div class="row g-3">
    @forelse ($items as $item)
        <div class="col-md-6 col-lg-4"><x-item-card :item="$item" /></div>
    @empty
        <div class="col-12"><div class="alert alert-light border">No items found.</div></div>
    @endforelse
</div>

<div class="mt-4">{{ $items->links() }}</div>
@endsection
