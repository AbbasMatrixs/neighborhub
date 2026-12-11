<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

/** Module 1: Share & Borrow. Full CRUD for items with image upload, search and pagination. */
class ItemController extends Controller
{
    /** Public list with keyword, category and area filters. */
    public function index(Request $request)
    {
        $items = Item::with(['category', 'owner'])
            ->search($request->q)
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->area, fn ($q, $a) => $q->where('area', 'like', "%{$a}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString(); // keep filters when going to page 2

        return view('items.index', ['items' => $items, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('items.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(ItemRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $request->user()->items()->create($data);

        return redirect()->route('items.index')->with('success', 'Item listed successfully!');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'owner']);

        // Has the current user already got a pending request for this item?
        $pending = auth()->check()
            ? $item->borrowRequests()->where('user_id', auth()->id())->where('status', 'pending')->exists()
            : false;

        return view('items.show', compact('item', 'pending'));
    }

    public function edit(Item $item)
    {
        Gate::authorize('update', $item);

        return view('items.edit', ['item' => $item, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(ItemRequest $request, Item $item)
    {
        Gate::authorize('update', $item);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        return redirect()->route('items.show', $item)->with('success', 'Item updated.');
    }

    public function destroy(Item $item)
    {
        Gate::authorize('delete', $item);

        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Item deleted.');
    }
}
