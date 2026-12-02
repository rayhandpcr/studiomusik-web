<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Studio;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HistoryController extends Controller
{
    /**
     * Display customer completed/past reservation history.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $query = Reservation::with(['studio'])
            ->where('user_id', $user->id)
            ->where(function ($q) {
                $q->where('status', 'selesai')
                    ->orWhere(function ($sub) {
                        $sub->where('status', 'dikonfirmasi')
                            ->whereDate('reservation_date', '<', now()->toDateString());
                    });
            });

        // Filter Periode (Bulan & Tahun)
        if ($period = $request->input('period')) {
            if ($period !== 'semua' && $period !== '') {
                $parts = explode('-', $period);
                if (count($parts) === 2) {
                    $query->whereYear('reservation_date', $parts[0])
                        ->whereMonth('reservation_date', $parts[1]);
                }
            }
        }

        // Filter Studio
        if ($studioId = $request->input('studio_id')) {
            if ($studioId !== 'semua' && $studioId !== '') {
                $query->where('studio_id', $studioId);
            }
        }

        // Cari ID Reservasi
        if ($search = $request->input('search')) {
            $query->where('booking_code', 'like', "%{$search}%");
        }

        $histories = $query->orderByDesc('reservation_date')
            ->orderByDesc('start_time')
            ->paginate(8)
            ->withQueryString();

        $studios = Studio::orderBy('name')->get();

        return view('history.index', compact(
            'histories',
            'studios'
        ));
    }

    /**
     * Display detail page for a single reservation history item.
     */
    public function show(Reservation $reservation): View|RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        abort_if($reservation->user_id !== $user->id, 403);

        $reservation->load(['studio', 'user', 'extensions', 'costSplits']);

        return view('history.show', compact('reservation'));
    }

    /**
     * Display printable receipt / payment proof.
     */
    public function receipt(Reservation $reservation): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user->id === $reservation->user_id || $user->isAdmin(), 403);

        $reservation->load(['studio', 'user', 'extensions']);

        return view('history.receipt', compact('reservation'));
    }
}
