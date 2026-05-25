<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\StockBatch;
use App\Exports\StockMovementExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // 1. Get Stock Movements
        $movementQuery = StockMovement::with(['item.supplier', 'user', 'batch.supplier']);

        if ($request->filled('from')) {
            $movementQuery->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $movementQuery->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('type')) {
            $movementQuery->where('type', $request->type);
        }

        $movements = $movementQuery->get();

        // Group Movements to avoid multi-line batch records
        $groupedMovements = $movements->groupBy(function($m) {
            $refId = $m->reference_id ?? 'no-ref';
            $refType = $m->reference_type ?? 'no-type';
            $time = $m->created_at->format('Y-m-d H:i');
            return "{$m->item_id}_{$m->type}_{$refType}_{$refId}_{$m->user_id}_{$time}";
        })->map(function($group) {
            $first = $group->sortBy('created_at')->first();
            $last = $group->sortBy('created_at')->last();
            
            // Create a clone of the first movement to act as the group representative
            $merged = clone $first;
            $merged->quantity = $group->sum('quantity');
            $merged->stock_before = $first->stock_before;
            $merged->stock_after = $last->stock_after;
            
            // Keep the batch and other relations from the first one
            $merged->log_type = 'movement';
            return $merged;
        })->values();

        // 2. Get Notifications (as System Events) - exclude request-related notifications
        $notificationQuery = \App\Models\Notification::with(['user', 'request.user'])
            ->whereNotIn('type', ['request_pending', 'request_approved', 'request_rejected', 'request_completed', 'prepare_goods']);

        if ($request->filled('from')) {
            $notificationQuery->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $notificationQuery->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('type') && !in_array($request->type, ['in', 'out'])) {
            $notificationQuery->where('type', 'like', '%' . $request->type . '%');
        }

        $notifications = $notificationQuery->get();

        // 3. Merge and Sort
        $combined = $groupedMovements->concat($notifications->map(function($n) {
            $n->log_type = 'notification';
            return $n;
        }))->sortByDesc('created_at');

        // 4. Manual Pagination
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $perPage = 50;
        $total = $combined->count();
        $pagedData = new \Illuminate\Pagination\LengthAwarePaginator(
            $combined->slice(($page - 1) * $perPage, $perPage),
            $total,
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        return view('reports.index', [
            'movements' => $pagedData, // Keep variable name for compatibility or change it
            'total_count' => $total
        ]);
    }

    // Export laporan stok ke Excel
    public function export(Request $request)
    {
        $startDate = $request->filled('from') ? $request->from : null;
        $endDate = $request->filled('to') ? $request->to : null;
        $type = $request->filled('type') ? $request->type : null;

        return Excel::download(
            new StockMovementExport($startDate, $endDate, $type),
            'laporan_stok_' . date('Y-m-d') . '.xlsx'
        );
    }

    // Laporan Transaksi Per Supplier (Grouped)
    public function supplierTransactions(Request $request)
    {
        $query = StockMovement::with(['item.supplier', 'user'])
            ->whereIn('type', ['in', 'out'])
            ->where(function($q) {
                $q->whereNull('reference_type')
                  ->orWhere('reference_type', '!=', 'expiry_deduction');
            });

        if ($request->filled('supplier_id')) {
            $query->whereHas('item', function($q) use ($request) {
                $q->where('supplier_id', $request->supplier_id);
            });
        }

        // Fetch all to group them
        $allMovements = $query->orderBy('created_at', 'desc')->get();

        // Group by Time(Minute), User, Supplier, Type
        $grouped = $allMovements->groupBy(function($m) {
            $supplier = $m->item?->supplier_id ?? '0';
            $user = $m->user_id ?? '0';
            $type = $m->type;
            $time = $m->created_at->format('Y-m-d H:i');
            return "{$time}_{$user}_{$supplier}_{$type}";
        });

        // Manual Pagination for Groups
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $perPage = 15;
        $totalGroups = $grouped->count();
        $pagedGroups = new \Illuminate\Pagination\LengthAwarePaginator(
            $grouped->slice(($page - 1) * $perPage, $perPage),
            $totalGroups,
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        $suppliers = \App\Models\Supplier::orderBy('nama_supplier')->get();

        return view('reports.supplier-transactions', compact('pagedGroups', 'suppliers'));
    }

    
    // Laporan Hasil Sistem Otomatis
    public function systemMovements(Request $request)
    {
        // Query semua stock movements (termasuk opname, add stock, etc)
        $query = StockMovement::with(['item', 'user', 'batch.supplier']);

        // Filter berdasarkan tanggal
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        // Filter berdasarkan jenis
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->whereHas('item', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // Filter berdasarkan barang
        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        // Filter untuk exclude stok opname (hanya tampilkan perubahan sistem otomatis)
        if ($request->filled('exclude_opname')) {
            $query->where('reference_type', '!=', 'opname');
        }

        $rawMovements = $query->orderBy('created_at', 'desc')->get();

        // Grouping logic for consistency
        $movements = $rawMovements->groupBy(function($m) {
            $refId = $m->reference_id ?? 'no-ref';
            $refType = $m->reference_type ?? 'no-type';
            $time = $m->created_at->format('Y-m-d H:i');
            return "{$m->item_id}_{$m->type}_{$refType}_{$refId}_{$m->user_id}_{$time}";
        })->map(function($group) {
            $first = $group->sortBy('created_at')->first();
            $last = $group->sortBy('created_at')->last();
            $merged = clone $first;
            $merged->quantity = $group->sum('quantity');
            $merged->stock_before = $first->stock_before;
            $merged->stock_after = $last->stock_after;
            return $merged;
        })->values();

        // Manual Pagination
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $perPage = 50;
        $total = $movements->count();
        $movements = new \Illuminate\Pagination\LengthAwarePaginator(
            $movements->slice(($page - 1) * $perPage, $perPage),
            $total,
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        // Get data untuk filter
        $categories = \App\Models\Category::orderBy('name')->get();
        $items = \App\Models\Item::orderBy('nama_barang')->get();

        return view('reports.system-movements', compact('movements', 'categories', 'items'));
    }

    // Laporan Transaksi Lengkap
    public function transactions(Request $request)
    {
        // Query semua stock movements (semua transaksi)
        $query = StockMovement::with(['item', 'user', 'batch.supplier']);

        // Filter berdasarkan tanggal
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        // Filter berdasarkan jenis
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->whereHas('item', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // Filter berdasarkan barang
        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        // Filter berdasarkan user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $rawMovements = $query->orderBy('created_at', 'desc')->get();

        // Grouping logic for consistency
        $movements = $rawMovements->groupBy(function($m) {
            $refId = $m->reference_id ?? 'no-ref';
            $refType = $m->reference_type ?? 'no-type';
            $time = $m->created_at->format('Y-m-d H:i');
            return "{$m->item_id}_{$m->type}_{$refType}_{$refId}_{$m->user_id}_{$time}";
        })->map(function($group) {
            $first = $group->sortBy('created_at')->first();
            $last = $group->sortBy('created_at')->last();
            $merged = clone $first;
            $merged->quantity = $group->sum('quantity');
            $merged->stock_before = $first->stock_before;
            $merged->stock_after = $last->stock_after;
            return $merged;
        })->values();

        // Manual Pagination
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $perPage = 50;
        $total = $movements->count();
        $movements = new \Illuminate\Pagination\LengthAwarePaginator(
            $movements->slice(($page - 1) * $perPage, $perPage),
            $total,
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        // Get data untuk filter
        $categories = \App\Models\Category::orderBy('name')->get();
        $items = \App\Models\Item::orderBy('nama_barang')->get();
        $users = \App\Models\User::orderBy('name')->get();

        return view('reports.transactions', compact('movements', 'categories', 'items', 'users'));
    }
}
