{{-- Shared by create + edit. $item is null on create. --}}
<div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $item->title ?? '') }}">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">Choose...</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $item->category_id ?? '') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Condition</label>
        <select name="condition" class="form-select @error('condition') is-invalid @enderror">
            @foreach (\App\Models\Item::CONDITIONS as $c)
                <option value="{{ $c }}" @selected(old('condition', $item->condition ?? 'good') === $c)>{{ ucfirst($c) }}</option>
            @endforeach
        </select>
        @error('condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Area</label>
        <input name="area" list="areas" class="form-control @error('area') is-invalid @enderror" value="{{ old('area', $item->area ?? auth()->user()->area) }}">
        @include('partials.areas')
        @error('area') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Photo (JPG, PNG, WEBP, max 2 MB)</label>
    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if (! empty($item?->image)) <img src="{{ $item->image_url }}" class="mt-2 rounded" style="height:90px" alt=""> @endif
</div>
