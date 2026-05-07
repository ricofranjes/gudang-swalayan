<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Request as StockRequest;
use App\Models\Notification;
use App\Models\User;

class RequestController extends Controller
{
    // User Biasa - List Barang untuk Request
    public function create()
    {
        // Get all items (tanpa filter stok)
        $items = Item::with('category')->get();
        
        return view('requests.create', compact('items'));
    }
    
    // User Biasa - Form Quantity untuk barang yang dipilih
    public function form(Item $item)
    {
        return view('requests.form', compact('item'));
    }
    
    // User Biasa - Submit Request
    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity_requested' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255'
        ]);
        
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';
        
        $stockRequest = StockRequest::create($data);
        
        // Buat notifikasi untuk semua Kepala Gudang
        $kepalaGudangs = User::whereHas('role', function($query) {
            $query->where('name', 'kepala_gudang');
        })->get();
        
        foreach ($kepalaGudangs as $kepalaGudang) {
            Notification::createForUser(
                $kepalaGudang->id,
                'Permintaan Barang Baru',
                auth()->user()->name . ' mengajukan permintaan ' . $stockRequest->item->nama_barang . ' (' . $stockRequest->quantity_requested . ' ' . $stockRequest->item->satuan . ')',
                'request_pending',
                $stockRequest->id
            );
        }
        
        return redirect()->route('requests.my')
            ->with('success', 'Permintaan barang berhasil diajukan.');
    }
    
    // User Biasa - My Requests
    public function myRequests()
    {
        $requests = StockRequest::where('user_id', auth()->id())
            ->with(['item', 'approvedBy'])
            ->latest()
            ->get();
            
        return view('requests.my', compact('requests'));
    }
    
    // Kepala Gudang - All Requests
    public function index()
    {
        $requests = StockRequest::with(['user', 'item'])
            ->where('status', 'pending')
            ->latest()
            ->get();
            
        return view('requests.index', compact('requests'));
    }
    
    // Kepala Gudang - Approve
    public function approve(StockRequest $stockRequest)
    {
        // Load relationship untuk memastikan item tersedia
        $stockRequest->load('item');
        
        // Cek apakah item ada
        if (!$stockRequest->item) {
            return back()->with('error', 'Barang tidak ditemukan.');
        }
        
        // Cek stok tersedia (sumber kebenaran: agregasi stock_movements)
        $currentStock = (int) $stockRequest->item->getCurrentStock();
        if ($currentStock < $stockRequest->quantity_requested) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $currentStock . ' ' . $stockRequest->item->satuan);
        }
        
        // Approve request
        $stockRequest->approve(auth()->id());
        
        // Tandai notifikasi terkait sebagai sudah dibaca (biar hilang dari list)
        Notification::where('request_id', $stockRequest->id)
            ->where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
        
        // Notifikasi ke user yang request
        Notification::createForUser(
            $stockRequest->user_id,
            'Permintaan Disetujui',
            'Permintaan ' . $stockRequest->item->nama_barang . ' (' . $stockRequest->quantity_requested . ' ' . $stockRequest->item->satuan . ') telah disetujui.',
            'request_approved',
            $stockRequest->id
        );
        
        return back()->with('success', 'Permintaan disetujui dan stok telah dikurangi.');
    }
    
    // Kepala Gudang - Reject
    public function reject(Request $request, StockRequest $stockRequest)
    {
        $data = $request->validate([
            'rejection_reason' => 'required|string|max:255'
        ]);
        
        // Load relationship untuk memastikan item tersedia
        $stockRequest->load('item');
        
        // Cek apakah item ada
        if (!$stockRequest->item) {
            return back()->with('error', 'Barang tidak ditemukan.');
        }
        
        $stockRequest->reject($data['rejection_reason']);
        
        // Tandai notifikasi terkait sebagai sudah dibaca (biar hilang dari list)
        Notification::where('request_id', $stockRequest->id)
            ->where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
        
        // Notifikasi ke user yang request
        Notification::createForUser(
            $stockRequest->user_id,
            'Permintaan Ditolak',
            'Permintaan ' . $stockRequest->item->nama_barang . ' (' . $stockRequest->quantity_requested . ' ' . $stockRequest->item->satuan . ') ditolak. Alasan: ' . $data['rejection_reason'],
            'request_rejected',
            $stockRequest->id
        );
        
        return back()->with('success', 'Permintaan ditolak.');
    }
}
