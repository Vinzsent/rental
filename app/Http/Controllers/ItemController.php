<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Item::query();
        if ($request->has('search')) {
            $query->where('item_name', 'like', '%' . $request->search . '%');
        }
        $items = $query->paginate(10);
        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required',
            'category' => 'required',
            'total_quantity' => 'required|integer|min:0',
            'rental_price' => 'required|numeric|min:0',
        ]);

        $validated['available_quantity'] = $request->total_quantity;
        
        \App\Models\Item::create($validated);

        return redirect()->route('items.index')->with('success', 'Item created successfully.');
    }

    public function edit(\App\Models\Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, \App\Models\Item $item)
    {
        $validated = $request->validate([
            'item_name' => 'required',
            'category' => 'required',
            'total_quantity' => 'required|integer|min:0',
            'rental_price' => 'required|numeric|min:0',
            'damaged_quantity' => 'required|integer|min:0',
        ]);

        // Adjust available quantity: total - damaged - rented
        $rentedCount = $item->total_quantity - $item->available_quantity - $item->damaged_quantity;
        $validated['available_quantity'] = $request->total_quantity - $request->damaged_quantity - max(0, $rentedCount);

        $item->update($validated);

        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(\App\Models\Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
    }
}
