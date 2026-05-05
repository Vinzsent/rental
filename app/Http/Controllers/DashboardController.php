<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\Item;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRentals = Rental::count();
        $availableItems = Item::sum('available_quantity');
        $rentedItems = Item::sum('total_quantity') - $availableItems;
        $pendingReturns = Rental::where('status', 'Ongoing')->count();
        $totalRevenue = Payment::sum('amount_paid');

        $recentRentals = Rental::with('customer')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalRentals',
            'availableItems',
            'rentedItems',
            'pendingReturns',
            'totalRevenue',
            'recentRentals'
        ));
    }
}
