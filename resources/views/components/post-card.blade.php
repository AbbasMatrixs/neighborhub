@props(['post'])
<div class="card nh-card mb-3">
    <div class="card-body">
        <span class="badge text-bg-primary">{{ \App\Models\Post::TYPES[$post->type] ?? $post->type }}</span>
        <h5 class="mt-2"><a href="{{ route('posts.show', $post) }}" class="text-decoration-none stretched-link">{{ $post->title }}</a></h5>
        <p class="text-muted mb-2">{{ \Illuminate\Support\Str::limit($post->body, 140) }}</p>
        <div class="small text-muted">
            by {{ $post->author->name ?? 'Unknown' }} &middot; {{ $post->created_at->diffForHumans() }}
            &middot; <i class="bi bi-chat"></i> {{ $post->comments_count ?? 0 }}
        </div>
    </div>
</div>
