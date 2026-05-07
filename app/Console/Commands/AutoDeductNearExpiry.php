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
    protected $description = 'Otomatis kurangi stok barang yang expired, overdue, atau mendekati expiry (<=90 hari)';

    public function handle(): int
    {
        $userId = $this->option('user_id') ?? 1; // fallback ke admin/system
        $this->info('Memeriksa batch yang expired, overdue, atau mendekati expiry...');

        // Ambil batch dengan expiry_date <= now()+90 hari (sudah expired + mendekati expiry)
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
        $deductedItems = [];

        DB::transaction(function () use ($nearExpiryBatches, &$totalDeducted, &$deductedItems, $userId) {
            foreach ($nearExpiryBatches as $batch) {
                $item = Item::find($batch->item_id);
                if (! $item) continue;

                $deductQty = $batch->quantity_remaining;
                $stokSebelumnya = $item->getCurrentStock();
                $stokSetelahnya = $stokSebelumnya - $deductQty;

                // Kurangi stok dari batch
                $batch->update(['quantity_remaining' => 0]);

                // Catat pergerakan stok keluar
                StockMovement::create([
                    'item_id'        => $item->id,
                    'batch_id'       => $batch->id,
                    'type'           => 'out',
                    'quantity'       => $deductQty,
                    'expiry_date'    => $batch->expiry_date,
                    'stock_before'   => $stokSebelumnya,
                    'stock_after'    => $stokSetelahnya,
                    'description'    => 'Auto-deduct: stok mendekati expiry (' . $batch->expiry_date->format('d/m/Y') . ')',
                    'reference_type' => 'auto_deduct',
                    'user_id'        => $userId,
                ]);

                $totalDeducted += $deductQty;
                $deductedItems[$item->id] = [
                    'nama'  => $item->nama_barang,
                    'qty'   => $deductQty,
                    'exp'   => $batch->expiry_date->format('d/m/Y'),
                    'batch' => $batch->id,
                ];
            }

            // Kirim notifikasi ke semua Kepala Gudang
            if (! empty($deductedItems)) {
                $kepalaGudangs = User::whereHas('role', function ($q) {
                    $q->where('name', 'kepala_gudang');
                })->get();

                $messageLines = collect($deductedItems)->map(function ($d) {
                    return "- {$d['nama']}: {$d['qty']} unit (Batch #{$d['batch']}, Exp: {$d['exp']})";
                })->implode("\n");

                foreach ($kepalaGudangs as $kg) {
                    Notification::createForUser(
                        $kg->id,
                        'Stok Otomatis Dikurangi (Expired / Near Expiry)',
                        "Sistem telah mengurangi stok barang yang sudah expired, overdue, atau mendekati expiry (≤90 hari):\n{$messageLines}",
                        'auto_deduct_near_expiry'
                    );
                }
            }
        });

        $this->info("Selesai. {$totalDeducted} unit stok dikurangi dari " . count($deductedItems) . " item.");
        return 0;
    }
}
