<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Type</label>
        <select name="type" class="form-select @error('type') is-invalid @enderror">
            @foreach (\App\Models\Alert::TYPES as $t)
                <option value="{{ $t }}" @selected(old('type', $alert->type ?? '') === $t)>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8 mb-3">
        <label class="form-label">Area</label>
        <input name="area" list="areas" class="form-control @error('area') is-invalid @enderror" value="{{ old('area', $alert->area ?? auth()->user()->area) }}">
        @include('partials.areas')
        @error('area') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $alert->title ?? '') }}">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Details</label>
    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $alert->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
