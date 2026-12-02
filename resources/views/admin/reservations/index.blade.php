@extends('layouts.admin')

@section('title', 'Kelola Reservasi — Studio Musik Positif')

@section('page_css')
<style>
    /* Header Halaman */
    .res-header {
        margin-bottom: 24px;
    }

    .res-eyebrow {
        font-size: 11px;
        color: #475974;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .res-h1 {
        font-size: 32px;
        font-weight: 400;
        color: #1C3562;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    .res-sub {
        font-size: 13px;
        color: #475974;
    }

    /* Kartu Wrapper */
    .admin-card {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.06);
        padding: 22px 24px;
        margin-bottom: 24px;
    }

    .card-title-serif {
        font-size: 19px;
        font-weight: 400;
        color: #1C3562;
        margin-bottom: 16px;
    }

    /* Baris Filter & Tombol Tambah */
    .filter-grid-row {
        display: grid;
        grid-template-columns: 1.4fr 1fr 1fr auto;
        gap: 12px;
        align-items: end;
        margin-bottom: 18px;
    }

    .filter-col {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .filter-label {
        font-size: 11.5px;
        font-weight: 500;
        color: #475974;
    }

    .input-filter {
        background: #F9FAFC;
        border: 1px solid rgba(71, 89, 116, 0.25);
        border-radius: 7px;
        padding: 8px 12px;
        font-size: 13px;
        color: #1C3562;
        outline: none;
        transition: border-color 0.15s ease;
        height: 38px;
        width: 100%;
    }

    .input-filter:focus {
        border-color: #1C3562;
    }

    .btn-add-primary {
        background: #1C3562;
        color: #F9FAFC;
        font-weight: 600;
        font-size: 13px;
        padding: 0 18px;
        height: 38px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s ease;
        white-space: nowrap;
    }

    .btn-add-primary:hover {
        background: #15284B;
    }

    /* Tabel Reservasi */
    .table-container {
        overflow-x: auto;
        border: 1px solid rgba(71, 89, 116, 0.16);
        border-radius: 8px;
    }

    .admin-res-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .admin-res-table thead th {
        background: #F1F4F9;
        color: #475974;
        font-weight: 600;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 12px 14px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.18);
        white-space: nowrap;
    }

    .admin-res-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.12);
        color: #1C3562;
        vertical-align: middle;
    }

    .admin-res-table tbody tr:last-child td {
        border-bottom: none;
    }

    .admin-res-table tbody tr:hover td {
        background: rgba(28, 53, 98, 0.02);
    }

    .admin-res-table tbody tr.row-selected td {
        background: rgba(28, 53, 98, 0.05);
    }

    /* Lencana Status */
    .pill-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.3;
        white-space: nowrap;
        text-transform: lowercase;
    }

    .pill-badge::first-letter {
        text-transform: uppercase;
    }

    /* Sage Olive: Dikonfirmasi / Lunas / Disetujui */
    .badge-confirmed {
        background: rgba(160, 170, 84, 0.20);
        color: #4B531B;
        border: 1px solid rgba(160, 170, 84, 0.50);
    }

    /* Dusty Blue-Oxford: Menunggu bayar / Belum bayar */
    .badge-pending {
        background: rgba(71, 89, 116, 0.12);
        color: #1C3562;
        border: 1px solid rgba(71, 89, 116, 0.32);
    }

    /* Abu-abu lembut: Selesai */
    .badge-completed {
        background: #EEF2F6;
        color: #475974;
        border: 1px solid rgba(71, 89, 116, 0.20);
    }

    /* Merah lembut: Dibatalkan / Bentrok */
    .badge-cancelled {
        background: rgba(185, 28, 28, 0.10);
        color: #B91C1C;
        border: 1px solid rgba(185, 28, 28, 0.28);
    }

    /* Aksi Tautan & Tombol Inline */
    .action-link {
        color: #1C3562;
        font-weight: 600;
        text-decoration: underline;
        font-size: 12.5px;
        cursor: pointer;
    }

    .action-link:hover {
        color: #15284B;
    }

    .btn-verify-inline {
        background: transparent;
        border: none;
        color: #A0AA54;
        font-weight: 600;
        text-decoration: underline;
        font-size: 12.5px;
        cursor: pointer;
        padding: 0;
        font-family: inherit;
    }

    .btn-verify-inline:hover {
        color: #8C9646;
    }

    /* Form Grid Layout */
    .form-row-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 16px;
    }

    .form-row-1 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-label {
        font-size: 12px;
        font-weight: 500;
        color: #475974;
    }

    .form-control {
        background: #F9FAFC;
        border: 1px solid rgba(71, 89, 116, 0.25);
        border-radius: 7px;
        padding: 9px 12px;
        font-size: 13px;
        color: #1C3562;
        outline: none;
        transition: border-color 0.15s ease;
        height: 40px;
        width: 100%;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #1C3562;
    }

    .form-control[readonly] {
        background: #EEF2F6;
        color: #475974;
        cursor: not-allowed;
    }

    /* Baris Total Biaya */
    .total-cost-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #F1F4F9;
        border: 1px solid rgba(71, 89, 116, 0.16);
        border-radius: 8px;
        padding: 12px 18px;
        margin: 18px 0;
    }

    .total-cost-calc {
        font-size: 13px;
        color: #475974;
    }

    .total-cost-amount {
        font-size: 16px;
        font-weight: 700;
        color: #1C3562;
    }

    /* Baris Tombol Form */
    .form-btn-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn-outline-primary {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.32);
        color: #1C3562;
        font-size: 13px;
        font-weight: 500;
        padding: 9px 16px;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-outline-primary:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
    }

    .btn-submit-primary {
        background: #1C3562;
        color: #F9FAFC;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 20px;
        border-radius: 7px;
        border: none;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-submit-primary:hover {
        background: #15284B;
    }

    .btn-outline-danger {
        background: #FFFFFF;
        border: 1px solid rgba(185, 28, 28, 0.35);
        color: #B91C1C;
        font-size: 13px;
        font-weight: 500;
        padding: 9px 16px;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-outline-danger:hover {
        background: rgba(185, 28, 28, 0.06);
    }

    .form-foot-note {
        font-size: 11.5px;
        color: #475974;
        margin-top: 12px;
        display: block;
    }

    /* Alert Ketersediaan AJAX */
    #availCheckResult {
        margin-bottom: 14px;
        padding: 10px 14px;
        border-radius: 7px;
        font-size: 12.5px;
        display: none;
    }

    /* Pagination Bar */
    .pagination-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 16px;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 12.5px;
        color: #475974;
    }

    @media (max-width: 900px) {
        .filter-grid-row {
            grid-template-columns: 1fr;
        }

        .form-row-3 {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<!-- Header Halaman -->
<div class="page-header">
    <div class="page-header-left">
        <div class="page-icon-badge">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" />
                <path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4" />
            </svg>
        </div>
        <div class="page-header-text">
            <div class="page-eyebrow">Admin / Desktop / Kelola Reservasi</div>
            <h1 class="res-h1 font-serif">Kelola Reservasi</h1>
            <p class="page-subtitle">Tinjau jadwal, verifikasi pembayaran, dan ubah data reservasi pelanggan.</p>
        </div>
    </div>

    <div class="page-header-actions">
        <a href="{{ route('admin.reservations.create') }}" class="btn-add-primary">
            + Tambah Reservasi
        </a>
    </div>
</div>

<!-- ================= KARTU 1: DAFTAR RESERVASI ================= -->
<div class="admin-card">
    <h2 class="card-title-serif font-serif">Daftar Reservasi</h2>

    <!-- Baris Filter -->
    <form method="GET" action="{{ route('admin.reservations.index') }}" class="filter-grid-row">
        <!-- Input Cari -->
        <div class="filter-col">
            <label class="filter-label" for="searchRes">Cari reservasi</label>
            <input type="text" id="searchRes" name="search" value="{{ request('search') }}" placeholder="ID atau nama pelanggan" class="input-filter">
        </div>

        <!-- Filter Tanggal -->
        <div class="filter-col">
            <label class="filter-label" for="dateRes">Tanggal</label>
            <input type="date" id="dateRes" name="date" value="{{ request('date') }}" class="input-filter">
        </div>

        <!-- Filter Status -->
        <div class="filter-col">
            <label class="filter-label" for="statusRes">Status</label>
            <select id="statusRes" name="status" class="input-filter" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="dikonfirmasi" {{ request('status') === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                <option value="menunggu_bayar" {{ request('status') === 'menunggu_bayar' ? 'selected' : '' }}>Menunggu bayar</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <!-- Tombol Filter -->
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn-outline-primary" style="height: 42px;">Terapkan</button>
        </div>
    </form>

    <!-- Tabel Reservasi (6 Kolom persis Foto 1) -->
    <div class="table-container">
        <table class="admin-res-table">
            <thead>
                <tr>
                    <th>ID / pelanggan</th>
                    <th>Studio / jadwal</th>
                    <th>Total</th>
                    <th>Reservasi</th>
                    <th>Pembayaran</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @if ($reservations->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 36px 14px; color: #475974;">
                            Tidak ada data reservasi yang sesuai dengan filter pencarian.
                        </td>
                    </tr>
                @else
                    @foreach ($reservations as $res)
                        @php
                            $custFirstName = $res->user ? explode(' ', $res->user->name)[0] : 'Pelanggan';
                            $studioClean = str_replace('Studio ', '', $res->studio?->name ?? 'Studio');
                            $dateClean = $res->reservation_date ? \Carbon\Carbon::parse($res->reservation_date)->translatedFormat('d M') : '-';
                        @endphp
                        <tr>
                            <!-- Kolom 1: ID / pelanggan -->
                            <td>
                                <strong style="font-family: monospace; font-size: 13px;">{{ $res->booking_code }}</strong>
                                <span style="color: #475974;"> / {{ $custFirstName }}</span>
                            </td>

                            <!-- Kolom 2: Studio / jadwal -->
                            <td>
                                <strong>{{ $studioClean }}</strong> &middot; {{ $dateClean }}<br>
                                <span style="color: #475974; font-size: 12px;">{{ $res->start_time }}–{{ $res->end_time }}</span>
                            </td>

                            <!-- Kolom 3: Total -->
                            <td style="font-weight: 600;">
                                Rp{{ number_format($res->total_price, 0, ',', '.') }}
                            </td>

                            <!-- Kolom 4: Status Reservasi -->
                            <td>
                                @if ($res->status === 'dikonfirmasi')
                                    <span class="pill-badge badge-confirmed">dikonfirmasi</span>
                                @elseif ($res->status === 'menunggu_bayar')
                                    <span class="pill-badge badge-pending">menunggu bayar</span>
                                @elseif ($res->status === 'selesai')
                                    <span class="pill-badge badge-completed">selesai</span>
                                @else
                                    <span class="pill-badge badge-cancelled">dibatalkan</span>
                                @endif
                            </td>

                            <!-- Kolom 5: Status Pembayaran -->
                            <td>
                                @if ($res->payment_status === 'lunas')
                                    <span class="pill-badge badge-confirmed">lunas</span>
                                @else
                                    <span class="pill-badge badge-pending">belum bayar</span>
                                @endif
                            </td>

                            <!-- Kolom 6: Tindakan -->
                            <td>
                                @if ($res->status === 'menunggu_bayar' || $res->payment_status === 'belum_bayar')
                                    <a href="{{ route('admin.reservations.edit', $res) }}" class="action-link">Ubah</a>
                                    <span style="color: #475974; margin: 0 4px;">/</span>
                                    <form method="POST" action="{{ route('admin.reservations.verify', $res) }}" style="display: inline;" onsubmit="return confirm('Verifikasi lunas pembayaran reservasi {{ $res->booking_code }}?')">
                                        @csrf
                                        <button type="submit" class="btn-verify-inline">verifikasi</button>
                                    </form>
                                @elseif ($res->status === 'dikonfirmasi')
                                    <a href="{{ route('admin.reservations.edit', $res) }}" class="action-link">Ubah</a>
                                    <span style="color: #475974; margin: 0 4px;">/</span>
                                    <a href="{{ route('admin.reservations.edit', $res) }}" class="action-link">detail</a>
                                @else
                                    <a href="{{ route('admin.reservations.edit', $res) }}" class="action-link">Lihat detail</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <!-- Footer Tabel & Pagination -->
    <div class="pagination-bar">
        <div>
            Menampilkan {{ $reservations->firstItem() ?? 0 }}–{{ $reservations->lastItem() ?? 0 }} dari {{ $reservations->total() }} reservasi
        </div>
        <div>
            {{ $reservations->links() }}
        </div>
    </div>
</div>
@endsection
