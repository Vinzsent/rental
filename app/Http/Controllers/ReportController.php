<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\Item;
use App\Models\Payment;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function sales(Request $request)
    {
        $query = Payment::with('rental.customer');
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('payment_date', [$request->start_date, $request->end_date]);
        }

        $payments = $query->latest()->get();
        $totalSales = $payments->sum('amount_paid');

        return view('reports.sales', compact('payments', 'totalSales'));
    }

    public function inventory()
    {
        $items = Item::all();
        return view('reports.inventory', compact('items'));
    }
}
