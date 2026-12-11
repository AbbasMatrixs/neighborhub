@extends('layouts.admin')
@section('title', 'Categories')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        @include('partials.admin-search')
        <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-success"><i class="bi bi-plus-lg"></i> Add category</a>
    </div>
    <div class="card-body p-0"><table class="table table-striped align-middle mb-0">
        <thead><tr><th>#</th><th>Name</th><th>Items</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($categories as $c)
            <tr>
                <td>{{ $c->id }}</td><td>{{ $c->name }}</td><td>{{ $c->items_count }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Delete category?')">
                        @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">No categories.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="card-footer">{{ $categories->links() }}</div>
</div>
@endsection
