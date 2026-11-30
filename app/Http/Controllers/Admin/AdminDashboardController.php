<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\ReservationExtension;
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
        // Mode Semua Reservasi aktif jika tidak ada parameter date atau jika parameter mode === 'all'
        $showAll = ! $request->filled('date') || $request->query('mode') === 'all';
        $selectedDate = $request->query('date', now()->toDateString());

        try {
            $parsedDate = Carbon::parse($selectedDate);
            $selectedDate = $parsedDate->format('Y-m-d');
        } catch (\Exception $e) {
            $selectedDate = now()->toDateString();
            $parsedDate = Carbon::parse($selectedDate);
        }

        $formattedDate = $parsedDate->translatedFormat('d F Y');

        if ($showAll) {
            // Mode Semua Reservasi: seluruh jadwal reservasi diurutkan dari yang terbaru
            $schedules = Reservation::with(['studio', 'user'])
                ->orderByDesc('reservation_date')
                ->orderByDesc('start_time')
                ->get();

            $reservationsCount = Reservation::where('status', '!=', 'dibatalkan')->count();
            $bookedHours = (int) Reservation::where('status', '!=', 'dibatalkan')->sum('duration_hours');
            $receivedPayments = (int) Reservation::where('payment_status', 'lunas')->sum('total_price');
        } else {
            // Mode Filter Tanggal: jadwal khusus pada tanggal yang dipilih
            $schedules = Reservation::with(['studio', 'user'])
                ->whereDate('reservation_date', $selectedDate)
                ->orderBy('start_time')
                ->get();

            $reservationsCount = Reservation::whereDate('reservation_date', $selectedDate)
                ->where('status', '!=', 'dibatalkan')
                ->count();
            $bookedHours = (int) Reservation::whereDate('reservation_date', $selectedDate)
                ->where('status', '!=', 'dibatalkan')
                ->sum('duration_hours');
            $receivedPayments = (int) Reservation::whereDate('reservation_date', $selectedDate)
                ->where('payment_status', 'lunas')
                ->sum('total_price');
        }

        $pendingExtensionsCount = ReservationExtension::where('status', 'menunggu')->count();

        // Permintaan Perpanjangan Tertunda Terbaru
        $latestPendingExtension = ReservationExtension::with(['reservation.studio', 'reservation.user'])
            ->where('status', 'menunggu')
            ->latest()
            ->first();

        // Variabel penunjang view
        $dailySchedules = $schedules;
        $reservationsToday = $reservationsCount;

        return view('admin.dashboard', compact(
            'showAll',
            'selectedDate',
            'formattedDate',
            'reservationsCount',
            'reservationsToday',
            'bookedHours',
            'receivedPayments',
            'pendingExtensionsCount',
            'schedules',
            'dailySchedules',
            'latestPendingExtension'
        ));
    }
}
