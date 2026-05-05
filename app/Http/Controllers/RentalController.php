<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Rental::with('customer');
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        $rentals = $query->latest()->paginate(10);
        return view('rentals.index', compact('rentals'));
    }

    public function create()
    {
        $customers = \App\Models\Customer::all();
        $items = \App\Models\Item::where('available_quantity', '>', 0)->get();
        return view('rentals.create', compact('customers', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'rental_date' => 'required|date',
            'event_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:event_date',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $totalAmount = 0;
            $rentalDetails = [];

            foreach ($request->items as $itemData) {
                $item = \App\Models\Item::lockForUpdate()->find($itemData['id']);
                
                if ($item->available_quantity < $itemData['quantity']) {
                    throw new \Exception("Insufficient quantity for {$item->item_name}. Available: {$item->available_quantity}");
                }

                $subtotal = $item->rental_price * $itemData['quantity'];
                $totalAmount += $subtotal;

                $rentalDetails[] = [
                    'item_id' => $item->id,
                    'quantity' => $itemData['quantity'],
                    'price' => $item->rental_price,
                    'subtotal' => $subtotal,
                ];

                // Deduct inventory
                $item->decrement('available_quantity', $itemData['quantity']);
            }

            $rental = \App\Models\Rental::create([
                'customer_id' => $request->customer_id,
                'rental_date' => $request->rental_date,
                'event_date' => $request->event_date,
                'return_date' => $request->return_date,
                'status' => 'Reserved',
                'total_amount' => $totalAmount,
            ]);

            foreach ($rentalDetails as $detail) {
                $rental->rentalDetails()->create($detail);
            }

            // Create Delivery record
            $rental->delivery()->create([
                'delivery_date' => $request->event_date,
                'pickup_date' => $request->return_date,
                'delivery_status' => 'Pending',
            ]);

            return redirect()->route('rentals.show', $rental)->with('success', 'Rental created successfully.');
        });
    }

    public function show(\App\Models\Rental $rental)
    {
        $rental->load(['customer', 'rentalDetails.item', 'delivery', 'payments', 'rentalReturn']);
        return view('rentals.show', compact('rental'));
    }

    public function update(Request $request, \App\Models\Rental $rental)
    {
        $request->validate(['status' => 'required|string']);
        
        $rental->update(['status' => $request->status]);

        return back()->with('success', "Rental status updated to {$request->status}.");
    }

    public function destroy(\App\Models\Rental $rental)
    {
        // Add logic to restore inventory if cancelled/deleted
        if ($rental->status != 'Returned') {
            foreach ($rental->rentalDetails as $detail) {
                $detail->item->increment('available_quantity', $detail->quantity);
            }
        }
        $rental->delete();
        return redirect()->route('rentals.index')->with('success', 'Rental deleted and inventory restored.');
    }
}
