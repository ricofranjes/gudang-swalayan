<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Models\StockMovement;
use App\Models\StockBatch;
use App\Models\StockAudit;
use Illuminate\Support\Facades\DB;

class StokOpnameController extends Controller
{
    // INDEX - semua user bisa lihat daftar opname (beda view)
    public function index()
    {
        if (auth()->user()->isStafGudang() || auth()->user()->isPegawai()) {
            $opnames = StockOpname::where('user_id', auth()->id())
                ->with(['items.item', 'approver', 'category'])
                ->latest()
                ->get();

            // calculate differences, JANGAN update system_qty untuk pegawai
            foreach ($opnames as $op) {
                foreach ($op->items as $it) {
                    if ($op->status === 'approved') {
                        // Approved: gunakan original_system_qty (terkunci)
                        $it->display_system_qty = $it->original_system_qty ?? $it->system_qty;
                        $it->difference = is_null($it->physical_qty) ? null : ($it->physical_qty - ($it->original_system_qty ?? $it->system_qty));
                    } else {
                        // Pending: gunakan current stock
                        $currentStock = $it->item?->getCurrentStock();
                        $it->display_system_qty = $currentStock;
                        $it->difference = is_null($it->physical_qty) ? null : ($it->physical_qty - $currentStock);
                    }
                }
            }

            return view('stok-opname.staff-index', compact('opnames'));
        } else {
            // Kepala gudang: lihat semua opname (submitted & approved)
            $opnames = StockOpname::whereIn('status', ['submitted', 'approved'])
            ->with(['items.item', 'user', 'category', 'approver'])
            ->latest()
            ->get();

            // calculate differences, JANGAN update system_qty
            foreach ($opnames as $op) {
                foreach ($op->items as $it) {
                    if ($op->status === 'approved') {
                        // Approved: gunakan original_system_qty
                        $it->display_system_qty = $it->original_system_qty ?? $it->system_qty;
                        $it->difference = is_null($it->physical_qty) ? null : ($it->physical_qty - ($it->original_system_qty ?? $it->system_qty));
                    } else {
                        // Pending: gunakan current stock
                        $currentStock = $it->item?->getCurrentStock();
                        $it->display_system_qty = $currentStock;
                        $it->difference = is_null($it->physical_qty) ? null : ($it->physical_qty - $currentStock);
                    }
                }
            }

            return view('stok-opname.manager-index', compact('opnames'));
        }
    }

    // CREATE - staf gudang input qty fisik
    public function create(Request $request)
    {
        // Hanya Staf Gudang atau Pegawai yang bisa mengisi
        if (!auth()->user()->isStafGudang() && !auth()->user()->isPegawai()) {
            abort(403, 'Hanya Staf Gudang atau Pegawai yang bisa mengisi stok opname.');
        }

        $categories = \App\Models\Category::orderBy('name')->get();

        $itemsQuery = Item::with('category')->orderBy('nama_barang');

        // Filter by category if selected
        if ($request->has('category_id') && $request->category_id) {
            $itemsQuery->where('category_id', $request->category_id);
        }

        $items = $itemsQuery->get();
        $selectedCategory = $request->category_id;

        return view('stok-opname.create', compact('items', 'categories', 'selectedCategory'));
    }

    // STORE - submit opname langsung ke kepala gudang
    public function store(Request $request)
    {
        // Hanya Staf Gudang atau Pegawai yang bisa mengisi
        if (!auth()->user()->isStafGudang() && !auth()->user()->isPegawai()) {
            abort(403);
        }

        $request->validate([
            'no_opnam'              => 'required|string|max:255',
            'gudang'                => 'required|string|max:255',
            'tanggal_pelaksanaan'   => 'required|date',
            'category_id'           => 'required|exists:categories,id',
            'items'                 => 'required|array',
            'items.*.item_id'       => 'required|exists:items,id',
            'items.*.physical_qty'  => 'nullable|integer|min:0',
            'notes'                 => 'nullable|string',
            'status'                => 'nullable|in:draft,submitted',
        ]);

        $status = $request->input('status', 'submitted');
        $items = $request->input('items', []);
        $hasData = false;

        // Create parent StockOpname record with header info
        $stockOpname = StockOpname::create([
            'title'                 => auth()->user()->name, // Nama pelaksana
            'no_opnam'              => $request->no_opnam,
            'gudang'                => $request->gudang,
            'tanggal_pelaksanaan'   => $request->tanggal_pelaksanaan,
            'category_id'           => $request->category_id,
            'user_id'               => auth()->id(),
            'status'                => $status,
            'notes'                 => $request->notes,
        ]);

        // Create StockOpnameItem records for each item
        foreach ($items as $itemData) {
            // Skip items with empty physical_qty unless it is '0'
            if (!isset($itemData['physical_qty']) || ($itemData['physical_qty'] === '' && $itemData['physical_qty'] !== 0)) {
                continue;
            }

            $hasData = true;
            $item = Item::find($itemData['item_id']);
            $systemQty = $item->getCurrentStock();

            StockOpnameItem::create([
                'stock_opname_id'      => $stockOpname->id,
                'item_id'             => $itemData['item_id'],
                'system_qty'          => $systemQty,
                'original_system_qty'   => $systemQty,
                'physical_qty'        => $itemData['physical_qty'],
                'notes'               => $itemData['notes'] ?? null,
            ]);
        }

        if (!$hasData) {
            $stockOpname->delete();
            return back()->with('error', 'Minimal satu barang harus diisi stok aktualnya.');
        }

        // Send notification to all Kepala Gudang if submitted
        if ($status === 'submitted') {
            $kepalaGudangs = \App\Models\User::whereHas('role', function($q) {
                $q->where('name', 'kepala_gudang');
            })->get();

            foreach ($kepalaGudangs as $kg) {
                \App\Models\Notification::createForUserWithExtra(
                    $kg->id,
                    'Review Stok Opname Baru',
                    auth()->user()->name . ' telah mengirimkan laporan stok opname baru (' . $request->no_opnam . ') untuk direview.',
                    'stock_opname_submitted',
                    ['opname_id' => $stockOpname->id]
                );
            }
        }

        $msg = $status === 'submitted' ? 'Opname disubmit, menunggu persetujuan Kepala Gudang.' : 'Opname disimpan sebagai draft.';
        return redirect()->route('stok-opname.index')->with('success', $msg);
    }

    // SHOW - detail opname
    public function show(StockOpname $opname)
    {
        // Staf & Pegawai hanya bisa lihat opname miliknya
        if ((auth()->user()->isStafGudang() || auth()->user()->isPegawai()) && $opname->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $opname->load(['items.item', 'category']);
        
        // Calculate differences, JANGAN update system_qty
        foreach ($opname->items as $item) {
            if ($opname->status === 'approved') {
                // Approved: gunakan original_system_qty
                $item->display_system_qty = $item->original_system_qty ?? $item->system_qty;
                $item->difference = $item->physical_qty - ($item->original_system_qty ?? $item->system_qty);
            } else {
                // Pending: gunakan current stock
                $currentStock = $item->item?->getCurrentStock();
                $item->display_system_qty = $currentStock;
                $item->difference = $item->physical_qty - $currentStock;
            }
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
            // JANGAN update system_qty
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
                // Lock opname row
                $freshOpname = StockOpname::where('id', $opname->id)->lockForUpdate()->first();
                if (!$freshOpname || $freshOpname->status !== 'submitted') {
                    throw new \Exception('Opname sudah tidak dalam status submitted.');
                }

                $opnameItems = StockOpnameItem::where('stock_opname_id', $opname->id)->get();

                foreach ($opnameItems as $opItem) {
                    $item = Item::find($opItem->item_id);
                    $stokSebelumnya = (int) $item->getCurrentStock();
                    $difference = $opItem->physical_qty - $opItem->system_qty;

                    if ($difference !== 0) {
                        $type = $difference > 0 ? 'in' : 'out';
                        $qty = abs($difference);
                        $stokSetelahnya = $stokSebelumnya + $difference;

                        $movement = StockMovement::create([
                            'item_id'        => $opItem->item_id,
                            'type'           => $type,
                            'quantity'       => $qty,
                            'stock_before'   => $stokSebelumnya,
                            'stock_after'    => $stokSetelahnya,
                            'description'    => "Stock Opname adjustment (System: {$opItem->system_qty}, Physical: {$opItem->physical_qty})",
                            'reference_type' => 'opname',
                            'reference_id'   => $opname->id,
                            'user_id'        => auth()->id(),
                        ]);

                        if ($difference > 0) {
                            StockBatch::create([
                                'item_id'             => $opItem->item_id,
                                'quantity'            => $qty,
                                'quantity_remaining'  => $qty,
                                'expiry_date'         => null,
                                'reference_type'      => 'opname',
                                'reference_id'        => $opname->id,
                                'user_id'             => auth()->id(),
                            ]);
                        } else {
                            $batches = StockBatch::where('item_id', $opItem->item_id)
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
                            'item_id' => $opItem->item_id,
                            'opname_id' => $opname->id,
                            'movement_id' => $movement->id ?? null,
                            'user_id' => auth()->id(),
                            'action' => 'approved',
                            'stock_before' => $stokSebelumnya,
                            'stock_after' => $stokSetelahnya,
                            'difference' => $difference,
                            'notes' => "Opname item approved",
                        ]);
                    }
                }

                $freshOpname->update([
                    'status'      => 'approved',
                    'approved_by' => auth()->id(),
                    'posted_at'   => now(),
                ]);

                // Mark notifications as read
                \App\Models\Notification::where('type', 'stock_opname_submitted')
                    ->where('extra', 'like', '%"opname_id":' . $opname->id . '%')
                    ->update(['is_read' => true, 'read_at' => now()]);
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

        // Mark notifications as read
        \App\Models\Notification::where('type', 'stock_opname_submitted')
            ->where('extra', 'like', '%"opname_id":' . $opname->id . '%')
            ->update(['is_read' => true, 'read_at' => now()]);

        return redirect()->route('stok-opname.index')->with('success', 'Opname ditolak.');
    }
}
