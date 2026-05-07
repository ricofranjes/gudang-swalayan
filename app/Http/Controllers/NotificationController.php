<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Models\Notification;
use App\Models\Request as StockRequest;

class NotificationController extends Controller
{
    // Kepala Gudang - View unread notifications only (WhatsApp style)
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->with(['request.user', 'request.item'])
            ->latest()
            ->get();

        return view('notifications.index', compact('notifications'));
    }
    
    // Kepala Gudang - View pending requests (from notifications)
    public function pendingRequests()
    {
        $requests = StockRequest::with(['user', 'item'])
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
        
        return redirect()->route('notifications.index')->with('success', 'Notifikasi ditandai sebagai dibaca.');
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
    
    // Get unread notifications count (for AJAX)
    public function unreadCount()
    {
        $count = auth()->user()->unreadNotificationsCount();
        
        return response()->json(['count' => $count]);
    }

    // Manual trigger auto-deduct near expiry
    public function triggerAutoDeduct()
    {
        $exitCode = Artisan::call('expiry:auto-deduct', ['--user_id' => auth()->id()]);
        $output = Artisan::output();

        if ($exitCode === 0) {
            return redirect()->route('notifications.index')
                ->with('success', 'Auto-deduct selesai. ' . $output);
        }

        return redirect()->route('notifications.index')
            ->with('error', 'Terjadi kesalahan: ' . $output);
    }
}
