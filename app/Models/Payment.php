<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'rental_id',
        'amount_paid',
        'payment_date',
        'payment_method',
        'balance'
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}
