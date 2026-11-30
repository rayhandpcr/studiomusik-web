<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerNotification;
use App\Models\ReservationExtension;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminNotificationController extends Controller
{
    /**
     * Display a listing of admin notifications.
     */
    public function index(Request $request): View
    {
        $adminId = auth()->id();
        $filter = $request->query('filter', 'all');

        $query = CustomerNotification::with(['user', 'reservation.studio'])
            ->where('user_id', $adminId);

        if ($filter === 'unread') {
            $query->where('is_read', false);
        }

        $notifications = $query->latest()->paginate(10)->withQueryString();

        $unreadCount = CustomerNotification::where('user_id', $adminId)
            ->where('is_read', false)
            ->count();

        $totalCount = CustomerNotification::where('user_id', $adminId)->count();
        $pendingExtensionsCount = ReservationExtension::where('status', 'menunggu')->count();

        return view('admin.notifications.index', compact(
            'notifications',
            'filter',
            'unreadCount',
            'totalCount',
            'pendingExtensionsCount'
        ));
    }

    /**
     * Mark all notifications as read for current admin.
     */
    public function markAllRead(): RedirectResponse
    {
        CustomerNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi berhasil ditandai telah dibaca.');
    }

    /**
     * Mark a single notification as read.
     */
    public function markAsRead(CustomerNotification $notification): RedirectResponse
    {
        if ($notification->user_id === auth()->id()) {
            $notification->update(['is_read' => true]);
        }

        return back();
    }
}
