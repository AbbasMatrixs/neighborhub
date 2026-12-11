@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card nh-card"><div class="card-body p-4">
            <h4 class="mb-3">Join NeighborHub</h4>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                @foreach ([['name','Full name','text'],['email','Email','email'],['phone','Phone (optional)','text']] as [$f,$label,$type])
                    <div class="mb-3">
                        <label class="form-label">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $f }}" value="{{ old($f) }}" class="form-control @error($f) is-invalid @enderror">
                        @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                @endforeach
                <div class="mb-3">
                    <label class="form-label">Your area / society</label>
                    <input name="area" list="areas" value="{{ old('area') }}" class="form-control @error('area') is-invalid @enderror">
                    @include('partials.areas')
                    @error('area') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>
                <button class="btn btn-primary w-100">Create account</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
