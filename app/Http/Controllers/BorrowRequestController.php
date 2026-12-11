<?php

namespace App\Http\Controllers;

use App\Models\BorrowRequest;
use App\Models\Item;
use Illuminate\Http\Request;

/** Borrow flow: borrower asks -> owner accepts/rejects -> owner marks returned. */
class BorrowRequestController extends Controller
{
    /** "My Requests" page: requests I sent and requests I received. */
    public function index(Request $request)
    {
        $user = $request->user();

        return view('borrow_requests.index', [
            'sent' => BorrowRequest::with('item')
                ->where('user_id', $user->id)->latest()->paginate(5, ['*'], 'sent'),
            'received' => BorrowRequest::with(['item', 'borrower'])
                ->whereHas('item', fn ($q) => $q->where('user_id', $user->id))
                ->latest()->paginate(5, ['*'], 'received'),
        ]);
    }

    /** Borrower sends a request for an item. */
    public function store(Request $request, Item $item)
    {
        abort_if($item->user_id === $request->user()->id, 403, 'You cannot borrow your own item.');
        abort_unless($item->is_available, 403, 'Item is not available right now.');

        $data = $request->validate([
            'from_date' => ['required', 'date', 'after_or_equal:today'],
            'to_date'   => ['required', 'date', 'after_or_equal:from_date'],
            'message'   => ['nullable', 'string', 'max:500'],
        ]);

        // Stop duplicate pending requests from the same person.
        $already = $item->borrowRequests()
            ->where('user_id', $request->user()->id)->where('status', 'pending')->exists();
        if ($already) {
            return back()->with('error', 'You already have a pending request for this item.');
        }

        $item->borrowRequests()->create($data + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Request sent to the owner.');
    }

    /** Owner changes the status. Allowed moves: pending -> accepted|rejected, accepted -> returned. */
    public function update(Request $request, BorrowRequest $borrowRequest)
    {
        abort_unless($borrowRequest->item->user_id === $request->user()->id, 403);

        $status = $request->validate(['status' => ['required', 'in:accepted,rejected,returned']])['status'];

        $allowed = ['pending' => ['accepted', 'rejected'], 'accepted' => ['returned']];
        abort_unless(in_array($status, $allowed[$borrowRequest->status] ?? [], true), 422, 'Invalid status change.');

        if ($status === 'accepted' && ! $borrowRequest->item->is_available) {
            return back()->with('error', 'This item is already lent out.');
        }

        // status is intentionally not mass-assignable on BorrowRequest, so assign directly.
        $borrowRequest->status = $status;
        $borrowRequest->save();

        // Why: the item is "out" only between accepted and returned; rejecting changes nothing.
        if ($status === 'accepted') {
            $borrowRequest->item->update(['is_available' => false]);
        } elseif ($status === 'returned') {
            $borrowRequest->item->update(['is_available' => true]);
        }

        return back()->with('success', "Request {$status}.");
    }

    /** Borrower cancels their own pending request. */
    public function destroy(Request $request, BorrowRequest $borrowRequest)
    {
        abort_unless(
            $borrowRequest->user_id === $request->user()->id && $borrowRequest->status === 'pending',
            403
        );

        $borrowRequest->delete();

        return back()->with('success', 'Request cancelled.');
    }
}
