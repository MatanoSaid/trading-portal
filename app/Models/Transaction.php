<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'stock_id',
        'type',
        'quantity',
        'price',
        'total',
        'transaction_date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            $transaction->total = $transaction->quantity * $transaction->price;
        });

        static::updating(function ($transaction) {
            $transaction->total = $transaction->quantity * $transaction->price;
        });
    }

    /**
     * Each transaction belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Each transaction belongs to a stock.
     */
    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }
}
