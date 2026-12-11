@extends('layouts.app')
@section('title', 'Edit item')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card nh-card"><div class="card-body p-4">
        <h4 class="mb-3">Edit item</h4>
        <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('items._form')
            <button class="btn btn-primary">Save changes</button>
            <a href="{{ route('items.show', $item) }}" class="btn btn-link">Cancel</a>
        </form>
    </div></div>
</div></div>
@endsection
