@extends('layouts.admin')
@section('title', 'Alerts')

@section('content')
<div class="card">
    <div class="card-header">@include('partials.admin-search')</div>
    <div class="card-body p-0"><table class="table table-striped align-middle mb-0">
        <thead><tr><th>Type</th><th>Title</th><th>Area</th><th>Reporter</th><th>"Same here"</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($alerts as $a)
            <tr>
                <td><i class="bi {{ $a->icon }}"></i> {{ ucfirst($a->type) }}</td>
                <td><a href="{{ route('alerts.show', $a) }}" target="_blank">{{ $a->title }}</a></td>
                <td>{{ $a->area }}</td><td>{{ $a->reporter->name }}</td><td>{{ $a->confirmations_count }}</td>
                <td><span class="badge {{ $a->status === 'active' ? 'text-bg-danger' : 'text-bg-success' }}">{{ $a->status }}</span></td>
                <td class="text-end">
                    <form method="POST" action="{{ route('admin.alerts.destroy', $a) }}" onsubmit="return confirm('Remove this alert?')">
                        @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Remove</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">No alerts.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="card-footer">{{ $alerts->links() }}</div>
</div>
@endsection
