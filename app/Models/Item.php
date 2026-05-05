<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'item_name',
        'category',
        'total_quantity',
        'available_quantity',
        'damaged_quantity',
        'rental_price'
    ];

    public function rentalDetails()
    {
        return $this->hasMany(RentalDetail::class);
    }
}
