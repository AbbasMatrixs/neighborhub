@extends('layouts.admin')
@section('title', 'Add category')

@section('content')
<div class="card" style="max-width:520px"><div class="card-body">
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        @include('admin.categories._form', ['category' => null])
        <button class="btn btn-success">Create</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div>
@endsection
