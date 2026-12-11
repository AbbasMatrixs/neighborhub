@extends('layouts.app')
@section('title', $post->title)

@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card nh-card mb-4"><div class="card-body p-4">
        <span class="badge text-bg-primary">{{ \App\Models\Post::TYPES[$post->type] ?? $post->type }}</span>
        <h3 class="mt-2">{{ $post->title }}</h3>
        <div class="d-flex align-items-center mb-3">
            <img src="{{ $post->author->avatar_url }}" class="nh-avatar me-2" alt="">
            <small class="text-muted">{{ $post->author->name }} &middot; {{ $post->created_at->diffForHumans() }}</small>
        </div>
        @if ($post->image_url) <img src="{{ $post->image_url }}" class="nh-post-img mb-3" alt=""> @endif
        {{-- nl2br(e()) keeps line breaks while escaping HTML (prevents XSS) --}}
        <p>{!! nl2br(e($post->body)) !!}</p>

        @can('update', $post)
            <hr>
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-primary btn-sm">Edit</a>
            <form method="POST" action="{{ route('posts.destroy', $post) }}" class="d-inline" onsubmit="return confirm('Delete this post?')">
                @csrf @method('DELETE') <button class="btn btn-outline-danger btn-sm">Delete</button>
            </form>
        @endcan
    </div></div>

    {{-- Comments --}}
    <h5 class="mb-3">Comments ({{ $comments->total() }})</h5>
    @auth
        <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-4">
            @csrf
            <textarea name="body" rows="2" class="form-control @error('body') is-invalid @enderror" placeholder="Write a comment...">{{ old('body') }}</textarea>
            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <button class="btn btn-primary btn-sm mt-2">Comment</button>
        </form>
    @else
        <div class="alert alert-info"><a href="{{ route('login') }}">Log in</a> to comment.</div>
    @endauth

    @forelse ($comments as $comment)
        <div class="card mb-2 border-0 shadow-sm"><div class="card-body py-2">
            <div class="d-flex justify-content-between">
                <strong>{{ $comment->user->name }}</strong>
                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
            </div>
            <div>{{ $comment->body }}</div>
            @can('update', $comment)
                <a href="{{ route('comments.edit', $comment) }}" class="small me-2">Edit</a>
                <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="d-inline" onsubmit="return confirm('Delete comment?')">
                    @csrf @method('DELETE') <button class="btn btn-link btn-sm p-0 text-danger">Delete</button>
                </form>
            @endcan
        </div></div>
    @empty
        <p class="text-muted">No comments yet.</p>
    @endforelse
    {{ $comments->links() }}
</div></div>
@endsection
