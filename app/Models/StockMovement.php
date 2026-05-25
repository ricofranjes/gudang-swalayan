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

    // Get the user who made the request (if this movement is from a request)
    public function requestUser()
    {
        if ($this->reference_type === 'request' && $this->reference_id) {
            $request = \App\Models\Request::with('user')->find($this->reference_id);
            return $request?->user;
        }
        return null;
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

    public function getReferenceCodeAttribute()
    {
        if (!$this->reference_id) return null;

        if ($this->reference_type === 'opname' || $this->reference_type === 'expiry_deduction') {
            $opname = \App\Models\StockOpname::find($this->reference_id);
            return $opname?->no_opnam;
        }

        if ($this->reference_type === 'request') {
            $request = \App\Models\Request::find($this->reference_id);
            return $request ? $request->no_permintaan : null;
        }

        return '#' . $this->reference_id;
    }
}
