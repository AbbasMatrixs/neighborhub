@extends('layouts.admin')
@section('title', 'Posts')

@section('content')
<div class="card">
    <div class="card-header">@include('partials.admin-search')</div>
    <div class="card-body p-0"><table class="table table-striped align-middle mb-0">
        <thead><tr><th>Title</th><th>Type</th><th>Author</th><th>Comments</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($posts as $p)
            <tr>
                <td><a href="{{ route('posts.show', $p) }}" target="_blank">{{ Str::limit($p->title, 50) }}</a></td>
                <td>{{ \App\Models\Post::TYPES[$p->type] ?? $p->type }}</td>
                <td>{{ $p->author->name }}</td><td>{{ $p->comments_count }}</td><td>{{ $p->created_at->format('d M Y') }}</td>
                <td class="text-end">
                    <form method="POST" action="{{ route('admin.posts.destroy', $p) }}" onsubmit="return confirm('Remove this post?')">
                        @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Remove</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">No posts.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="card-footer">{{ $posts->links() }}</div>
</div>
@endsection
