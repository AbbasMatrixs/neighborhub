@extends('layouts.app')
@section('title', 'Borrow requests')

@section('content')
<h3 class="mb-4">Borrow requests</h3>

<h5>Received (people who want my items)</h5>
<div class="table-responsive mb-4"><table class="table table-striped align-middle bg-white shadow-sm">
    <thead><tr><th>Item</th><th>Borrower</th><th>Dates</th><th>Message</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($received as $r)
        <tr>
            <td><a href="{{ route('items.show', $r->item) }}">{{ $r->item->title }}</a></td>
            <td>{{ $r->borrower->name }}<br><small class="text-muted">{{ $r->borrower->phone }}</small></td>
            <td>{{ $r->from_date->format('d M') }} &rarr; {{ $r->to_date->format('d M Y') }}</td>
            <td>{{ $r->message ?: '-' }}</td>
            <td><span class="badge text-bg-{{ $r->badge }}">{{ ucfirst($r->status) }}</span></td>
            <td class="text-nowrap">
                @if ($r->status === 'pending')
                    @foreach (['accepted' => 'success', 'rejected' => 'danger'] as $s => $c)
                        <form method="POST" action="{{ route('borrow.update', $r) }}" class="d-inline">
                            @csrf @method('PATCH') <input type="hidden" name="status" value="{{ $s }}">
                            <button class="btn btn-sm btn-{{ $c }}">{{ $s === 'accepted' ? 'Accept' : 'Reject' }}</button>
                        </form>
                    @endforeach
                @elseif ($r->status === 'accepted')
                    <form method="POST" action="{{ route('borrow.update', $r) }}" class="d-inline">
                        @csrf @method('PATCH') <input type="hidden" name="status" value="returned">
                        <button class="btn btn-sm btn-outline-secondary">Mark returned</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">No requests received.</td></tr>
    @endforelse
    </tbody>
</table></div>
{{ $received->links() }}

<h5 class="mt-4">Sent (items I asked for)</h5>
<div class="table-responsive"><table class="table table-striped align-middle bg-white shadow-sm">
    <thead><tr><th>Item</th><th>Dates</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($sent as $r)
        <tr>
            <td><a href="{{ route('items.show', $r->item) }}">{{ $r->item->title }}</a></td>
            <td>{{ $r->from_date->format('d M') }} &rarr; {{ $r->to_date->format('d M Y') }}</td>
            <td><span class="badge text-bg-{{ $r->badge }}">{{ ucfirst($r->status) }}</span></td>
            <td>
                @if ($r->status === 'pending')
                    <form method="POST" action="{{ route('borrow.destroy', $r) }}" onsubmit="return confirm('Cancel this request?')">
                        @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Cancel</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">You haven't requested anything yet.</td></tr>
    @endforelse
    </tbody>
</table></div>
{{ $sent->links() }}
@endsection
