<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalReturn extends Model
{
    protected $table = 'returns';

    protected $fillable = ['rental_id', 'return_date', 'penalty_fee', 'notes'];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}
