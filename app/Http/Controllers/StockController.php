<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class StockController extends Controller
{
    // ================== TAMBAH STOK (MASUK) ==================

    // Tampilkan form + daftar keranjang
    public function showForm(Request $request)
    {
        $item = null;

        if ($request->filled('barcode')) {
            $item = Item::where('barcode', $request->barcode)->first();
        }

        $cart = session('stock_in_cart', []);

        return view('stock.add', [
            'item'    => $item,
            'barcode' => $request->barcode,
            'cart'    => $cart,
        ]);
    }

    // Tambah 1 barang ke keranjang (BELUM update stok)
    public function process(Request $request)
    {
        $data = $request->validate([
            'barcode' => 'required|string',
            'jumlah'  => 'required|integer|min:1',
        ]);

        $item = Item::where('barcode', $data['barcode'])->first();

        if (! $item) {
            return back()
                ->withInput()
                ->withErrors(['barcode' => 'Barang dengan barcode ini tidak ditemukan.']);
        }

        $cart = session('stock_in_cart', []);

        $key = $item->id;

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $data['jumlah'];
        } else {
            $cart[$key] = [
                'item_id'     => $item->id,
                'barcode'     => $item->barcode,
                'kode_barang' => $item->kode_barang,
                'nama_barang' => $item->nama_barang,
                'qty'         => $data['jumlah'],
            ];
        }

        session(['stock_in_cart' => $cart]);

        return redirect()->route('stock.form')
            ->with('success', 'Barang ditambahkan ke daftar, stok belum diupdate.');
    }

    // Simpan semua dari keranjang: BARU update stok + riwayat
    public function commit()
    {
        $cart = session('stock_in_cart', []);

        if (empty($cart)) {
            return redirect()->route('stock.form')
                ->with('warning', 'Daftar barang masih kosong.');
        }

        DB::transaction(function () use ($cart) {
            foreach ($cart as $row) {
                $item = Item::findOrFail($row['item_id']);

                // tambah stok
                $item->stok += $row['qty'];
                $item->save();

                // catat riwayat stok MASUK
                StockMovement::create([
                    'item_id' => $item->id,
                    'type'    => 'in',
                    'qty'     => $row['qty'],
                    'note'    => 'Tambah stok',
                ]);
            }
        });

        session()->forget('stock_in_cart');

        return redirect()->route('dashboard')
            ->with('success', 'Semua stok barang dalam daftar berhasil ditambahkan.');
    }

    // Kosongkan keranjang masuk
    public function clear()
    {
        session()->forget('stock_in_cart');

        return redirect()->route('stock.form')
            ->with('success', 'Daftar barang dikosongkan.');
    }

    // ================== RETUR / PENGURANGAN STOK (KELUAR) ==================

    // Tampilkan form retur + daftar keranjang retur
    public function showReturForm(Request $request)
    {
        $item = null;

        if ($request->filled('barcode')) {
            $item = Item::where('barcode', $request->barcode)->first();
        }

        $cartRetur = session('stock_out_cart', []);

        return view('stock.retur', [
            'item'      => $item,
            'barcode'   => $request->barcode,
            'cartRetur' => $cartRetur,
        ]);
    }

    // Tambah 1 barang ke keranjang retur (BELUM mengurangi stok)
    public function processRetur(Request $request)
    {
        $data = $request->validate([
            'barcode' => 'required|string',
            'jumlah'  => 'required|integer|min:1',
        ]);

        $item = Item::where('barcode', $data['barcode'])->first();

        if (! $item) {
            return back()
                ->withInput()
                ->withErrors(['barcode' => 'Barang dengan barcode ini tidak ditemukan.']);
        }

        $cartRetur = session('stock_out_cart', []);

        $key = $item->id;

        if (isset($cartRetur[$key])) {
            $cartRetur[$key]['qty'] += $data['jumlah'];
        } else {
            $cartRetur[$key] = [
                'item_id'     => $item->id,
                'barcode'     => $item->barcode,
                'kode_barang' => $item->kode_barang,
                'nama_barang' => $item->nama_barang,
                'qty'         => $data['jumlah'],
            ];
        }

        session(['stock_out_cart' => $cartRetur]);

        return redirect()->route('stock.retur')
            ->with('success', 'Barang ditambahkan ke daftar retur, stok belum berkurang.');
    }
// Proses semua barang di keranjang retur: kurangi stok + catat riwayat
public function commitRetur()
{
    $cartRetur = session('stock_out_cart', []);

    // kalau keranjang kosong
    if (empty($cartRetur)) {
        return redirect()->route('stock.retur')
            ->with('warning', 'Daftar retur masih kosong.');
    }

    // 1. Cek stok dulu (di luar transaction)
    foreach ($cartRetur as $row) {
        $item = Item::findOrFail($row['item_id']);

        if ($item->stok < $row['qty']) {
            return redirect()->route('stock.retur')
                ->with(
                    'warning',
                    "Stok {$item->nama_barang} tidak mencukupi untuk retur. Stok tersedia: {$item->stok}."
                );
        }
    }

    // 2. Kalau semua cukup, baru proses pengurangan + riwayat
    DB::transaction(function () use ($cartRetur) {
        foreach ($cartRetur as $row) {
            $item = Item::findOrFail($row['item_id']);

            // kurangi stok
            $item->stok -= $row['qty'];
            $item->save();

            // catat riwayat stok KELUAR
            StockMovement::create([
                'item_id' => $item->id,
                'type'    => 'out',
                'qty'     => $row['qty'],
                'note'    => 'Retur',
            ]);
        }
    });

    // kosongkan keranjang retur
    session()->forget('stock_out_cart');

    return redirect()->route('dashboard')
        ->with('success', 'Semua retur berhasil diproses dan stok sudah dikurangi.');
}

// Kosongkan keranjang retur
public function clearRetur()
{
    session()->forget('stock_out_cart');

    return redirect()->route('stock.retur')
        ->with('success', 'Daftar retur dikosongkan.');
}
}