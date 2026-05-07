<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\StockMovement;
use App\Models\StockBatch;
use Illuminate\Support\Facades\Auth;
use App\Exports\ItemsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;


class ItemController extends Controller
{
    public function index()
{
    $query = Item::with('category');
    
    // Search functionality
    if (request('q')) {
        $q = request('q');
        $query->where(function($sub) use ($q) {
            $sub->where('nama_barang', 'like', "%$q%")
                ->orWhere('kode_barang', 'like', "%$q%")
                ->orWhere('barcode', 'like', "%$q%");
        });
    }
    
    $items = $query->orderBy('nama_barang')->get();
    return view('items.index', compact('items'));
}


    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
{
    $request->validate([
        'barcode'      => 'required|string|max:100|unique:items,barcode',
        'nama_barang'  => 'required|string|max:150|unique:items,nama_barang',
        'satuan'       => 'required|string|max:50',
        'category_id'  => 'nullable|exists:categories,id',
        'supplier'     => 'nullable|string|max:150',
    ]);

    // SIMPAN BARANG DAN TARUH DI VARIABEL $item
    $item = Item::create([
        'category_id' => $request->category_id,
        'nama_barang' => $request->nama_barang,
        'barcode' => $request->barcode,
        'satuan' => $request->satuan,
        'supplier' => $request->supplier ?: '',
        'kode_barang' => 'BRG-' . $request->barcode, // Generate otomatis dari barcode
    ]);

    return redirect()->route('dashboard')
        ->with('success', 'Barang berhasil ditambahkan.');
}

     // ------------- STOK MASUK -------------

    // Form tambah stok individual
    public function addStockForm()
    {
        return view('items.add-stock');
    }

    // Cari barang untuk tambah stok
    public function findStockItem(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string|max:100',
        ]);

        $item = Item::where('barcode', $request->barcode)
                    ->orWhere('kode_barang', $request->barcode)
                    ->first();

        if (!$item) {
            return redirect()->route('stock.add-form')
                ->with('error', "Barang dengan barcode/kode '{$request->barcode}' tidak ditemukan.")
                ->withInput();
        }

        // Tampilkan form detail barang dengan input jumlah
        return view('items.add-stock-detail', compact('item'));
    }

    // Tambah barang ke keranjang setelah input jumlah
    public function addToCart(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'jumlah' => 'required|integer|min:1',
            'expiry_date' => 'nullable|date',
        ]);

        $item = Item::find($request->item_id);
        if (!$item) {
            return redirect()->route('stock.add-form')
                ->with('error', 'Barang tidak ditemukan.');
        }

        // Tambahkan ke keranjang
        $cart = session()->get('stock_cart', []);
        
        // Cek apakah barang + expiry yang sama sudah ada di keranjang
        $expiryKey = $request->expiry_date ?? 'no_expiry';
        $existingIndex = null;
        foreach ($cart as $index => $cartItem) {
            $cartExpiryKey = $cartItem['expiry_date'] ?? 'no_expiry';
            if ($cartItem['item_id'] == $item->id && $cartExpiryKey === $expiryKey) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex !== null) {
            // Update jumlah jika sudah ada (item + expiry sama)
            $cart[$existingIndex]['jumlah'] += $request->jumlah;
        } else {
            // Tambahkan baru jika belum ada
            $cart[] = [
                'item_id' => $item->id,
                'barcode' => $item->barcode ?? $item->kode_barang,
                'nama_barang' => $item->nama_barang,
                'stok_awal' => $item->getCurrentStock(),
                'satuan' => $item->satuan,
                'jumlah' => $request->jumlah,
                'expiry_date' => $request->expiry_date,
            ];
        }

        session()->put('stock_cart', $cart);

        return redirect()->route('stock.add-form')
            ->with('success', "Barang '{$item->nama_barang}' ({$request->jumlah} {$item->satuan}) ditambahkan ke keranjang.");
    }

    // Hapus item dari keranjang
    public function removeFromCart(Request $request)
    {
        $index = $request->input('index');
        $cart = session()->get('stock_cart', []);
        
        if (isset($cart[$index])) {
            $itemName = $cart[$index]['nama_barang'];
            unset($cart[$index]);
            $cart = array_values($cart); // Re-index array
            session()->put('stock_cart', $cart);
            
            return redirect()->route('stock.add-form')
                ->with('success', "Barang '{$itemName}' dihapus dari keranjang.");
        }

        return redirect()->route('stock.add-form');
    }

    // Kosongkan keranjang
    public function clearCart()
    {
        session()->forget('stock_cart');
        
        return redirect()->route('stock.add-form')
            ->with('success', 'Keranjang dikosongkan.');
    }

    // Simpan semua item di keranjang
    public function commitCart(Request $request)
    {
        $cart = session()->get('stock_cart', []);
        
        if (empty($cart)) {
            return redirect()->route('stock.add-form')
                ->with('error', 'Keranjang kosong.');
        }

        $jumlahData = $request->input('jumlah', []);
        $expiryData = $request->input('expiry_date', []);
        $successCount = 0;
        $errorCount = 0;

        foreach ($cart as $index => $cartItem) {
            $jumlah = isset($jumlahData[$index]) ? (int)$jumlahData[$index] : $cartItem['jumlah'];
            $expiryDate = isset($expiryData[$index]) && $expiryData[$index] !== '' ? $expiryData[$index] : ($cartItem['expiry_date'] ?? null);
            
            if ($jumlah < 1) {
                $errorCount++;
                continue;
            }

            $item = Item::find($cartItem['item_id']);
            if (!$item) {
                $errorCount++;
                continue;
            }

            $stokSebelumnya = $item->getCurrentStock();

            DB::transaction(function () use ($item, $jumlah, $expiryDate, $stokSebelumnya) {
                // Buat batch baru
                $batch = StockBatch::create([
                    'item_id' => $item->id,
                    'expiry_date' => $expiryDate,
                    'quantity' => $jumlah,
                    'quantity_remaining' => $jumlah,
                    'reference_type' => 'add_stock',
                    'user_id' => Auth::id(),
                ]);

                // Catat pergerakan stok
                StockMovement::create([
                    'item_id' => $item->id,
                    'batch_id' => $batch->id,
                    'type'    => 'in',
                    'quantity' => $jumlah,
                    'expiry_date' => $expiryDate,
                    'stock_before' => $stokSebelumnya,
                    'stock_after' => $stokSebelumnya + $jumlah,
                    'description' => 'tambah stok keranjang',
                    'user_id' => Auth::id(),
                ]);
            });

            $successCount++;
        }

        // Kosongkan keranjang setelah commit
        session()->forget('stock_cart');

        $message = "Berhasil menambah stok untuk {$successCount} barang.";
        if ($errorCount > 0) {
            $message .= " {$errorCount} barang gagal diproses.";
        }

        return redirect()->route('dashboard')
            ->with('success', $message);
    }

    // Form tambah stok (legacy - untuk item spesifik)
   public function addStockFormItem(Item $item)
{
    return view('items.add-stock', compact('item'));
}

public function addStock(Request $request, Item $item)
{
    $data = $request->validate([
        'jumlah' => 'required|integer|min:1',
        'expiry_date' => 'nullable|date',
        'catatan' => 'nullable|string|max:255',
    ]);

    $stokSebelumnya = $item->getCurrentStock();
    
    DB::transaction(function () use ($item, $data, $stokSebelumnya) {
        // Buat batch baru
        $batch = StockBatch::create([
            'item_id' => $item->id,
            'expiry_date' => $data['expiry_date'] ?? null,
            'quantity' => $data['jumlah'],
            'quantity_remaining' => $data['jumlah'],
            'reference_type' => 'add_stock',
            'user_id' => Auth::id(),
        ]);

        // Catat pergerakan stok
        StockMovement::create([
            'item_id' => $item->id,
            'batch_id' => $batch->id,
            'type'    => 'in',
            'quantity' => $data['jumlah'],
            'expiry_date' => $data['expiry_date'] ?? null,
            'stock_before' => $stokSebelumnya,
            'stock_after' => $stokSebelumnya + $data['jumlah'],
            'description' => $data['catatan'] ?? 'tambah stok manual',
            'user_id' => Auth::id(),
        ]);
    });

    return redirect()->route('dashboard')
        ->with('success', "Stok {$item->nama_barang} berhasil ditambahkan sebanyak {$data['jumlah']} {$item->satuan}. Stok sekarang: " . ($stokSebelumnya + $data['jumlah']) . " {$item->satuan}");
}

    // Resource: show
    public function show(Item $item)
    {
        return view('items.index', ['items' => collect([$item])]);
    }

    // Tampilkan batch per item (detail expiry)
    public function showBatches(Item $item)
    {
        $batches = StockBatch::where('item_id', $item->id)
            ->where('quantity_remaining', '>', 0)
            ->orderByRaw('expiry_date IS NULL ASC')
            ->orderBy('expiry_date', 'ASC')
            ->get();

        $totalStock = $item->getCurrentStock();
        $expiredBatches = $batches->filter(fn($b) => $b->isExpired());
        $nearExpiryBatches = $batches->filter(fn($b) => $b->isNearExpiry());
        $goodBatches = $batches->filter(fn($b) => !$b->isExpired() && !$b->isNearExpiry());

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'item' => [
                    'id' => $item->id,
                    'nama_barang' => $item->nama_barang,
                    'barcode' => $item->barcode,
                    'satuan' => $item->satuan,
                    'category' => $item->category?->name,
                ],
                'total_stock' => $totalStock,
                'batches' => $batches->map(fn($b) => [
                    'id' => $b->id,
                    'expiry_date' => $b->expiry_date?->format('d/m/Y'),
                    'expiry_date_raw' => $b->expiry_date?->toDateString(),
                    'quantity' => $b->quantity,
                    'quantity_remaining' => $b->quantity_remaining,
                    'is_expired' => $b->isExpired(),
                    'is_near_expiry' => $b->isNearExpiry(),
                    'days_until_expiry' => $b->expiry_date ? now()->diffInDays($b->expiry_date, false) : null,
                    'created_at' => $b->created_at->format('d/m/Y H:i'),
                ]),
                'expired_count' => $expiredBatches->count(),
                'expired_stock' => $expiredBatches->sum('quantity_remaining'),
                'near_expiry_count' => $nearExpiryBatches->count(),
                'near_expiry_stock' => $nearExpiryBatches->sum('quantity_remaining'),
                'good_count' => $goodBatches->count(),
                'good_stock' => $goodBatches->sum('quantity_remaining'),
            ]);
        }

        return view('items.batches', compact('item', 'batches', 'totalStock', 'expiredBatches', 'nearExpiryBatches', 'goodBatches'));
    }

    // Resource: edit
    public function edit(Item $item)
    {
        $categories = Category::orderBy('name')->get();
        return view('items.create', compact('item', 'categories'));
    }

    // Resource: update
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'barcode'      => 'required|string|max:100|unique:items,barcode,' . $item->id,
            'nama_barang'  => 'required|string|max:150|unique:items,nama_barang,' . $item->id,
            'satuan'       => 'required|string|max:50',
            'category_id'  => 'nullable|exists:categories,id',
            'supplier'     => 'nullable|string|max:150',
        ]);

        $item->update([
            'category_id' => $request->category_id,
            'nama_barang' => $request->nama_barang,
            'barcode' => $request->barcode,
            'satuan' => $request->satuan,
            'supplier' => $request->supplier ?: '',
        ]);

        return redirect()->route('items.index')->with('success', 'Barang diperbarui.');
    }

    // Resource: destroy
    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang dihapus.');
    }

    // Export data barang ke Excel
    public function export()
    {
        try {
            return Excel::download(new ItemsExport, 'data_barang_' . date('Y-m-d') . '.xlsx');
        } catch (\Exception $e) {
            return redirect()->route('items.index')->with('error', 'Gagal export data: ' . $e->getMessage());
        }
    }

    // ------------- STOK MASUK (bulk via barcode) -------------

    public function stockForm()
    {
        $barcode = old('barcode', '');
        $item = session('stock_last_item') ? Item::find(session('stock_last_item')) : null;
        $cart = session('stock_cart', []);
        return view('stock.add', compact('barcode', 'item', 'cart'));
    }

    public function stockProcess(Request $request)
    {
        $data = $request->validate([
            'barcode' => 'required|string',
            'jumlah'  => 'required|integer|min:1',
            'expiry_date' => 'nullable|date',
        ]);

        $barcode = $data['barcode'];
        $item = Item::where('barcode', $barcode)
            ->orWhere('kode_barang', $barcode)
            ->first();

        if (!$item) {
            return redirect()->route('stock.form')->with('warning', 'Barcode tidak ditemukan.');
        }

        $cart = session('stock_cart', []);
        $expiryKey = $data['expiry_date'] ?? 'no_expiry';
        $key = (string)$item->id . '_' . $expiryKey;
        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $data['jumlah'];
        } else {
            $cart[$key] = [
                'item_id' => $item->id,
                'barcode' => $item->barcode,
                'kode_barang' => $item->kode_barang,
                'nama_barang' => $item->nama_barang,
                'qty' => $data['jumlah'],
                'expiry_date' => $data['expiry_date'] ?? null,
            ];
        }

        session(['stock_cart' => $cart]);
    }

    public function stockClear()
    {
        session()->forget('stock_cart');
        session()->forget('stock_last_item');
        
        return redirect()->route('stock.form')->with('success', 'Daftar stok dikosongkan.');
    }

    public function stockRemoveItem(Request $request)
    {
        $itemKey = $request->input('item_key');
        $cart = session('stock_cart', []);
        
        if (isset($cart[$itemKey])) {
            unset($cart[$itemKey]);
            session(['stock_cart' => $cart]);
            return redirect()->route('stock.form')->with('success', 'Barang dihapus dari daftar.');
        }
        
        return redirect()->route('stock.form');
    }

    // ------------- RETUR (stok keluar) -------------
    
    // Form retur stok individual
    public function returStockForm()
    {
        return view('items.retur-stock');
    }
    
    // Cari barang untuk retur stok
    public function findReturItem(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string|max:100',
        ]);

        $item = Item::where('barcode', $request->barcode)
                    ->orWhere('kode_barang', $request->barcode)
                    ->first();

        if (!$item) {
            return redirect()->route('stock.retur.form')
                ->with('error', "Barang dengan barcode/kode '{$request->barcode}' tidak ditemukan.")
                ->withInput();
        }

        // Tampilkan form detail barang dengan input jumlah
        return view('items.retur-stock-detail', compact('item'));
    }
    
    // Tambah barang ke keranjang retur setelah input jumlah
    public function addToReturCart(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $item = Item::find($request->item_id);
        if (!$item) {
            return redirect()->route('stock.retur.form')
                ->with('error', 'Barang tidak ditemukan.');
        }

        // Validasi: tidak bisa retur lebih dari stok yang ada
        $currentStock = $item->getCurrentStock();
        if ($request->jumlah > $currentStock) {
            return redirect()->route('stock.retur.form')
                ->with('error', "Tidak bisa retur {$request->jumlah} {$item->satuan}. Stok tersisa: {$currentStock} {$item->satuan}.");
        }

        // Tambahkan ke keranjang retur
        $cart = session()->get('retur_cart', []);
        
        // Cek apakah barang sudah ada di keranjang
        $existingIndex = null;
        foreach ($cart as $index => $cartItem) {
            if ($cartItem['item_id'] == $item->id) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex !== null) {
            // Update jumlah jika sudah ada
            $newJumlah = $cart[$existingIndex]['jumlah'] + $request->jumlah;
            
            // Validasi total tidak melebihi stok
            $currentStock = $item->getCurrentStock();
            if ($newJumlah > $currentStock) {
                return redirect()->route('stock.retur.form')
                    ->with('error', "Total retur ({$newJumlah} {$item->satuan}) melebihi stok tersisa ({$currentStock} {$item->satuan}).");
            }
            
            $cart[$existingIndex]['jumlah'] = $newJumlah;
        } else {
            // Tambahkan baru jika belum ada
            $cart[] = [
                'item_id' => $item->id,
                'barcode' => $item->barcode ?? $item->kode_barang,
                'nama_barang' => $item->nama_barang,
                'stok_awal' => $item->getCurrentStock(),
                'satuan' => $item->satuan,
                'jumlah' => $request->jumlah,
            ];
        }

        session()->put('retur_cart', $cart);

        return redirect()->route('stock.retur.form')
            ->with('success', "Barang '{$item->nama_barang}' ({$request->jumlah} {$item->satuan}) ditambahkan ke keranjang retur.");
    }
    
    // Hapus item dari keranjang retur
    public function removeFromReturCart(Request $request)
    {
        $index = $request->input('index');
        $cart = session()->get('retur_cart', []);
        
        if (isset($cart[$index])) {
            $itemName = $cart[$index]['nama_barang'];
            unset($cart[$index]);
            $cart = array_values($cart); // Re-index array
            session()->put('retur_cart', $cart);
            
            return redirect()->route('stock.retur.form')
                ->with('success', "Barang '{$itemName}' dihapus dari keranjang retur.");
        }
        
        return redirect()->route('stock.retur.form');
    }
    
    // Kosongkan keranjang retur
    public function clearReturCart()
    {
        session()->forget('retur_cart');
        
        return redirect()->route('stock.retur.form')
            ->with('success', 'Keranjang retur dikosongkan.');
    }
    
    // Simpan semua item di keranjang retur
    public function commitReturCart(Request $request)
    {
        $cart = session()->get('retur_cart', []);
        
        if (empty($cart)) {
            return redirect()->route('stock.retur.form')
                ->with('error', 'Keranjang retur kosong.');
        }

        $jumlahData = $request->input('jumlah', []);
        $successCount = 0;
        $errorCount = 0;

        foreach ($cart as $index => $cartItem) {
            $jumlah = isset($jumlahData[$index]) ? (int)$jumlahData[$index] : $cartItem['jumlah'];
            
            if ($jumlah < 1) {
                $errorCount++;
                continue;
            }

            $item = Item::find($cartItem['item_id']);
            if (!$item) {
                $errorCount++;
                continue;
            }

            // Validasi stok tidak kurang dari 0
            $currentStock = $item->getCurrentStock();
            if ($jumlah > $currentStock) {
                $errorCount++;
                continue;
            }

            $stokSebelumnya = $currentStock;

            // FEFO: Kurangi dari batch yang paling dekat expired dulu
            $batchAllocations = StockBatch::getBatchesForRetur($item->id, $jumlah);
            if ($batchAllocations === null) {
                $errorCount++;
                continue;
            }

            DB::transaction(function () use ($item, $batchAllocations, $stokSebelumnya) {
                $totalOut = 0;
                foreach ($batchAllocations as $batchId => $takeQty) {
                    $batch = StockBatch::find($batchId);
                    $batch->decrement('quantity_remaining', $takeQty);

                    StockMovement::create([
                        'item_id' => $item->id,
                        'batch_id' => $batch->id,
                        'type'    => 'out',
                        'quantity' => $takeQty,
                        'expiry_date' => $batch->expiry_date,
                        'stock_before' => $stokSebelumnya - $totalOut,
                        'stock_after' => $stokSebelumnya - $totalOut - $takeQty,
                        'description' => 'retur stok keranjang',
                        'user_id' => Auth::id(),
                    ]);

                    $totalOut += $takeQty;
                }
            });

            $successCount++;
        }

        // Kosongkan keranjang setelah commit
        session()->forget('retur_cart');

        $message = "Berhasil mengurangi stok untuk {$successCount} barang.";
        if ($errorCount > 0) {
            $message .= " {$errorCount} barang gagal diproses.";
        }

        return redirect()->route('dashboard')
            ->with('success', $message);
    }
    
    // Form retur stok (legacy - untuk item spesifik)
    public function returForm()
    {
        return view('stock.retur');
    }
}
