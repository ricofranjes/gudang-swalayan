<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;   // <-- HARUS begini



// app/Http/Controllers/StockMovementController.php
class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['item', 'user'])->orderByDesc('created_at');

        // filter tanggal (opsional)
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        // filter tipe in/out (opsional)
        if ($request->filled('type') && in_array($request->type, ['in', 'out'])) {
            $query->where('type', $request->type);
        }

        $movements = $query->paginate(20);

        return view('laporan.stock_movements.index', compact('movements'));
    }
}
