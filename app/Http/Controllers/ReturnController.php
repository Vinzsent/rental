<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\RentalReturn;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function store(Request $request, Rental $rental)
    {
        $request->validate([
            'return_date' => 'required|date',
            'penalty_fee' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'damages' => 'nullable|array', // item_id => quantity_damaged
        ]);

        return DB::transaction(function () use ($request, $rental) {
            $rental->rentalReturn()->create([
                'return_date' => $request->return_date,
                'penalty_fee' => $request->penalty_fee ?? 0,
                'notes' => $request->notes,
            ]);

            // Update items inventory
            foreach ($rental->rentalDetails as $detail) {
                $item = $detail->item;
                $damaged = $request->damages[$item->id] ?? 0;
                
                // Add back to available: quantity_rented - quantity_damaged
                $returnedGood = $detail->quantity - $damaged;
                
                $item->increment('available_quantity', $returnedGood);
                $item->increment('damaged_quantity', $damaged);
            }

            $rental->update(['status' => 'Returned']);
            $rental->delivery->update(['delivery_status' => 'Picked-up']);

            return back()->with('success', 'Items returned and inventory updated.');
        });
    }
}
