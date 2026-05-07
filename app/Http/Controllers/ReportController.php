<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Exports\StockMovementExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['item', 'user']);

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

        $movements = $query->orderBy('created_at', 'desc')->paginate(50);

        return view('reports.index', compact('movements'));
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
}
