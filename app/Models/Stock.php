<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'symbol',
        'name',
        'current_price',
        'previous_close',
        'change',
        'change_percent',
        'volume'
    ];

    protected $casts = [
        'current_price' => 'decimal:2',
        'previous_close' => 'decimal:2',
        'change' => 'decimal:2',
        'change_percent' => 'decimal:2',
        'volume' => 'integer'
    ];

    /**
     * Update current price and automatically calculate change and change_percent
     */
    public function updatePriceValues(float $newPrice, int $newVolume = null)
    {
        $previousClose = $this->current_price ?? $this->previous_close ?? $newPrice;

        $change = $newPrice - $previousClose;
        $changePercent = $previousClose != 0 ? ($change / $previousClose) * 100 : 0;

        $this->update([
            'previous_close' => $previousClose,
            'current_price' => $newPrice,
            'change' => $change,
            'change_percent' => $changePercent,
            'volume' => $newVolume ?? $this->volume,
        ]);
    }

    public function portfolio()
    {
        return $this->hasMany(Portfolio::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function watchlist()
    {
        return $this->hasMany(Watchlist::class);
    }
}
