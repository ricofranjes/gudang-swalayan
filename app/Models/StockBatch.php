<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'supplier_id',
        'expiry_date',
        'quantity',
        'quantity_remaining',
        'reference_type',
        'reference_id',
        'user_id',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class, 'batch_id');
    }

    public function isExpired()
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function isNearExpiry($days = 90)
    {
        return $this->expiry_date
            && !$this->isExpired()
            && $this->expiry_date->diffInDays(now()) <= $days;
    }

    public static function getTotalStock($itemId)
    {
        return static::where('item_id', $itemId)
            ->where('quantity_remaining', '>', 0)
            ->sum('quantity_remaining');
    }

    public static function getBatchesForRetur($itemId, $quantity)
    {
        $batches = static::where('item_id', $itemId)
            ->where('quantity_remaining', '>', 0)
            ->orderByRaw('expiry_date IS NULL ASC')
            ->orderBy('expiry_date', 'ASC')
            ->get();

        $result = [];
        $remaining = $quantity;

        foreach ($batches as $batch) {
            if ($remaining <= 0) break;

            $take = min($batch->quantity_remaining, $remaining);
            $result[$batch->id] = $take;
            $remaining -= $take;
        }

        return $remaining <= 0 ? $result : null;
    }
}
