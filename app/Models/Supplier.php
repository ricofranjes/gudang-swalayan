<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\StockBatch;
use App\Models\Item;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_supplier',
        'kode_supplier',
        'penanggung_jawab',
        'telepon',
        'alamat',
        'email',
        'is_active',
    ];

    public function batches()
    {
        return $this->hasManyThrough(StockBatch::class, Item::class);
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
