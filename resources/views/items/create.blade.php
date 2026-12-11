@extends('layouts.app')
@section('title', 'List an item')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card nh-card"><div class="card-body p-4">
        <h4 class="mb-3">List an item to lend</h4>
        <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">
            @csrf
            @include('items._form', ['item' => null])
            <button class="btn btn-primary">Publish</button>
            <a href="{{ route('items.index') }}" class="btn btn-link">Cancel</a>
        </form>
    </div></div>
</div></div>
@endsection
