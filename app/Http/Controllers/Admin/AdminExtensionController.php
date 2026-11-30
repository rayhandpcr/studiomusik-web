<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerNotification;
use App\Models\Reservation;
use App\Models\ReservationExtension;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminExtensionController extends Controller
{
    /**
     * Display a listing of reservation extensions queue.
     */
    public function index(Request $request): View
    {
        $query = ReservationExtension::with(['reservation.studio', 'reservation.user', 'approver']);

        // Filter Status
        $status = $request->input('status', 'menunggu');
        if ($status !== 'semua' && in_array($status, ['menunggu', 'disetujui', 'ditolak'])) {
            $query->where('status', $status);
        }

        // Pencarian ID Reservasi
        if ($search = $request->input('search')) {
            $query->whereHas('reservation', function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $extensions = $query->latest()->paginate(10)->withQueryString();

        // Pengajuan Terpilih
        $selectedId = $request->query('selected');
        $selectedExtension = null;

        if ($selectedId) {
            $selectedExtension = ReservationExtension::with(['reservation.studio', 'reservation.user', 'approver'])->find($selectedId);
        }

        if (! $selectedExtension && $extensions->isNotEmpty()) {
            $selectedExtension = $extensions->first();
        }

        // Cek bentrok jadwal untuk pengajuan yang dipilih
        $hasConflict = false;
        $conflictingReservation = null;
        $altHours = 1;

        if ($selectedExtension && $selectedExtension->reservation) {
            $res = $selectedExtension->reservation;
            $startExt = (int) explode('.', str_replace(':', '.', $res->end_time))[0];
            $endExt = (int) explode('.', str_replace(':', '.', $selectedExtension->new_end_time))[0];

            $conflicts = Reservation::where('studio_id', $res->studio_id)
                ->whereDate('reservation_date', $res->reservation_date->toDateString())
                ->where('id', '!=', $res->id)
                ->where('status', '!=', 'dibatalkan')
                ->get();

            foreach ($conflicts as $exist) {
                $exStart = (int) explode('.', str_replace(':', '.', $exist->start_time))[0];
                $exEnd = (int) explode('.', str_replace(':', '.', $exist->end_time))[0];

                if ($startExt < $exEnd && $endExt > $exStart) {
                    $hasConflict = true;
                    $conflictingReservation = $exist;
                    break;
                }
            }

            // Alternatif durasi
            if ($selectedExtension->extra_hours > 1) {
                $altHours = 1;
            } else {
                $altHours = 1;
            }
        }

        return view('admin.extensions.index', compact(
            'extensions',
            'selectedExtension',
            'hasConflict',
            'conflictingReservation',
            'altHours',
            'status'
        ));
    }

    /**
     * Approve reservation extension request.
     */
    public function approve(Request $request, ReservationExtension $extension): RedirectResponse
    {
        $extension->load(['reservation.studio', 'reservation.user']);
        $res = $extension->reservation;

        if (! $res) {
            return back()->with('error', 'Reservasi terkait tidak ditemukan.');
        }

        // Cek ulang bentrok jadwal
        $startExt = (int) explode('.', str_replace(':', '.', $res->end_time))[0];
        $endExt = (int) explode('.', str_replace(':', '.', $extension->new_end_time))[0];

        $conflictExists = Reservation::where('studio_id', $res->studio_id)
            ->whereDate('reservation_date', $res->reservation_date->toDateString())
            ->where('id', '!=', $res->id)
            ->where('status', '!=', 'dibatalkan')
            ->get()
            ->contains(function ($exist) use ($startExt, $endExt) {
                $exStart = (int) explode('.', str_replace(':', '.', $exist->start_time))[0];
                $exEnd = (int) explode('.', str_replace(':', '.', $exist->end_time))[0];
                return $startExt < $exEnd && $endExt > $exStart;
            });

        if ($conflictExists) {
            return back()->with('error', 'Tidak dapat menyetujui pengajuan karena slot waktu bentrok dengan reservasi lain!');
        }

        $adminNotes = $request->input('admin_notes');

        // Update status pengajuan
        $extension->update([
            'status' => 'disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_notes' => $adminNotes,
        ]);

        // Perbarui data reservasi
        $newDuration = $res->duration_hours + $extension->extra_hours;
        $newTotal = $res->total_price + $extension->extra_cost;

        $note = "Perpanjangan {$extension->extra_hours} jam disetujui oleh " . (auth()->user()->name ?? 'Admin') . " pada " . now()->translatedFormat('d M Y H.i') . " WIB.";
        $updatedAdminNotes = trim(($res->admin_notes ? $res->admin_notes . "\n" : '') . $note);

        $res->update([
            'end_time' => $extension->new_end_time,
            'duration_hours' => $newDuration,
            'total_price' => $newTotal,
            'admin_notes' => $updatedAdminNotes,
        ]);

        // Buat notifikasi untuk pelanggan
        CustomerNotification::create([
            'user_id' => $extension->user_id,
            'reservation_id' => $res->id,
            'title' => "Perpanjangan Disetujui ({$res->booking_code})",
            'message' => "Pengajuan perpanjangan {$extension->extra_hours} jam untuk reservasi {$res->booking_code} di {$res->studio?->name} telah disetujui. Jadwal baru menjadi {$res->start_time}–{$extension->new_end_time} dan biaya total menjadi Rp" . number_format($newTotal, 0, ',', '.') . ".",
            'type' => 'extension_approved',
            'is_read' => false,
            'send_at' => now(),
        ]);

        return redirect()->route('admin.extensions.index', ['selected' => $extension->id])
            ->with('success', "Permintaan perpanjangan reservasi {$res->booking_code} berhasil disetujui!");
    }

    /**
     * Reject reservation extension request.
     */
    public function reject(Request $request, ReservationExtension $extension): RedirectResponse
    {
        $extension->load(['reservation.studio', 'reservation.user']);
        $res = $extension->reservation;
        $adminNotes = $request->input('admin_notes');

        $extension->update([
            'status' => 'ditolak',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_notes' => $adminNotes,
        ]);

        // Buat notifikasi untuk pelanggan
        if ($res) {
            CustomerNotification::create([
                'user_id' => $extension->user_id,
                'reservation_id' => $res->id,
                'title' => "Perpanjangan Ditolak ({$res->booking_code})",
                'message' => "Pengajuan perpanjangan {$extension->extra_hours} jam untuk reservasi {$res->booking_code} di {$res->studio?->name} belum dapat disetujui." . ($adminNotes ? " Catatan: {$adminNotes}" : ""),
                'type' => 'extension_rejected',
                'is_read' => false,
                'send_at' => now(),
            ]);
        }

        return redirect()->route('admin.extensions.index', ['selected' => $extension->id])
            ->with('success', "Permintaan perpanjangan reservasi " . ($res?->booking_code ?? '') . " telah ditolak.");
    }

    /**
     * AJAX Check availability for extension.
     */
    public function checkAvailability(Request $request): JsonResponse
    {
        $extensionId = (int) $request->query('extension_id');
        $extension = ReservationExtension::with('reservation.studio')->find($extensionId);

        if (! $extension || ! $extension->reservation) {
            return response()->json([
                'available' => false,
                'message' => 'Pengajuan tidak ditemukan.',
            ]);
        }

        $res = $extension->reservation;
        $startExt = (int) explode('.', str_replace(':', '.', $res->end_time))[0];
        $endExt = (int) explode('.', str_replace(':', '.', $extension->new_end_time))[0];

        $conflicts = Reservation::where('studio_id', $res->studio_id)
            ->whereDate('reservation_date', $res->reservation_date->toDateString())
            ->where('id', '!=', $res->id)
            ->where('status', '!=', 'dibatalkan')
            ->get();

        $hasConflict = false;
        $conflictRes = null;

        foreach ($conflicts as $exist) {
            $exStart = (int) explode('.', str_replace(':', '.', $exist->start_time))[0];
            $exEnd = (int) explode('.', str_replace(':', '.', $exist->end_time))[0];

            if ($startExt < $exEnd && $endExt > $exStart) {
                $hasConflict = true;
                $conflictRes = $exist;
                break;
            }
        }

        if ($hasConflict) {
            return response()->json([
                'available' => false,
                'message' => "Bentrok dengan reservasi {$conflictRes->booking_code} ({$conflictRes->start_time}–{$conflictRes->end_time}).",
                'conflict_slot' => "{$conflictRes->start_time}–{$conflictRes->end_time}",
                'conflict_code' => $conflictRes->booking_code,
            ]);
        }

        return response()->json([
            'available' => true,
            'message' => "Slot {$res->end_time}–{$extension->new_end_time} tersedia! Tidak ada bentrok jadwal.",
        ]);
    }
}
