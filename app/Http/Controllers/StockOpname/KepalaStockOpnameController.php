<?php

namespace App\Http\Controllers\StockOpname;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\StockBatch;
use App\Models\StockAudit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class KepalaStockOpnameController extends Controller
{
    public function index()
    {
        $opnames = StockOpname::whereIn('status', ['submitted', 'approved'])
            ->with(['user', 'category', 'items.item', 'approver'])
            ->latest()
            ->get();

        // calculate system qty and differences for each item
        foreach ($opnames as $op) {
            foreach ($op->items as $it) {
                if ($op->status === 'approved') {
                    // Yang sudah disetujui: gunakan original_system_qty (terkunci)
                    $it->display_system_qty = $it->original_system_qty ?? $it->system_qty;
                    $it->difference = is_null($it->physical_qty) ? null : ($it->physical_qty - ($it->original_system_qty ?? $it->system_qty));
                } else {
                    // Yang pending: gunakan current stock
                    $currentStock = $it->item?->getCurrentStock();
                    $it->display_system_qty = $currentStock;
                    $it->difference = is_null($it->physical_qty) ? null : ($it->physical_qty - $currentStock);
                }
            }
        }

        return view('stock_opname.kepala_index', compact('opnames'));
    }

    public function show(StockOpname $stockOpname)
    {
        $stockOpname->load(['items.item', 'category', 'user']);
        
        // Untuk opname yang sudah disetujui, gunakan system_qty asli
        // Untuk yang pending, hitung current stock
        foreach ($stockOpname->items as $it) {
            if ($stockOpname->status === 'approved') {
                // Yang sudah disetujui: gunakan original_system_qty (terkunci)
                $it->display_system_qty = $it->original_system_qty ?? $it->system_qty;
                $it->calculated_difference = is_null($it->physical_qty) ? null : ($it->physical_qty - ($it->original_system_qty ?? $it->system_qty));
            } else {
                // Yang pending: gunakan current stock
                $currentStock = $it->item?->getCurrentStock();
                $it->display_system_qty = $currentStock;
                $it->calculated_difference = is_null($it->physical_qty) ? null : ($it->physical_qty - $currentStock);
            }
        }
        return view('stock_opname.kepala_show', compact('stockOpname'));
    }

    public function approve(Request $request, StockOpname $stockOpname)
    {
        if ($stockOpname->status !== 'submitted') {
            return back()->with('error', 'Stock opname tidak bisa di-approve.');
        }

        try {
            DB::transaction(function () use ($stockOpname) {
                // lock opname row
                $fresh = StockOpname::where('id', $stockOpname->id)->lockForUpdate()->first();
                if (!$fresh || $fresh->status !== 'submitted') {
                    throw new \Exception('Opname sudah tidak dalam status submitted.');
                }

                foreach ($fresh->items()->with('item')->get() as $it) {
                    if (is_null($it->physical_qty)) continue;

                    // Gunakan original_system_qty yang sudah tersimpan saat create
                    $originalSystem = $it->original_system_qty ?? $it->system_qty ?? 0;
                    $difference = $it->physical_qty - $originalSystem;

                    // Update difference saja, JANGAN update system_qty
                    $it->difference = $difference;
                    // HAPUS: $it->system_qty = ...; // JANGAN UPDATE SYSTEM_QTY
                    $it->save();

                    if ($difference !== 0) {
                        $type = $difference > 0 ? 'in' : 'out';
                        $qty = abs($difference);
                        $stockBefore = $originalSystem;
                        $stockAfter = $originalSystem + $difference;

                        $movement = StockMovement::create([
                            'item_id' => $it->item_id,
                            'type' => $type,
                            'quantity' => $qty,
                            'stock_before' => $stockBefore,
                            'stock_after' => $stockAfter,
                            'description' => "Stock Opname adjustment (opname_id: {$fresh->id})",
                            'reference_type' => 'opname',
                            'reference_id' => $fresh->id,
                            'user_id' => Auth::id(),
                        ]);

                        if ($difference > 0) {
                            // add a new batch for positive adjustment
                            StockBatch::create([
                                'item_id' => $it->item_id,
                                'quantity' => $qty,
                                'quantity_remaining' => $qty,
                                'expiry_date' => null,
                                'reference_type' => 'opname',
                                'reference_id' => $fresh->id,
                                'user_id' => Auth::id(),
                            ]);
                        } else {
                            // deduct from existing batches (FIFO by expiry)
                            $batches = StockBatch::where('item_id', $it->item_id)
                                ->where('quantity_remaining', '>', 0)
                                ->orderByRaw('expiry_date IS NULL ASC')
                                ->orderBy('expiry_date', 'ASC')
                                ->get();

                            $remaining = $qty;
                            foreach ($batches as $batch) {
                                if ($remaining <= 0) break;
                                $take = min($batch->quantity_remaining, $remaining);
                                $batch->decrement('quantity_remaining', $take);
                                $remaining -= $take;
                            }
                        }

                        // record audit
                        StockAudit::create([
                            'item_id' => $it->item_id,
                            'opname_id' => $fresh->id,
                            'movement_id' => $movement->id ?? null,
                            'user_id' => Auth::id(),
                            'action' => 'approved',
                            'stock_before' => $stockBefore,
                            'stock_after' => $stockAfter,
                            'difference' => $difference,
                            'notes' => "Opname approved for item {$it->item_id}",
                        ]);
                    }
                }

                $fresh->status = 'approved';
                $fresh->save();
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('stock-opname.kepala.index')->with('success','Stock opname approved and stock adjusted.');
    }
}
