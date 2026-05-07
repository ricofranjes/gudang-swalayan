<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAudit extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'opname_id',
        'movement_id',
        'user_id',
        'action',
        'stock_before',
        'stock_after',
        'difference',
        'notes',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function opname()
    {
        return $this->belongsTo(StockOpname::class, 'opname_id');
    }

    public function movement()
    {
        return $this->belongsTo(StockMovement::class, 'movement_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
