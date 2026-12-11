@extends('layouts.admin')
@section('title', 'Items')

@section('content')
<div class="card">
    <div class="card-header">@include('partials.admin-search')</div>
    <div class="card-body p-0"><table class="table table-striped align-middle mb-0">
        <thead><tr><th>Photo</th><th>Title</th><th>Category</th><th>Owner</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($items as $i)
            <tr>
                <td><img src="{{ $i->image_url }}" style="width:56px;height:40px;object-fit:cover" class="rounded" alt=""></td>
                <td><a href="{{ route('items.show', $i) }}" target="_blank">{{ $i->title }}</a></td>
                <td>{{ $i->category->name }}</td><td>{{ $i->owner->name }}</td>
                <td><span class="badge {{ $i->is_available ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $i->is_available ? 'Available' : 'Lent out' }}</span></td>
                <td class="text-end">
                    <form method="POST" action="{{ route('admin.items.destroy', $i) }}" onsubmit="return confirm('Remove this listing?')">
                        @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Remove</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">No items.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="card-footer">{{ $items->links() }}</div>
</div>
@endsection
