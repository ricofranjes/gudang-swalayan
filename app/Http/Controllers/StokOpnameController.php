<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\StockOpname;
use App\Models\StockMovement;
use App\Models\StockBatch;
use App\Models\StockAudit;
use Illuminate\Support\Facades\DB;

class StokOpnameController extends Controller
{
    // INDEX - semua user bisa lihat daftar opname (beda view)
    public function index()
    {
        if (auth()->user()->isUserBiasa()) {
            $opnames = StockOpname::where('user_id', auth()->id())
                ->with(['item', 'approver'])
                ->latest()
                ->get();
            return view('stok-opname.staff-index', compact('opnames'));
        }

        // Kepala gudang: lihat semua yang submitted
        $opnames = StockOpname::where('status', 'submitted')
            ->with(['item', 'user'])
            ->latest()
            ->get();
        return view('stok-opname.manager-index', compact('opnames'));
    }

    // CREATE - staf gudang input qty fisik
    public function create()
    {
        // Hanya staf gudang yang bisa create opname
        if (auth()->user()->isKepalaGudang()) {
            return back()->with('error', 'Kepala Gudang tidak bisa membuat opname. Silakan review opname yang sudah disubmit.');
        }

        $items = Item::with('category')->orderBy('nama_barang')->get();
        return view('stok-opname.create', compact('items'));
    }

    // STORE - simpan opname (draft atau submitted)
    public function store(Request $request)
    {
        $request->validate([
            'item_id'        => 'required|exists:items,id',
            'physical_qty'   => 'required|integer|min:0',
            'status'         => 'required|in:draft,submitted',
            'notes'          => 'nullable|string',
        ]);

        $item = Item::find($request->item_id);
        $systemQty = $item->getCurrentStock();

        StockOpname::create([
            'item_id'       => $request->item_id,
            'user_id'       => auth()->id(),
            'system_qty'    => $systemQty,
            'physical_qty'  => $request->physical_qty,
            'status'        => $request->status,
            'notes'         => $request->notes,
        ]);

        $msg = $request->status === 'submitted' ? 'Opname disubmit, menunggu persetujuan Kepala Gudang.' : 'Opname disimpan sebagai draft.';
        return redirect()->route('stok-opname.index')->with('success', $msg);
    }

    // SHOW - detail opname
    public function show(StockOpname $opname)
    {
        // Staf hanya bisa lihat opname miliknya
        if (auth()->user()->isUserBiasa() && $opname->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        return view('stok-opname.show', compact('opname'));
    }

    // EDIT - edit draft opname
    public function edit(StockOpname $opname)
    {
        // Hanya bisa edit draft milik sendiri
        if ($opname->status !== 'draft' || $opname->user_id !== auth()->id()) {
            return back()->with('error', 'Hanya draft milik sendiri yang bisa diedit.');
        }

        $items = Item::with('category')->orderBy('nama_barang')->get();
        return view('stok-opname.edit', compact('opname', 'items'));
    }

    // UPDATE - update draft opname
    public function update(Request $request, StockOpname $opname)
    {
        // Hanya bisa update draft milik sendiri
        if ($opname->status !== 'draft' || $opname->user_id !== auth()->id()) {
            return back()->with('error', 'Hanya draft milik sendiri yang bisa diupdate.');
        }

        $request->validate([
            'item_id'        => 'required|exists:items,id',
            'physical_qty'   => 'required|integer|min:0',
            'status'         => 'required|in:draft,submitted',
            'notes'          => 'nullable|string',
        ]);

        $item = Item::find($request->item_id);
        $systemQty = $item->getCurrentStock();

        $opname->update([
            'item_id'       => $request->item_id,
            'system_qty'    => $systemQty,
            'physical_qty'  => $request->physical_qty,
            'status'        => $request->status,
            'notes'         => $request->notes,
        ]);

        $msg = $request->status === 'submitted' ? 'Opname disubmit, menunggu persetujuan Kepala Gudang.' : 'Opname draft diperbarui.';
        return redirect()->route('stok-opname.index')->with('success', $msg);
    }

    // DESTROY - hapus draft opname
    public function destroy(StockOpname $opname)
    {
        // Hanya bisa hapus draft milik sendiri
        if ($opname->status !== 'draft' || $opname->user_id !== auth()->id()) {
            return back()->with('error', 'Hanya draft milik sendiri yang bisa dihapus.');
        }

        $opname->delete();
        return redirect()->route('stok-opname.index')->with('success', 'Opname draft dihapus.');
    }

    // APPROVE (POST) - kepala gudang setujui & update stok
    public function approve(StockOpname $opname)
    {
        if ($opname->status !== 'submitted') {
            return back()->with('error', 'Opname tidak bisa di-approve.');
        }

        try {
            DB::transaction(function () use ($opname) {
                // Lock opname row to prevent double-approve
                $freshOpname = \App\Models\StockOpname::where('id', $opname->id)->lockForUpdate()->first();
                if (!$freshOpname || $freshOpname->status !== 'submitted') {
                    throw new \Exception('Opname sudah tidak dalam status submitted.');
                }

                // Lock item row to avoid race conditions
                $item = DB::table('items')->where('id', $opname->item_id)->lockForUpdate()->first();
            // Lock item row to avoid race conditions
            $item = DB::table('items')->where('id', $opname->item_id)->lockForUpdate()->first();

            // Recalculate current stock to ensure consistency
            $stokSebelumnya = (int) \App\Models\Item::find($opname->item_id)->getCurrentStock();
            $difference = $opname->physical_qty - $opname->system_qty;

                if ($difference !== 0) {
                $type = $difference > 0 ? 'in' : 'out';
                $qty = abs($difference);
                $stokSetelahnya = $stokSebelumnya + $difference;

                $movement = StockMovement::create([
                    'item_id'        => $opname->item_id,
                    'type'           => $type,
                    'quantity'       => $qty,
                    'stock_before'   => $stokSebelumnya,
                    'stock_after'    => $stokSetelahnya,
                    'description'    => "Stock Opname adjustment by Kepala Gudang (System: {$opname->system_qty}, Physical: {$opname->physical_qty})",
                    'reference_type' => 'opname',
                    'reference_id'   => $opname->id,
                    'user_id'        => auth()->id(),
                ]);

                if ($difference > 0) {
                    StockBatch::create([
                        'item_id'             => $opname->item_id,
                        'quantity'            => $qty,
                        'quantity_remaining'  => $qty,
                        'expiry_date'         => null,
                        'reference_type'      => 'opname',
                        'reference_id'        => $opname->id,
                        'user_id'             => auth()->id(),
                    ]);
                } else {
                    $batches = StockBatch::where('item_id', $opname->item_id)
                        ->where('quantity_remaining', '>', 0)
                        ->orderBy('expiry_date', 'ASC')
                        ->get();

                    $remainingToDeduct = $qty;
                    foreach ($batches as $batch) {
                        if ($remainingToDeduct <= 0) break;
                        $deduct = min($batch->quantity_remaining, $remainingToDeduct);
                        $batch->decrement('quantity_remaining', $deduct);
                        $remainingToDeduct -= $deduct;
                    }
                }

                // Record audit entry
                StockAudit::create([
                    'item_id' => $opname->item_id,
                    'opname_id' => $opname->id,
                    'movement_id' => $movement->id ?? null,
                    'user_id' => auth()->id(),
                    'action' => 'approved',
                    'stock_before' => $stokSebelumnya,
                    'stock_after' => $stokSetelahnya,
                    'difference' => $difference,
                    'notes' => "Opname approved (system: {$opname->system_qty}, physical: {$opname->physical_qty})",
                ]);
            }

                $freshOpname->update([
                'status'      => 'approved',
                'approved_by' => auth()->id(),
                'posted_at'   => now(),
            ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('stok-opname.index')->with('success', 'Opname disetujui dan stok diperbarui.');
    }

    // REJECT - kepala gudang tolak
    public function reject(StockOpname $opname)
    {
        if ($opname->status !== 'submitted') {
            return back()->with('error', 'Opname tidak bisa ditolak.');
        }

        $opname->update([
            'status'      => 'rejected',
            'approved_by' => auth()->id(),
        ]);

        return redirect()->route('stok-opname.index')->with('success', 'Opname ditolak.');
    }
}
