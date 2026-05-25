<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_permintaan',
        'user_id',
        'divisi',
        'notes',
        'status',
        'rejection_reason',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(RequestItem::class, 'request_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function approve($approvedBy)
    {
        DB::transaction(function () use ($approvedBy) {
            $this->status = 'approved';
            $this->approved_by = $approvedBy;
            $this->approved_at = now();
            $this->save();

            // Loop and deduct stock for each item requested
            foreach ($this->items as $reqItem) {
                $item = $reqItem->item;
                if (! $item) continue;

                $stockBefore = (int) $item->getCurrentStock();
                $qtyRequested = (int) $reqItem->quantity_requested;

                // FEFO: Kurangi dari batch yang paling dekat expired dulu
                $batchAllocations = StockBatch::getBatchesForRetur($item->id, $qtyRequested);

                if ($batchAllocations === null) {
                    // Stok tidak cukup di batch, fallback ke single movement
                    StockMovement::create([
                        'item_id'        => $item->id,
                        'type'           => 'out',
                        'quantity'       => $qtyRequested,
                        'stock_before'   => $stockBefore,
                        'stock_after'    => $stockBefore - $qtyRequested,
                        'description'    => 'Permintaan barang ' . $this->no_permintaan . ' disetujui',
                        'reference_type' => 'request',
                        'reference_id'   => $this->id,
                        'user_id'        => $approvedBy,
                    ]);
                } else {
                    $totalOut = 0;
                    foreach ($batchAllocations as $batchId => $takeQty) {
                        $batch = StockBatch::find($batchId);
                        $batch->decrement('quantity_remaining', $takeQty);

                        StockMovement::create([
                            'item_id'        => $item->id,
                            'batch_id'       => $batch->id,
                            'type'           => 'out',
                            'quantity'       => $takeQty,
                            'expiry_date'    => $batch->expiry_date,
                            'stock_before'   => $stockBefore - $totalOut,
                            'stock_after'    => $stockBefore - $totalOut - $takeQty,
                            'description'    => 'Permintaan barang ' . $this->no_permintaan . ' disetujui',
                            'reference_type' => 'request',
                            'reference_id'   => $this->id,
                            'user_id'        => $approvedBy,
                        ]);

                        $totalOut += $takeQty;
                    }
                }
            }
        });
    }

    public function reject($reason)
    {
        $this->status = 'rejected';
        $this->rejection_reason = $reason;
        $this->save();
    }

    public function complete()
    {
        $this->status = 'completed';
        $this->save();
    }
}
