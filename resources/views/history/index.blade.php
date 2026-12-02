@extends('layouts.pelanggan')

@section('title', 'Riwayat Reservasi — Studio Musik Positif')

@section('page_css')
<style>
    /* Header Halaman */
    .hist-header {
        margin-bottom: 24px;
    }

    .hist-eyebrow {
        font-size: 11px;
        color: #475974;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .hist-h1 {
        font-size: 32px;
        font-weight: 400;
        color: #1C3562;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    .hist-sub {
        font-size: 13px;
        color: #475974;
    }

    /* Kartu Wrapper */
    .cust-card {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.05);
        padding: 22px 24px;
        margin-bottom: 24px;
    }

    .card-title-serif {
        font-size: 19px;
        font-weight: 400;
        color: #1C3562;
        margin-bottom: 16px;
    }

    /* Baris Filter 3 Kolom */
    .filter-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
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
        box-sizing: border-box;
    }

    .input-filter:focus {
        border-color: #1C3562;
    }

    /* Tabel Riwayat */
    .table-container {
        overflow-x: auto;
        border: 1px solid rgba(71, 89, 116, 0.16);
        border-radius: 8px;
    }

    .cust-hist-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .cust-hist-table thead th {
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

    .cust-hist-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.12);
        color: #1C3562;
        vertical-align: middle;
    }

    .cust-hist-table tbody tr:last-child td {
        border-bottom: none;
    }

    .cust-hist-table tbody tr {
        transition: background 0.15s ease;
    }

    .cust-hist-table tbody tr:hover td {
        background: rgba(28, 53, 98, 0.03);
    }

    .pill-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-completed-paid {
        background: rgba(160, 170, 84, 0.20);
        color: #4B531B;
        border: 1px solid rgba(160, 170, 84, 0.50);
    }

    .btn-detail-outline {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.26);
        border-radius: 8px;
        color: #1C3562;
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-detail-outline:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
        color: #1C3562;
    }

    .btn-detail-outline svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }

    .btn-detail-outline:hover svg {
        transform: translateX(2px);
    }

    .btn-action-primary {
        background: #1C3562;
        color: #F9FAFC;
        font-weight: 600;
        font-size: 13px;
        padding: 9px 18px;
        border-radius: 7px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s ease;
        border: none;
        cursor: pointer;
    }

    .btn-action-primary:hover {
        background: #15284B;
    }

    @media (max-width: 900px) {
        .filter-grid-3 {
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
                <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                <path d="M3 3v5h5M12 7v5l3 2" />
            </svg>
        </div>
        <div class="page-header-text">
            <div class="page-eyebrow">Pelanggan / Desktop / Riwayat Reservasi</div>
            <h1 class="hist-h1 font-serif">Riwayat Reservasi</h1>
            <p class="page-subtitle">Arsip sesi latihan dan rincian transaksi yang sudah selesai.</p>
        </div>
    </div>
</div>

<!-- ================= KARTU 1: RIWAYAT RESERVASI ================= -->
<div class="cust-card">
    <h2 class="card-title-serif font-serif">Daftar Riwayat</h2>

    <!-- Baris Filter 3 Kolom -->
    <form method="GET" action="{{ route('history.index') }}" class="filter-grid-3">
        <!-- Filter Periode -->
        <div class="filter-col">
            <label class="filter-label" for="filterPeriod">Periode</label>
            <select id="filterPeriod" name="period" class="input-filter" onchange="this.form.submit()">
                <option value="">Semua periode</option>
                @php
                    $months = [];
                    for ($i = 0; $i < 6; $i++) {
                        $m = now()->subMonths($i);
                        $months[$m->format('Y-m')] = $m->translatedFormat('F Y');
                    }
                @endphp
                @foreach ($months as $val => $label)
                    <option value="{{ $val }}" {{ request('period') === $val ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Filter Studio -->
        <div class="filter-col">
            <label class="filter-label" for="filterStudio">Studio</label>
            <select id="filterStudio" name="studio_id" class="input-filter" onchange="this.form.submit()">
                <option value="">Semua studio</option>
                @foreach ($studios as $s)
                    <option value="{{ $s->id }}" {{ (string) request('studio_id') === (string) $s->id ? 'selected' : '' }}>
                        {{ $s->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Filter Cari ID -->
        <div class="filter-col">
            <label class="filter-label" for="filterSearch">Cari ID</label>
            <div style="display: flex; gap: 8px;">
                <input type="text" id="filterSearch" name="search" value="{{ request('search') }}" placeholder="Studio-001" class="input-filter">
                <button type="submit" class="btn-action-primary" style="padding: 0 16px; height: 38px;">Filter</button>
            </div>
        </div>
    </form>

    <!-- Tabel Riwayat (6 Kolom persis Foto 3) -->
    <div class="table-container">
        <table class="cust-hist-table">
            <thead>
                <tr>
                    <th>ID / studio</th>
                    <th>Jadwal</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @if ($histories->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 36px 14px; color: #475974;">
                            Belum ada riwayat reservasi yang selesai pada filter ini.
                        </td>
                    </tr>
                @else
                    @foreach ($histories as $item)
                        @php
                            $dateClean = $item->reservation_date ? \Carbon\Carbon::parse($item->reservation_date)->translatedFormat('d M') : '-';
                        @endphp
                        <tr>
                            <!-- Kolom 1: ID / studio -->
                            <td>
                                <strong class="num-tabular" style="font-size: 13px;">{{ $item->booking_code }}</strong>
                                <span style="color: #475974;"> / {{ $item->studio?->name ?? 'Studio' }}</span>
                            </td>

                            <!-- Kolom 2: Jadwal -->
                            <td>
                                <strong>{{ $dateClean }}</strong> &middot; <span style="color: #475974;">{{ $item->start_time }}–{{ $item->end_time }}</span>
                            </td>

                            <!-- Kolom 3: Durasi -->
                            <td style="font-weight: 500;">
                                {{ $item->duration_hours }} jam
                            </td>

                            <!-- Kolom 4: Total -->
                            <td style="font-weight: 600;">
                                Rp{{ number_format($item->total_price, 0, ',', '.') }}
                            </td>

                            <!-- Kolom 5: Status -->
                            <td>
                                <span class="pill-badge badge-completed-paid">Selesai &middot; lunas</span>
                            </td>

                            <!-- Kolom 6: Tindakan -->
                            <td>
                                <a href="{{ route('history.show', $item->id) }}" class="btn-detail-outline">
                                    <span>Lihat detail</span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <!-- Footer Tabel & Pagination -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px; font-size: 12.5px; color: #475974;">
        <div>Menampilkan {{ $histories->firstItem() ?? 0 }}–{{ $histories->lastItem() ?? 0 }} dari {{ $histories->total() }} riwayat</div>
        <div>{{ $histories->links() }}</div>
    </div>
</div>
@endsection
