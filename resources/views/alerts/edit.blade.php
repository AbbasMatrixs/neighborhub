@extends('layouts.app')
@section('title', 'Edit alert')

@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="card nh-card"><div class="card-body p-4">
    <h4 class="mb-3">Edit alert</h4>
    <form method="POST" action="{{ route('alerts.update', $alert) }}">
        @csrf @method('PUT')
        @include('alerts._form')
        <button class="btn btn-primary">Save changes</button>
        <a href="{{ route('alerts.show', $alert) }}" class="btn btn-link">Cancel</a>
    </form>
</div></div></div></div>
@endsection
