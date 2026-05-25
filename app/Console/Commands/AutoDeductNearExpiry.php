<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\StockBatch;
use App\Models\StockMovement;
use App\Models\Notification;
use App\Models\User;
use App\Models\Item;

class AutoDeductNearExpiry extends Command
{
    protected $signature = 'expiry:auto-deduct {--user_id= : ID user yang trigger (default: sistem=1)}';
    protected $description = 'Otomatis kurangi stok barang yang expired atau overdue (<= 0 hari)';

    public function handle(): int
    {
        $userId = $this->option('user_id') ?? 1; // fallback ke admin/system
        $this->info('Memeriksa batch yang expired atau overdue...');

        // Ambil batch dengan expiry_date <= now() (sudah expired)
        $nearExpiryBatches = StockBatch::whereNotNull('expiry_date')
            ->where('quantity_remaining', '>', 0)
            ->whereRaw('DATEDIFF(expiry_date, NOW()) <= 90')
            ->orderBy('expiry_date', 'ASC')
            ->get();

        if ($nearExpiryBatches->isEmpty()) {
            $this->info('Tidak ada batch yang expired, overdue, atau mendekati expiry.');
            return 0;
        }

        $totalDeducted = 0;
        $deductedItemsCount = 0;
        $movementIds = [];

        DB::transaction(function () use ($nearExpiryBatches, &$totalDeducted, &$deductedItemsCount, &$movementIds, $userId) {
            // Create a StockOpname record to group these deductions
            $opname = \App\Models\StockOpname::create([
                'user_id'               => $userId,
                'no_opnam'              => 'OP' . now()->format('YmdHis'),
                'gudang'                => 'Gudang UD Maju Sejahtera - UD MJS',
                'tanggal_pelaksanaan'   => now(),
                'title'                 => 'Sistem (Auto-Deduct EXP)',
                'status'                => 'approved',
                'notes'                 => 'Pengurangan stok otomatis untuk barang yang sudah expired.',
                'posted_at'             => now(),
                'approved_by'           => $userId,
            ]);

            foreach ($nearExpiryBatches as $batch) {
                $item = Item::find($batch->item_id);
                if (! $item) continue;

                $deductQty = $batch->quantity_remaining;
                $stokSebelumnya = $item->getCurrentStock();
                $stokSetelahnya = $stokSebelumnya - $deductQty;

                // Create Opname Item
                \App\Models\StockOpnameItem::create([
                    'stock_opname_id'     => $opname->id,
                    'item_id'            => $item->id,
                    'system_qty'         => $stokSebelumnya,
                    'physical_qty'       => $stokSetelahnya,
                    'original_system_qty' => $stokSebelumnya,
                    'notes'              => 'Auto-deduct: expired (' . $batch->expiry_date->format('d/m/Y') . ')',
                ]);

                // Kurangi stok dari batch
                $batch->update(['quantity_remaining' => 0]);

                // Catat pergerakan stok keluar
                $movement = StockMovement::create([
                    'item_id'        => $item->id,
                    'batch_id'       => $batch->id,
                    'type'           => 'out',
                    'quantity'       => $deductQty,
                    'expiry_date'    => $batch->expiry_date,
                    'stock_before'   => $stokSebelumnya,
                    'stock_after'    => $stokSetelahnya,
                    'description'    => 'Auto-deduct: stok mendekati expiry (' . $batch->expiry_date->format('d/m/Y') . ')',
                    'reference_type' => 'expiry_deduction',
                    'reference_id'   => $opname->id,
                    'user_id'        => $userId,
                ]);

                $movementIds[] = $movement->id;
                $totalDeducted += $deductQty;
                $deductedItemsCount++;
            }

                // Kirim notifikasi ke semua Kepala Gudang & Staf Gudang
                if ($deductedItemsCount > 0) {
                    $warehouseUsers = User::whereHas('role', function ($q) {
                        $q->whereIn('name', ['kepala_gudang', 'staf_gudang']);
                    })->get();

                    foreach ($warehouseUsers as $user) {
                        Notification::createForUserWithExtra(
                            $user->id,
                            'Stok Otomatis Dikurangi (Expired / Near Expiry)',
                            "Sistem telah mengurangi stok untuk {$deductedItemsCount} item yang sudah expired atau mendekati expiry. Silakan review detailnya.",
                            'auto_deduct_near_expiry',
                            ['opname_id' => $opname->id]
                        );
                    }
                }
        });

        $this->info("Selesai. {$totalDeducted} unit stok dikurangi dari {$deductedItemsCount} item.");
        return 0;
    }
}
