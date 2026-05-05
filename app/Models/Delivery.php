<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = ['rental_id', 'delivery_date', 'pickup_date', 'delivery_status'];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}
