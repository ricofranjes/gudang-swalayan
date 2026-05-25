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
    public function create(Request $request)
    {
        $categories = \App\Models\Category::orderBy('name')->get();

        $items = collect();
        $selectedCategory = $request->category_id;

        // Filter by category if selected - Force selection
        if ($selectedCategory) {
            $items = Item::with('category')
                ->where('category_id', $selectedCategory)
                ->orderBy('nama_barang')
                ->get();
        }

        return view('requests.create', compact('items', 'categories', 'selectedCategory'));
    }
    
    // User Biasa - Submit Request
    public function store(Request $request)
    {
        $request->validate([
            'no_permintaan' => 'required|string',
            'divisi' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity_requested' => 'nullable|integer|min:0',
            'notes' => 'nullable|string|max:255'
        ]);

        $itemsData = $request->input('items', []);
        
        $kepalaGudangs = User::whereHas('role', function($query) {
            $query->where('name', 'kepala_gudang');
        })->get();

        // Validate first if there is any data and check stock
        $validItems = [];
        foreach ($itemsData as $itemData) {
            if (!empty($itemData['quantity_requested']) && $itemData['quantity_requested'] > 0) {
                // Fetch current stock from system
                $item = Item::find($itemData['item_id']);
                if (!$item) continue;

                $currentStock = $item->getCurrentStock();
                if ($itemData['quantity_requested'] > $currentStock) {
                    return back()->with('error', "Stok tidak mencukupi untuk {$item->nama_barang}. (Tersedia: {$currentStock})")
                                 ->withInput();
                }

                $validItems[] = $itemData;
            }
        }

        if (empty($validItems)) {
            return back()->with('error', 'Minimal satu barang harus diisi jumlah permintaannya.')
                         ->withInput();
        }

        // Create Parent Request
        $stockRequest = StockRequest::create([
            'no_permintaan' => $request->no_permintaan,
            'user_id' => auth()->id(),
            'divisi' => $request->divisi,
            'notes' => $request->notes,
            'status' => 'pending'
        ]);

        // Create Items
        foreach ($validItems as $itemData) {
            $item = Item::find($itemData['item_id']);
            \App\Models\RequestItem::create([
                'request_id' => $stockRequest->id,
                'item_id' => $itemData['item_id'],
                'system_stock' => $item ? $item->getCurrentStock() : 0,
                'quantity_requested' => $itemData['quantity_requested'],
            ]);
        }
        
        // Notify Kepala Gudang
        $itemCount = count($validItems);
        foreach ($kepalaGudangs as $kepalaGudang) {
            Notification::createForUser(
                $kepalaGudang->id,
                'Permintaan Barang Baru',
                auth()->user()->name . ' mengajukan permintaan untuk ' . $itemCount . ' jenis barang. (No: ' . $stockRequest->no_permintaan . ')',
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
            ->with(['user', 'items.item.category', 'approvedBy'])
            ->latest()
            ->get();
            
        return view('requests.my', compact('requests'));
    }

    // User Biasa - Show detail of one request
    public function show($id)
    {
        $stockRequest = StockRequest::with(['user', 'items.item.category', 'approvedBy'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('requests.show', compact('stockRequest'));
    }

    // User Biasa - Show detail in modal (AJAX)
    public function showModal($id)
    {
        $stockRequest = StockRequest::with(['user', 'items.item.category', 'approvedBy'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('requests.partials.detail-content', compact('stockRequest'));
    }
    
    // Kepala Gudang - All Requests
    public function index(Request $request)
    {
        $query = StockRequest::with(['user', 'items.item'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->get();
        $pendingCount = StockRequest::where('status', 'pending')->count();
            
        return view('requests.index', compact('requests', 'pendingCount'));
    }

    // Kepala Gudang - Detail Request
    public function detail($id)
    {
        $stockRequest = StockRequest::with(['user', 'items.item.category', 'approvedBy'])
            ->findOrFail($id);

        // Mark notification as read when viewed
        Notification::where('request_id', $stockRequest->id)
            ->where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('requests.detail', compact('stockRequest'));
    }
    
    // Kepala Gudang - Approve
    public function approve(StockRequest $stockRequest)
    {
        // Load relationship untuk memastikan item tersedia
        $stockRequest->load('items.item');
        
        if ($stockRequest->items->isEmpty()) {
            return back()->with('error', 'Permintaan ini tidak memiliki detail barang.');
        }

        // Cek stok tersedia untuk SEMUA item
        foreach ($stockRequest->items as $reqItem) {
            $item = $reqItem->item;
            if (!$item) {
                return back()->with('error', 'Salah satu barang tidak ditemukan.');
            }

            $currentStock = (int) $item->getCurrentStock();
            if ($currentStock < $reqItem->quantity_requested) {
                return back()->with('error', 'Stok tidak mencukupi untuk ' . $item->nama_barang . '. (Stok tersedia: ' . $currentStock . ' ' . $item->satuan . ')');
            }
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
            'Permintaan nomor ' . $stockRequest->no_permintaan . ' telah disetujui.',
            'request_approved',
            $stockRequest->id
        );

        // Notify Staf Gudang to prepare goods
        $stafGudangs = User::whereHas('role', function($query) {
            $query->where('name', 'staf_gudang');
        })->get();

        foreach ($stafGudangs as $staf) {
            Notification::createForUser(
                $staf->id,
                'Siapkan Barang (Permintaan Baru)',
                'Permintaan ' . $stockRequest->no_permintaan . ' telah disetujui. Silakan siapkan barang untuk ' . $stockRequest->user->name . '.',
                'prepare_goods',
                $stockRequest->id
            );
        }
        
        return back()->with('success', 'Permintaan disetujui dan stok telah dikurangi.');
    }
    
    // Kepala Gudang - Reject
    public function reject(Request $request, StockRequest $stockRequest)
    {
        $data = $request->validate([
            'rejection_reason' => 'required|string|max:255'
        ]);
        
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
            'Permintaan nomor ' . $stockRequest->no_permintaan . ' ditolak. Alasan: ' . $data['rejection_reason'],
            'request_rejected',
            $stockRequest->id
        );
        
        return back()->with('success', 'Permintaan ditolak.');
    }

    public function complete(StockRequest $stockRequest)
    {
        if ($stockRequest->status !== 'approved') {
            return back()->with('error', 'Hanya permintaan yang sudah disetujui yang dapat diselesaikan.');
        }

        $stockRequest->complete();

        // Tandai notifikasi 'prepare_goods' sebagai sudah dibaca agar badge count berkurang
        \App\Models\Notification::where('request_id', $stockRequest->id)
            ->where('type', 'prepare_goods')
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        // Notifikasi ke user yang request (jika yang menyelesaikan adalah staf/kepala)
        if (auth()->id() !== $stockRequest->user_id) {
            \App\Models\Notification::createForUser(
                $stockRequest->user_id,
                'Barang Siap Diambil/Diterima',
                'Permintaan nomor ' . $stockRequest->no_permintaan . ' telah diselesaikan oleh tim gudang.',
                'request_completed',
                $stockRequest->id
            );
        }

        return back()->with('success', 'Permintaan barang telah diselesaikan.');
    }
}
