@extends('layouts.app')
@section('title', 'New post')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card nh-card"><div class="card-body p-4">
    <h4 class="mb-3">New post</h4>
    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
        @csrf
        @include('posts._form', ['post' => null])
        <button class="btn btn-primary">Publish</button>
        <a href="{{ route('posts.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div></div></div>
@endsection
