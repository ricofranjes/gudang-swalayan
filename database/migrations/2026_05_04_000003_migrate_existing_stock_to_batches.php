<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\StockMovement;
use App\Models\StockBatch;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ambil semua stock movement type 'in' yang belum punya batch_id
        $stockIns = StockMovement::where('type', 'in')
            ->whereNull('batch_id')
            ->orderBy('created_at')
            ->get();

        foreach ($stockIns as $movement) {
            // Hitung berapa banyak yang sudah keluar dari batch ini
            $outQty = StockMovement::where('item_id', $movement->item_id)
                ->where('type', 'out')
                ->where('created_at', '>=', $movement->created_at)
                ->whereNull('batch_id')
                ->sum('quantity');

            // Hitung sisa stok dari movement 'in' ini
            // Karena kita tidak tahu batch mana yang dikurangi, kita perlu pendekatan sederhana
            $remaining = max(0, $movement->quantity);

            // Buat batch dari movement 'in' ini
            $batch = StockBatch::create([
                'item_id' => $movement->item_id,
                'expiry_date' => $movement->expiry_date,
                'quantity' => $movement->quantity,
                'quantity_remaining' => $remaining,
                'reference_type' => $movement->reference_type,
                'reference_id' => $movement->reference_id,
                'user_id' => $movement->user_id,
                'created_at' => $movement->created_at,
                'updated_at' => $movement->updated_at,
            ]);

            // Link movement ke batch
            $movement->update(['batch_id' => $batch->id]);
        }

        // Sekarang kurangi quantity_remaining dari batch berdasarkan movement 'out'
        // FEFO: kurangi dari batch yang expiry_date paling dekat dulu
        $outsByItem = StockMovement::where('type', 'out')
            ->whereNull('batch_id')
            ->orderBy('created_at')
            ->get()
            ->groupBy('item_id');

        foreach ($outsByItem as $itemId => $outs) {
            $batches = StockBatch::where('item_id', $itemId)
                ->where('quantity_remaining', '>', 0)
                ->orderByRaw('expiry_date IS NULL ASC')
                ->orderBy('expiry_date', 'ASC')
                ->orderBy('created_at', 'ASC')
                ->get();

            foreach ($outs as $outMovement) {
                $remaining = $outMovement->quantity;

                foreach ($batches as $batch) {
                    if ($remaining <= 0) break;
                    if ($batch->quantity_remaining <= 0) continue;

                    $take = min($batch->quantity_remaining, $remaining);
                    $batch->decrement('quantity_remaining', $take);
                    $remaining -= $take;
                }
            }
        }
    }

    public function down(): void
    {
        // Tidak bisa di-rollback dengan mudah, tapi kosongkan batches
        DB::table('stock_batches')->truncate();
        DB::table('stock_movements')->whereNotNull('batch_id')->update(['batch_id' => null]);
    }
};
