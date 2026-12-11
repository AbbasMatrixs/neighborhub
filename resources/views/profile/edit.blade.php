@extends('layouts.app')
@section('title', 'My profile')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card nh-card"><div class="card-body p-4">
            <h4 class="mb-4">My profile</h4>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="text-center mb-4">
                    <img src="{{ $user->avatar_url }}" class="nh-avatar-lg mb-2" alt="">
                    <input type="file" name="avatar" accept="image/png,image/jpeg" class="form-control mx-auto @error('avatar') is-invalid @enderror" style="max-width:320px">
                    @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">JPG or PNG, max 2 MB.</div>
                </div>
                @foreach ([['name','Full name','text'],['email','Email','email'],['phone','Phone','text']] as [$f,$label,$type])
                    <div class="mb-3">
                        <label class="form-label">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $f }}" value="{{ old($f, $user->$f) }}" class="form-control @error($f) is-invalid @enderror">
                        @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                @endforeach
                <div class="mb-3">
                    <label class="form-label">Area</label>
                    <input name="area" list="areas" value="{{ old('area', $user->area) }}" class="form-control @error('area') is-invalid @enderror">
                    @include('partials.areas')
                    @error('area') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <hr>
                <p class="text-muted small">Leave the password fields empty to keep your current password.</p>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">New password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm new password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>
                <button class="btn btn-primary">Save changes</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
