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
        $opnames = StockOpname::where('status','submitted')->with('user')->get();
        return view('stock_opname.kepala_index', compact('opnames'));
    }

    public function show(StockOpname $stockOpname)
    {
        $stockOpname->load('items.item');
        // calculate system qty and differences
        foreach ($stockOpname->items as $it) {
            $system = $it->item?->getCurrentStock();
            $it->system_qty = $system;
            $it->difference = is_null($it->physical_qty) ? null : ($it->physical_qty - $system);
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

                    $system = $it->item?->getCurrentStock() ?? 0;
                    $difference = $it->physical_qty - $system;

                    // update item row on opname_items
                    $it->system_qty = $system;
                    $it->difference = $difference;
                    $it->save();

                    if ($difference !== 0) {
                        $type = $difference > 0 ? 'in' : 'out';
                        $qty = abs($difference);
                        $stockBefore = (int) Item::find($it->item_id)->getCurrentStock();
                        $stockAfter = $stockBefore + $difference;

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
                            // add a new batch for the positive adjustment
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
