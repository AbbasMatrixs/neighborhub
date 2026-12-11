@extends('layouts.app')
@section('title', 'Report an issue')

@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="card nh-card"><div class="card-body p-4">
    <h4 class="mb-3">Report an issue</h4>
    <form method="POST" action="{{ route('alerts.store') }}">
        @csrf
        @include('alerts._form', ['alert' => null])
        <button class="btn btn-primary">Submit alert</button>
        <a href="{{ route('alerts.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div></div></div></div>
@endsection
