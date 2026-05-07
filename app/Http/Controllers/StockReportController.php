<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\StockMovementExport;
use Maatwebsite\Excel\Facades\Excel;

class StockReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $itemId = $request->get('item_id');

        $query = StockMovement::with('item')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('created_at', 'desc');

        if ($itemId) {
            $query->where('item_id', $itemId);
        }

        $stockMovements = $query->paginate(50);
        $items = Item::orderBy('nama_barang')->get();

        return view('stock.report', compact('stockMovements', 'items', 'startDate', 'endDate', 'itemId'));
    }

    // Export laporan stok ke Excel
    public function export(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $itemId = $request->get('item_id');

        return Excel::download(
            new StockMovementExport($startDate, $endDate, null),
            'laporan_stok_' . date('Y-m-d') . '.xlsx'
        );
    }
}
