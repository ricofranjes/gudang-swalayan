<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        // Auto-run expiry:auto-deduct langsung saat dashboard dibuka
        // (tanpa jadwal, tanpa cache — cek & kurangi stok expired setiap kali halaman dibuka)
        Artisan::call('expiry:auto-deduct', ['--user_id' => auth()->id()]);

        $query = Item::with('category');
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

        return view('dashboard', compact('items', 'barcode', 'item', 'cartRetur'));
    }
}
