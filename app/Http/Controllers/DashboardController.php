<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\StockBatch;
use App\Models\Category;
use App\Models\Request as StockRequest;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Supplier;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Auto-run expiry:auto-deduct langsung saat dashboard dibuka
        // (tanpa jadwal, tanpa cache — cek & kurangi stok expired setiap kali halaman dibuka)
        Artisan::call('expiry:auto-deduct', ['--user_id' => auth()->id()]);

        $query = Item::with(['category', 'supplier']);
        if (request('q')) {
            $q = request('q');
            $query->where(function($sub) use ($q) {
                $sub->where('nama_barang', 'like', "%$q%")
                    ->orWhere('kode_barang', 'like', "%$q%")
                    ->orWhere('barcode', 'like', "%$q%")
                    ;
            });
        }
        if (request('category')) {
            $query->where('category_id', request('category'));
        }
        $items = $query->orderBy('nama_barang')->get();

        // default kosong buat tampilan retur kalau nanti perlu di include
        $barcode   = null;
        $item      = null;
        $cartRetur = [];

        // ===== ANALYTICS DATA =====
        $analytics = $this->getAnalytics();

        return view('dashboard', compact('items', 'barcode', 'item', 'cartRetur', 'analytics'));
    }

    /**
     * Compute analytics data for dashboard charts.
     */
    private function getAnalytics(): array
    {
        // 1. Stock movement 30 hari terakhir (line chart)
        $startDate = Carbon::now()->subDays(29)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $movements = StockMovement::select(
                DB::raw('DATE(created_at) as date'),
                'type',
                DB::raw('SUM(quantity) as total')
            )
            ->where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate)
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get();

        $labels = [];
        $dataIn = [];
        $dataOut = [];

        for ($d = 0; $d < 30; $d++) {
            $date = Carbon::now()->subDays(29 - $d)->format('Y-m-d');
            $labels[] = Carbon::parse($date)->format('d M');
            $in = $movements->where('date', $date)->where('type', 'in')->first();
            $out = $movements->where('date', $date)->where('type', 'out')->first();
            $dataIn[] = $in ? (int) $in->total : 0;
            $dataOut[] = $out ? (int) $out->total : 0;
        }

        // 2. Top 10 barang paling banyak keluar (bar chart)
        $topItems = StockMovement::select(
                'item_id',
                DB::raw('SUM(quantity) as total_out')
            )
            ->where('type', 'out')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('item_id')
            ->orderByDesc('total_out')
            ->limit(10)
            ->with('item')
            ->get();

        $topItemsLabels = $topItems->map(fn($m) => $m->item->nama_barang ?? 'Unknown')->toArray();
        $topItemsData = $topItems->map(fn($m) => (int) $m->total_out)->toArray();

        // 3. Distribusi stok per kategori (doughnut chart)
        $categories = Category::with(['items' => function ($q) {
            $q->with('stockBatches');
        }])->get();

        $categoryLabels = [];
        $categoryData = [];
        foreach ($categories as $cat) {
            $totalStock = 0;
            foreach ($cat->items as $catItem) {
                $totalStock += $catItem->stockBatches->sum('quantity_remaining');
            }
            if ($totalStock > 0) {
                $categoryLabels[] = $cat->name;
                $categoryData[] = $totalStock;
            }
        }

        // 4. Status permintaan (pie chart)
        $requestStats = StockRequest::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $requestLabels = ['Pending', 'Disetujui', 'Ditolak'];
        $requestData = [
            $requestStats['pending'] ?? 0,
            $requestStats['approved'] ?? 0,
            $requestStats['rejected'] ?? 0,
        ];

        // 5. Statistik tambahan
        $nearExpiryCount = StockBatch::where('quantity_remaining', '>', 0)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', Carbon::now()->addDays(90))
            ->whereDate('expiry_date', '>=', Carbon::now())
            ->count();

        $expiredCount = StockBatch::where('quantity_remaining', '>', 0)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<', Carbon::now())
            ->count();

        $totalMovementsToday = StockMovement::whereDate('created_at', Carbon::today())->count();
        $pendingRequests = StockRequest::where('status', 'pending')->count();

        return [
            'labels' => $labels,
            'dataIn' => $dataIn,
            'dataOut' => $dataOut,
            'topItemsLabels' => $topItemsLabels,
            'topItemsData' => $topItemsData,
            'categoryLabels' => $categoryLabels,
            'categoryData' => $categoryData,
            'requestLabels' => $requestLabels,
            'requestData' => $requestData,
            'nearExpiryCount' => $nearExpiryCount,
            'expiredCount' => $expiredCount,
            'totalMovementsToday' => $totalMovementsToday,
            'pendingRequests' => $pendingRequests,
            'supplierCount' => Supplier::count(),
        ];
    }
}
