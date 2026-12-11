@extends('layouts.admin')
@section('title', 'Users')

@section('content')
<div class="card">
    <div class="card-header">@include('partials.admin-search')</div>
    <div class="card-body p-0"><table class="table table-striped align-middle mb-0">
        <thead><tr><th>User</th><th>Email</th><th>Area</th><th>Role</th><th>Joined</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr>
                <td><img src="{{ $u->avatar_url }}" class="nh-avatar me-2" style="width:30px;height:30px" alt="">{{ $u->name }}</td>
                <td>{{ $u->email }}</td><td>{{ $u->area }}</td>
                <td><span class="badge {{ $u->isAdmin() ? 'text-bg-danger' : 'text-bg-secondary' }}">{{ $u->role }}</span></td>
                <td>{{ $u->created_at->format('d M Y') }}</td>
                <td class="text-end text-nowrap">
                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.role', $u) }}" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-primary">{{ $u->isAdmin() ? 'Make user' : 'Make admin' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Delete this user and all their content?')">
                            @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    @else <span class="text-muted small">You</span> @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="card-footer">{{ $users->links() }}</div>
</div>
@endsection
