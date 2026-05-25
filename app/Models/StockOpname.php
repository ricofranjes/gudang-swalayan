<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'user_id',
        'approved_by',
        'system_qty',
        'physical_qty',
        'status',
        'notes',
        'posted_at',
        'title',
        'no_opnam',
        'gudang',
        'tanggal_pelaksanaan',
        'category_id',
    ];

    protected $casts = [
        'posted_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function items()
    {
        return $this->hasMany(StockOpnameItem::class, 'stock_opname_id');
    }

    public function difference()
    {
        return $this->physical_qty - $this->system_qty;
    }
}
