@extends('layouts.admin')
@section('title', 'Edit category')

@section('content')
<div class="card" style="max-width:520px"><div class="card-body">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf @method('PUT')
        @include('admin.categories._form')
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div>
@endsection
