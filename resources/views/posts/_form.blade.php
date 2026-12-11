<div class="mb-3">
    <label class="form-label">Type</label>
    <select name="type" class="form-select @error('type') is-invalid @enderror">
        @foreach (\App\Models\Post::TYPES as $key => $label)
            <option value="{{ $key }}" @selected(old('type', $post->type ?? '') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $post->title ?? '') }}">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Message</label>
    <textarea name="body" rows="6" class="form-control @error('body') is-invalid @enderror">{{ old('body', $post->body ?? '') }}</textarea>
    @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Image (optional, max 2 MB)</label>
    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if (! empty($post?->image)) <img src="{{ $post->image_url }}" class="mt-2 rounded" style="height:90px" alt=""> @endif
</div>
