<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cars;
use App\Models\TransactionItem;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'invoice_number',
        'snap_token',
    ];

    public function car()
    {
        return $this->belongsTo(Cars::class);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }
}
