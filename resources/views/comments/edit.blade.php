@extends('layouts.app')
@section('title', 'Edit comment')

@section('content')
<div class="row justify-content-center"><div class="col-lg-6"><div class="card nh-card"><div class="card-body p-4">
    <h5 class="mb-3">Edit comment</h5>
    <form method="POST" action="{{ route('comments.update', $comment) }}">
        @csrf @method('PUT')
        <textarea name="body" rows="3" class="form-control @error('body') is-invalid @enderror">{{ old('body', $comment->body) }}</textarea>
        @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <button class="btn btn-primary mt-3">Save</button>
        <a href="{{ route('posts.show', $comment->post_id) }}" class="btn btn-link mt-3">Cancel</a>
    </form>
</div></div></div></div>
@endsection
