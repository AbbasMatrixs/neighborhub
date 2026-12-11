<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Admin moderation of item listings. */
class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::with(['owner', 'category'])->search($request->q)
            ->latest()->paginate(10)->withQueryString();

        return view('admin.items.index', compact('items'));
    }

    public function destroy(Item $item)
    {
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();

        return back()->with('success', 'Item removed.');
    }
}
