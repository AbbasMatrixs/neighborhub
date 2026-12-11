@extends('layouts.app')
@section('title', 'Home')

@section('content')
<div class="nh-hero p-5 mb-5 text-center">
    <h1 class="fw-semibold">Your neighbourhood, one place.</h1>
    <p class="lead mb-4">Borrow what you need, warn others about outages, and help each other out.</p>
    <a href="{{ route('items.index') }}" class="btn btn-warning me-2">Browse items</a>
    @guest <a href="{{ route('register') }}" class="btn btn-outline-light">Create account</a> @endguest
</div>

<div class="row g-4 mb-5 text-center">
    <div class="col-md-4"><div class="card nh-card h-100 p-4"><i class="bi bi-box-seam fs-1 text-primary"></i><h5 class="mt-2">Share &amp; Borrow</h5><p class="text-muted mb-0">Lend tools, books and gear. Borrow instead of buying.</p></div></div>
    <div class="col-md-4"><div class="card nh-card h-100 p-4"><i class="bi bi-exclamation-triangle fs-1 text-primary"></i><h5 class="mt-2">Community Alerts</h5><p class="text-muted mb-0">Power, water, gas or road issue? Tap "Same here" to confirm.</p></div></div>
    <div class="col-md-4"><div class="card nh-card h-100 p-4"><i class="bi bi-chat-square-text fs-1 text-primary"></i><h5 class="mt-2">Community Posts</h5><p class="text-muted mb-0">Announcements, recommendations, help and lost &amp; found.</p></div></div>
</div>

<h4 class="mb-3">Latest items</h4>
<div class="row g-3 mb-5">
    @forelse ($items as $item)
        <div class="col-6 col-md-4 col-lg-2"><x-item-card :item="$item" /></div>
    @empty
        <p class="text-muted">No items yet.</p>
    @endforelse
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <h4 class="mb-3">Active alerts</h4>
        @forelse ($alerts as $alert) <x-alert-card :alert="$alert" /> @empty <p class="text-muted">All quiet.</p> @endforelse
    </div>
    <div class="col-lg-6">
        <h4 class="mb-3">Latest posts</h4>
        @forelse ($posts as $post) <x-post-card :post="$post" /> @empty <p class="text-muted">No posts yet.</p> @endforelse
    </div>
</div>
@endsection
