<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerNotification;
use App\Models\Reservation;
use App\Models\Studio;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminReservationController extends Controller
{
    /**
     * Display a listing of reservations.
     */
    public function index(Request $request): View
    {
        $query = Reservation::with(['user', 'studio']);

        // Filter Pencarian (ID booking atau nama pelanggan)
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter Tanggal
        if ($date = $request->input('date')) {
            if ($date !== 'semua' && $date !== '') {
                $query->whereDate('reservation_date', $date);
            }
        }

        // Filter Status Reservasi
        if ($status = $request->input('status')) {
            if (in_array($status, ['dikonfirmasi', 'menunggu_bayar', 'selesai', 'dibatalkan'])) {
                $query->where('status', $status);
            }
        }

        $reservations = $query->orderByDesc('reservation_date')
            ->orderByDesc('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Show the form for creating a new reservation.
     */
    public function create(): View
    {
        $studios = Studio::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $duration = 2;

        return view('admin.reservations.create', compact('studios', 'users', 'duration'));
    }

    /**
     * Store a newly created reservation in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'studio_id' => 'required|exists:studios,id',
            'reservation_date' => 'required|date',
            'start_time' => 'required|string',
            'end_time' => 'required|string',
            'status' => 'required|in:dikonfirmasi,menunggu_bayar,selesai,dibatalkan',
            'payment_status' => 'required|in:lunas,belum_bayar',
            'payment_method' => 'nullable|string',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $studio = Studio::findOrFail($validated['studio_id']);
        $startH = (int) explode('.', str_replace(':', '.', $validated['start_time']))[0];
        $endH = (int) explode('.', str_replace(':', '.', $validated['end_time']))[0];

        if ($endH <= $startH) {
            return back()->withInput()->with('error', 'Jam selesai harus lebih besar dari jam mulai.');
        }

        $duration = max(1, $endH - $startH);
        $totalPrice = (int) ($duration * $studio->price_per_hour);

        // Generate nomor booking berurutan format Studio-001
        $nextNumber = (int) Reservation::max('id') + 1;
        $bookingCode = 'Studio-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        while (Reservation::where('booking_code', $bookingCode)->exists()) {
            $nextNumber++;
            $bookingCode = 'Studio-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        }

        $paidAt = $validated['payment_status'] === 'lunas' ? now() : null;

        $reservation = Reservation::create([
            'booking_code' => $bookingCode,
            'user_id' => $validated['user_id'],
            'studio_id' => $studio->id,
            'reservation_date' => $validated['reservation_date'],
            'start_time' => sprintf('%02d.00', $startH),
            'end_time' => sprintf('%02d.00', $endH),
            'duration_hours' => $duration,
            'total_price' => $totalPrice,
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'] ?? 'Transfer bank',
            'paid_at' => $paidAt,
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        // Kirim notifikasi jika dikonfirmasi
        if ($reservation->status === 'dikonfirmasi') {
            CustomerNotification::create([
                'user_id' => $reservation->user_id,
                'reservation_id' => $reservation->id,
                'title' => "Reservasi Dibuat & Dikonfirmasi ({$reservation->booking_code})",
                'message' => "Reservasi Anda di {$studio->name} pada {$reservation->reservation_date->translatedFormat('d M Y')} jam {$reservation->start_time}–{$reservation->end_time} telah dibuat dan dikonfirmasi oleh admin.",
                'type' => 'reservation_confirmed',
                'is_read' => false,
                'send_at' => now(),
            ]);
        }

        return redirect()->route('admin.reservations.index')
            ->with('success', "Reservasi baru {$reservation->booking_code} berhasil ditambahkan!");
    }

    /**
     * Show the form for editing the specified reservation.
     */
    public function edit(Reservation $reservation): View
    {
        $reservation->load(['user', 'studio']);
        $studios = Studio::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        $startH = (int) explode('.', str_replace(':', '.', $reservation->start_time))[0];
        $endH = (int) explode('.', str_replace(':', '.', $reservation->end_time))[0];
        $duration = max(1, $endH - $startH);

        return view('admin.reservations.edit', compact(
            'reservation',
            'studios',
            'users',
            'duration'
        ));
    }

    /**
     * Update the specified reservation in storage.
     */
    public function update(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'studio_id' => 'required|exists:studios,id',
            'reservation_date' => 'required|date',
            'start_time' => 'required|string',
            'end_time' => 'required|string',
            'status' => 'required|in:dikonfirmasi,menunggu_bayar,selesai,dibatalkan',
            'payment_status' => 'required|in:lunas,belum_bayar',
            'payment_method' => 'nullable|string',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $studio = Studio::findOrFail($validated['studio_id']);
        $startH = (int) explode('.', str_replace(':', '.', $validated['start_time']))[0];
        $endH = (int) explode('.', str_replace(':', '.', $validated['end_time']))[0];

        if ($endH <= $startH) {
            return back()->withInput()->with('error', 'Jam selesai harus lebih besar dari jam mulai.');
        }

        $duration = max(1, $endH - $startH);
        $totalPrice = (int) ($duration * $studio->price_per_hour);

        $paidAt = $reservation->paid_at;
        if ($validated['payment_status'] === 'lunas' && ! $paidAt) {
            $paidAt = now();
        }

        $reservation->update([
            'user_id' => $validated['user_id'],
            'studio_id' => $studio->id,
            'reservation_date' => $validated['reservation_date'],
            'start_time' => sprintf('%02d.00', $startH),
            'end_time' => sprintf('%02d.00', $endH),
            'duration_hours' => $duration,
            'total_price' => $totalPrice,
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'] ?? $reservation->payment_method,
            'paid_at' => $paidAt,
            'admin_notes' => $validated['admin_notes'] ?? $reservation->admin_notes,
        ]);

        // Kirim notifikasi jika status pembayaran atau reservasi diperbarui
        CustomerNotification::create([
            'user_id' => $reservation->user_id,
            'reservation_id' => $reservation->id,
            'title' => "Pembaruan Reservasi ({$reservation->booking_code})",
            'message' => "Detail reservasi Anda di {$studio->name} telah diperbarui oleh admin. Jadwal: {$reservation->start_time}–{$reservation->end_time}, Status: {$reservation->status_label}.",
            'type' => 'reservation_confirmed',
            'is_read' => false,
            'send_at' => now(),
        ]);

        return redirect()->route('admin.reservations.index')
            ->with('success', "Perubahan data reservasi {$reservation->booking_code} berhasil disimpan!");
    }

    /**
     * Direct verification of reservation payment.
     */
    public function verify(Reservation $reservation): RedirectResponse
    {
        $adminName = auth()->user()->name ?? 'Admin';
        $timestamp = now()->translatedFormat('d M Y H.i') . ' WIB';
        $note = "Pembayaran diverifikasi oleh {$adminName} pada {$timestamp}.";

        $reservation->update([
            'payment_status' => 'lunas',
            'status' => 'dikonfirmasi',
            'paid_at' => now(),
            'admin_notes' => trim(($reservation->admin_notes ? $reservation->admin_notes . "\n" : '') . $note),
        ]);

        // Buat notifikasi untuk pelanggan
        CustomerNotification::create([
            'user_id' => $reservation->user_id,
            'reservation_id' => $reservation->id,
            'title' => "Pembayaran Terverifikasi ({$reservation->booking_code})",
            'message' => "Pembayaran Anda sebesar Rp" . number_format($reservation->total_price, 0, ',', '.') . " untuk reservasi {$reservation->booking_code} di {$reservation->studio?->name} telah diverifikasi oleh admin. Status reservasi kini dikonfirmasi.",
            'type' => 'payment_verified',
            'is_read' => false,
            'send_at' => now(),
        ]);

        return back()->with('success', "Pembayaran reservasi {$reservation->booking_code} berhasil diverifikasi!");
    }

    /**
     * AJAX Check availability of studio schedule.
     */
    public function checkAvailability(Request $request): JsonResponse
    {
        $studioId = (int) $request->query('studio_id');
        $date = $request->query('reservation_date');
        $startTime = $request->query('start_time');
        $endTime = $request->query('end_time');
        $excludeId = (int) $request->query('exclude_id', 0);

        if (! $studioId || ! $date || ! $startTime || ! $endTime) {
            return response()->json([
                'available' => false,
                'message' => 'Parameter studio, tanggal, dan jam belum lengkap.',
            ]);
        }

        $reqStart = (int) explode('.', str_replace(':', '.', $startTime))[0];
        $reqEnd = (int) explode('.', str_replace(':', '.', $endTime))[0];

        if ($reqEnd <= $reqStart) {
            return response()->json([
                'available' => false,
                'message' => 'Jam selesai harus lebih besar dari jam mulai.',
            ]);
        }

        $conflicts = Reservation::where('studio_id', $studioId)
            ->whereDate('reservation_date', $date)
            ->where('id', '!=', $excludeId)
            ->where('status', '!=', 'dibatalkan')
            ->get();

        $hasConflict = false;
        $conflictDetails = [];

        foreach ($conflicts as $exist) {
            $exStart = (int) explode('.', str_replace(':', '.', $exist->start_time))[0];
            $exEnd = (int) explode('.', str_replace(':', '.', $exist->end_time))[0];

            if ($reqStart < $exEnd && $reqEnd > $exStart) {
                $hasConflict = true;
                $conflictDetails[] = [
                    'booking_code' => $exist->booking_code,
                    'slot' => "{$exist->start_time}–{$exist->end_time}",
                    'user' => $exist->user?->name ?? 'Pelanggan lain',
                ];
            }
        }

        if ($hasConflict) {
            $first = $conflictDetails[0];
            return response()->json([
                'available' => false,
                'message' => "Bentrok dengan reservasi {$first['booking_code']} ({$first['slot']}).",
                'conflicts' => $conflictDetails,
            ]);
        }

        return response()->json([
            'available' => true,
            'message' => "Jadwal {$startTime}–{$endTime} pada tanggal tersebut tersedia!",
        ]);
    }
}
