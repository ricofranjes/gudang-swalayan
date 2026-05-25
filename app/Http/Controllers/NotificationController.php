<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Models\Notification;
use App\Models\Request as StockRequest;
use App\Models\StockBatch;

class NotificationController extends Controller
{
    // Kepala Gudang - View unread notifications only (WhatsApp style)
    public function index(Request $request)
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->with(['request.user', 'request.items.item'])
            ->latest()
            ->get();

        // Requests data for table
        $query = StockRequest::with(['user', 'items'])->latest();
        
        if (auth()->user()->isPegawai()) {
            $query->where('user_id', auth()->id());
        } elseif (auth()->user()->isStafGudang()) {
            // Staf Gudang sees approved and completed requests (to prepare and as history) and their own requests
            $query->where(function($q) {
                $q->whereIn('status', ['approved', 'completed'])
                  ->orWhere('user_id', auth()->id());
            });
        }
        // Kepala Gudang sees everything (default query)

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $requests = $query->get();
        
        $pendingCount = 0;
        if (auth()->user()->isKepalaGudang()) {
            $pendingCount = StockRequest::where('status', 'pending')->count();
        }

        return view('notifications.index', compact('notifications', 'requests', 'pendingCount'));
    }
    
    // Kepala Gudang - View pending requests (from notifications)
    public function pendingRequests()
    {
        $requests = StockRequest::with(['user', 'items.item'])
            ->where('status', 'pending')
            ->latest()
            ->get();
            
        return view('notifications.pending', compact('requests'));
    }
    
    // Mark notification as read
    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }
        
        $notification->update(['is_read' => true, 'read_at' => now()]);
        
        return back()->with('success', 'Notifikasi ditandai sebagai dibaca.');
    }
    
    // Mark all notifications as read
    public function markAllAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
            
        return back()->with('success', 'Semua notifikasi ditandai sebagai dibaca.');
    }

    // Mark opname notification as read (AJAX)
    public function markOpnameAsRead($opnameId)
    {
        Notification::where('user_id', auth()->id())
            ->whereIn('type', ['stock_opname_submitted', 'auto_deduct_near_expiry'])
            ->where('extra', 'like', '%"opname_id":' . $opnameId . '%')
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json(['success' => true]);
    }
    
    // Get unread notifications count (for AJAX)
    public function unreadCount()
    {
        $count = auth()->user()->unreadNotificationsCount();
        
        return response()->json(['count' => $count]);
    }

    // System expired notifications
    public function systemExpired(Request $request)
    {
        // Query untuk menampilkan data Stok Opname yang dilakukan sistem otomatis
        $systemActions = \App\Models\StockOpname::with(['user', 'category', 'items.item', 'items.item.supplier'])
            ->where('title', 'like', 'Sistem%')
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan tanggal pelaksanaan
        if ($request->filled('from')) {
            $systemActions->whereDate('tanggal_pelaksanaan', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $systemActions->whereDate('tanggal_pelaksanaan', '<=', $request->to);
        }

        // Filter berdasarkan supplier (mencari StockOpname yang memiliki item dari supplier tersebut)
        if ($request->filled('supplier_id')) {
            $systemActions->whereHas('items.item', function($q) use ($request) {
                $q->where('supplier_id', $request->supplier_id);
            });
        }

        $systemActions = $systemActions->paginate(50);

        // Get suppliers for filter
        $suppliers = \App\Models\Supplier::orderBy('nama_supplier')->get();

        return view('notifications.system-expired', compact('systemActions', 'suppliers'));
    }

    // Show detail for a specific system expired action (Now using StockOpname)
    public function showExpired(\App\Models\StockOpname $movement)
    {
        $movement->load(['items.item', 'category', 'user']);
        return view('notifications.show-expired', compact('movement'));
    }

    // Manual trigger auto-deduct near expiry
    public function triggerAutoDeduct()
    {
        $exitCode = Artisan::call('expiry:auto-deduct', ['--user_id' => auth()->id()]);
        $output = Artisan::output();
        
        if ($exitCode === 0) {
            return redirect()->route('notifications.system.expired')
                ->with('success', 'Auto-deduct selesai. ' . $output);
        }

        return redirect()->route('notifications.system.expired')
            ->with('error', 'Terjadi kesalahan: ' . $output);
    }
}
