@extends('layouts.app')
@section('title', 'Community')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Community Posts</h3>
    @auth <a href="{{ route('posts.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New post</a> @endauth
</div>

<form method="GET" class="card card-body mb-4 border-0 shadow-sm"><div class="row g-2">
    <div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search posts..."></div>
    <div class="col-md-4">
        <select name="type" class="form-select"><option value="">All types</option>
            @foreach (\App\Models\Post::TYPES as $key => $label) <option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option> @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-primary">Filter</button></div>
</div></form>

@forelse ($posts as $post) <x-post-card :post="$post" /> @empty <div class="alert alert-light border">No posts found.</div> @endforelse
{{ $posts->links() }}
@endsection
