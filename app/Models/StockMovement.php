<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'item_id', 
        'batch_id',
        'type', 
        'quantity', 
        'expiry_date',
        'stock_before', 
        'stock_after', 
        'description',
        'reference_type',
        'reference_id',
        'user_id'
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

    public function batch()
    {
        return $this->belongsTo(StockBatch::class, 'batch_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor untuk backward compatibility
    public function getQtyAttribute()
    {
        return $this->quantity;
    }

    public function getNoteAttribute()
    {
        return $this->description;
    }
}
