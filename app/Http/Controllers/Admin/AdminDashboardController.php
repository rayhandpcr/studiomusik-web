<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\ReservationExtension;
use App\Models\Studio;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display admin operational dashboard.
     */
    public function index(Request $request): View
    {
        $selectedDate = $request->query('date');

        if (! $selectedDate) {
            $hasToday = Reservation::whereDate('reservation_date', now()->toDateString())->exists();
            if (! $hasToday) {
                $nearest = Reservation::orderBy('reservation_date', 'desc')->first();
                $selectedDate = $nearest && $nearest->reservation_date
                    ? $nearest->reservation_date->format('Y-m-d')
                    : now()->toDateString();
            } else {
                $selectedDate = now()->toDateString();
            }
        }

        try {
            $parsedDate = Carbon::parse($selectedDate);
            $selectedDate = $parsedDate->format('Y-m-d');
        } catch (\Exception $e) {
            $selectedDate = now()->toDateString();
            $parsedDate = Carbon::parse($selectedDate);
        }

        // 4 Kartu Ringkasan
        $reservationsToday = Reservation::whereDate('reservation_date', $selectedDate)
            ->where('status', '!=', 'dibatalkan')
            ->count();

        $bookedHours = (int) Reservation::whereDate('reservation_date', $selectedDate)
            ->where('status', '!=', 'dibatalkan')
            ->sum('duration_hours');

        $receivedPayments = (int) Reservation::whereDate('reservation_date', $selectedDate)
            ->where('payment_status', 'lunas')
            ->sum('total_price');

        $pendingExtensionsCount = ReservationExtension::where('status', 'menunggu')->count();

        // Jadwal Harian
        $dailySchedules = Reservation::with(['studio', 'user'])
            ->whereDate('reservation_date', $selectedDate)
            ->orderBy('start_time')
            ->get();

        // Permintaan Perpanjangan Tertunda Terbaru
        $latestPendingExtension = ReservationExtension::with(['reservation.studio', 'reservation.user'])
            ->where('status', 'menunggu')
            ->latest()
            ->first();

        // Akses Cepat Stats
        $activeStudiosCount = Studio::where('status', 'aktif')->count();
        $totalUsersCount = User::count();

        $formattedDate = $parsedDate->translatedFormat('d F Y');

        return view('admin.dashboard', compact(
            'selectedDate',
            'formattedDate',
            'reservationsToday',
            'bookedHours',
            'receivedPayments',
            'pendingExtensionsCount',
            'dailySchedules',
            'latestPendingExtension',
            'activeStudiosCount',
            'totalUsersCount'
        ));
    }
}
