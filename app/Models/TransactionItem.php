<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cars;

class TransactionItem extends Model
{
    protected $fillable = [
        'transaction_id',
        'car_id',
        'rental_date',
        'return_date',
        'late_hours',
        'fine_amount',
        'fine_paid',
        'price',
        'status',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function car()
    {
        return $this->belongsTo(Cars::class, 'car_id');
    }
}
