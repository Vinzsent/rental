<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'customer_id',
        'rental_date',
        'event_date',
        'return_date',
        'status',
        'total_amount'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function rentalDetails()
    {
        return $this->hasMany(RentalDetail::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function rentalReturn()
    {
        return $this->hasOne(RentalReturn::class);
    }
}
