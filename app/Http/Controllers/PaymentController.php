<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function store(Request $request, Rental $rental)
    {
        $request->validate([
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
        ]);

        $totalPaid = $rental->payments()->sum('amount_paid');
        $newTotalPaid = $totalPaid + $request->amount_paid;
        $balance = $rental->total_amount - $newTotalPaid;

        if ($newTotalPaid > $rental->total_amount) {
            return back()->with('error', 'Payment exceeds total amount.');
        }

        $rental->payments()->create([
            'amount_paid' => $request->amount_paid,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'balance' => $balance,
        ]);

        return back()->with('success', 'Payment recorded successfully.');
    }
}
