@extends('layouts.admin')

@section('title', 'Dashboard Admin — Studio Musik Positif')

@section('page_css')
<style>
    /* Header & Filter */
    .dash-header-wrap {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .dash-eyebrow {
        font-size: 11px;
        color: #475974;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .dash-h1 {
        font-size: 32px;
        font-weight: 400;
        color: #1C3562;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    .dash-sub {
        font-size: 13px;
        color: #475974;
    }

    .date-filter-form {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #FFFFFF;
        padding: 8px 14px;
        border-radius: 8px;
        border: 1px solid rgba(71, 89, 116, 0.20);
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.04);
    }

    .date-filter-label {
        font-size: 12px;
        font-weight: 500;
        color: #475974;
    }

    .date-input-field {
        background: #F9FAFC;
        border: 1px solid rgba(71, 89, 116, 0.25);
        color: #1C3562;
        font-size: 12.5px;
        padding: 6px 10px;
        border-radius: 6px;
        outline: none;
        transition: border-color 0.15s ease;
    }

    .date-input-field:focus {
        border-color: #1C3562;
    }

    .btn-filter-submit {
        background: #1C3562;
        color: #F9FAFC;
        font-weight: 600;
        font-size: 12px;
        padding: 7px 14px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-filter-submit:hover {
        background: #15284B;
    }

    .btn-filter-active {
        background: #1C3562;
        color: #F9FAFC;
        font-weight: 600;
        font-size: 12px;
        padding: 7px 15px;
        border-radius: 6px;
        border: 1px solid #1C3562;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 33px;
        box-sizing: border-box;
        transition: all 0.15s ease;
    }

    .btn-filter-active:hover {
        background: #15284B;
        border-color: #15284B;
        color: #F9FAFC;
    }

    .btn-filter-outline {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.32);
        color: #1C3562;
        font-weight: 500;
        font-size: 12px;
        padding: 7px 15px;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 33px;
        box-sizing: border-box;
        transition: all 0.15s ease;
    }

    .btn-filter-outline:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
        color: #1C3562;
    }

    /* Grid Statistik 4 Kolom */
    .stats-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.06);
        padding: 18px 20px;
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(28, 53, 98, 0.07);
    }

    .stat-label {
        font-size: 12px;
        color: #475974;
        margin-bottom: 6px;
        font-weight: 500;
    }

    .stat-val {
        font-size: 26px;
        font-weight: 700;
        color: #1C3562;
        line-height: 1.1;
    }

    /* Kartu Tabel Lebar Penuh */
    .table-container-card {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.06);
        padding: 22px 24px;
        margin-bottom: 22px;
    }

    .card-header-serif {
        font-size: 19px;
        font-weight: 400;
        color: #1C3562;
        margin-bottom: 16px;
    }

    .admin-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .admin-table th {
        background: #F1F4F9;
        color: #475974;
        font-weight: 600;
        font-size: 11.5px;
        padding: 10px 14px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.18);
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .admin-table td {
        padding: 13px 14px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.12);
        color: #1C3562;
        vertical-align: middle;
    }

    .admin-table tr:hover td {
        background: rgba(28, 53, 98, 0.02);
    }

    .table-note-bottom {
        font-size: 11.5px;
        color: #475974;
        margin-top: 14px;
        display: block;
    }

    /* Grid Baris 3: Lebar Penuh */
    .bottom-grid-2 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .review-box {
        background: #F9FAFC;
        border: 1px solid rgba(71, 89, 116, 0.16);
        border-radius: 8px;
        padding: 16px;
        margin-top: 12px;
    }

    .review-title {
        font-size: 14px;
        font-weight: 600;
        color: #1C3562;
        margin-bottom: 4px;
    }

    .review-meta {
        font-size: 12px;
        color: #475974;
        margin-bottom: 12px;
    }

    .review-cost-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 10px;
        margin-top: 10px;
        border-top: 1px solid rgba(71, 89, 116, 0.14);
        font-size: 13px;
    }

    .btn-action-primary {
        display: inline-block;
        background: #1C3562;
        color: #F9FAFC;
        font-weight: 600;
        font-size: 12.5px;
        padding: 9px 18px;
        border-radius: 7px;
        text-align: center;
        transition: background 0.15s ease;
        margin-top: 14px;
    }

    .btn-action-primary:hover {
        background: #15284B;
    }

    .btn-quick-outline {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.32);
        color: #1C3562;
        font-size: 12.5px;
        font-weight: 500;
        padding: 9px 16px;
        border-radius: 7px;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-quick-outline:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
    }

    @media (max-width: 900px) {
        .stats-grid-4 {
            grid-template-columns: repeat(2, 1fr);
        }

        .bottom-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 550px) {
        .stats-grid-4 {
            grid-template-columns: 1fr;
        }

        .dash-header-wrap {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endsection

@section('content')
<!-- Header & Filter Tanggal -->
<div class="page-header">
    <div class="page-header-left">
        <div class="page-icon-badge">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="1.5" />
                <rect x="14" y="3" width="7" height="7" rx="1.5" />
                <rect x="14" y="14" width="7" height="7" rx="1.5" />
                <rect x="3" y="14" width="7" height="7" rx="1.5" />
            </svg>
        </div>
        <div class="page-header-text">
            <div class="page-eyebrow">Admin / Desktop</div>
            <h1 class="dash-h1 font-serif">Dashboard Admin</h1>
            <p class="page-subtitle">
                {{ $showAll ? 'Ringkasan operasional dan seluruh jadwal studio dari waktu ke waktu.' : 'Ringkasan operasional dan jadwal studio pada tanggal yang dipilih.' }}
            </p>
        </div>
    </div>

    <!-- Form Filter Tanggal & Tombol Semua Reservasi -->
    <div class="page-header-actions">
        <form method="GET" action="{{ route('admin.dashboard') }}" class="date-filter-form" style="margin: 0;">
            <label for="dateInput" class="date-filter-label">Tanggal jadwal</label>
            <input type="date" id="dateInput" name="date" value="{{ $selectedDate }}" class="date-input-field">
            <button type="submit" class="{{ ! $showAll ? 'btn-filter-active' : 'btn-filter-outline' }}">
                Tampilkan
            </button>
        </form>

        <a href="{{ route('admin.dashboard', ['mode' => 'all']) }}" class="{{ $showAll ? 'btn-filter-active' : 'btn-filter-outline' }}">
            Semua reservasi
        </a>
    </div>
</div>

<!-- ================= BARIS 1: 4 KARTU STATISTIK ================= -->
<div class="stats-grid-4">
    <!-- Kartu 1: Total Reservasi / Reservasi Hari Ini -->
    <div class="stat-card">
        <div class="stat-label">{{ $showAll ? 'Total reservasi' : 'Reservasi hari ini' }}</div>
        <div class="stat-val font-serif">{{ $reservationsCount }}</div>
    </div>

    <!-- Kartu 2: Jam Terpesan -->
    <div class="stat-card">
        <div class="stat-label">Jam terpesan</div>
        <div class="stat-val font-serif">{{ $bookedHours }} jam</div>
    </div>

    <!-- Kartu 3: Pembayaran Diterima -->
    <div class="stat-card">
        <div class="stat-label">Pembayaran diterima</div>
        <div class="stat-val font-serif">Rp{{ number_format($receivedPayments, 0, ',', '.') }}</div>
    </div>

    <!-- Kartu 4: Pengajuan Tertunda -->
    <div class="stat-card">
        <div class="stat-label">Pengajuan tertunda</div>
        <div class="stat-val font-serif">{{ $pendingExtensionsCount }}</div>
    </div>
</div>

<!-- ================= BARIS 2: KARTU LEBAR PENUH (JADWAL HARIAN / SEMUA) ================= -->
<div class="table-container-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 8px;">
        @if ($showAll)
            <h2 class="card-header-serif font-serif" style="margin-bottom: 0;">Semua Jadwal Reservasi</h2>
            <a href="{{ route('admin.reservations.index') }}" class="btn-header-action">
                <span>Kelola semua</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        @else
            <h2 class="card-header-serif font-serif" style="margin-bottom: 0;">Jadwal Harian &middot; {{ $formattedDate }}</h2>
            <a href="{{ route('admin.reservations.index', ['date' => $selectedDate]) }}" class="btn-header-action">
                <span>Kelola reservasi</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        @endif
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    @if ($showAll)
                        <th>Tanggal</th>
                    @endif
                    <th>Jam</th>
                    <th>Studio</th>
                    <th>Reservasi</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @if ($schedules->isEmpty())
                    <tr>
                        <td colspan="{{ $showAll ? 7 : 6 }}" style="text-align: center; padding: 36px 14px; color: #475974;">
                            {{ $showAll ? 'Belum ada data reservasi.' : 'Belum ada jadwal reservasi pada tanggal ini.' }}
                        </td>
                    </tr>
                @else
                    @foreach ($schedules as $sched)
                        <tr>
                            @if ($showAll)
                                <td style="font-weight: 600;">
                                    {{ $sched->reservation_date ? \Carbon\Carbon::parse($sched->reservation_date)->translatedFormat('d M Y') : '-' }}
                                </td>
                            @endif
                            <td style="font-weight: 600;">{{ $sched->start_time }}–{{ $sched->end_time }}</td>
                            <td>{{ $sched->studio?->name ?? 'Studio' }}</td>
                            <td class="num-tabular" style="font-size: 13px; font-weight: 600;">{{ $sched->booking_code }}</td>
                            <td>{{ $sched->user?->name ?? '-' }}</td>
                            <td style="font-weight: 500;">Rp{{ number_format($sched->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if ($sched->payment_status === 'lunas')
                                    <span class="badge-pill badge-active">Lunas</span>
                                @elseif ($sched->status === 'dibatalkan')
                                    <span class="badge-pill badge-inactive">Dibatalkan</span>
                                @else
                                    <span class="badge-pill badge-pending">Belum bayar</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <span class="table-note-bottom">
        Jadwal dalam WIB &middot; pantau ketersediaan slot studio secara real-time.
    </span>
</div>

<!-- ================= BARIS 3: KARTU PERLU DITINJAU (LEBAR PENUH) ================= -->
<div class="bottom-grid-2">
    <!-- Kartu: Perlu Ditinjau -->
    <div class="admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <h2 class="card-header-serif font-serif" style="margin-bottom: 0;">Perlu Ditinjau</h2>
            <span class="badge-pill badge-pending">{{ $pendingExtensionsCount }} permintaan perpanjangan</span>
        </div>

        @if ($latestPendingExtension)
            <div class="review-box">
                <div class="review-title">
                    {{ $latestPendingExtension->reservation?->booking_code }} &middot; {{ $latestPendingExtension->reservation?->user?->name }}
                </div>
                <div class="review-meta">
                    {{ $latestPendingExtension->reservation?->studio?->name }} &middot; 
                    {{ $latestPendingExtension->reservation?->reservation_date ? \Carbon\Carbon::parse($latestPendingExtension->reservation->reservation_date)->translatedFormat('d M') : '-' }} &middot; 
                    tambah {{ $latestPendingExtension->reservation?->end_time }}–{{ $latestPendingExtension->new_end_time }}
                </div>
                <div class="review-cost-row">
                    <span style="color: #475974;">Biaya tambahan</span>
                    <span style="font-weight: 700; color: #1C3562;">Rp{{ number_format($latestPendingExtension->extra_cost, 0, ',', '.') }}</span>
                </div>
            </div>

            <a href="{{ route('admin.extensions.index') }}" class="btn-action-primary">
                Tinjau permintaan
            </a>
        @else
            <p style="font-size: 13px; color: #475974; margin-top: 14px;">
                Tidak ada permintaan perpanjangan yang menunggu persetujuan.
            </p>
        @endif
    </div>
</div>
@endsection
