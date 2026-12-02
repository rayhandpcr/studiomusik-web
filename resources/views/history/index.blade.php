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

    .card-subtitle-serif {
        font-size: 20px;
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

    .cust-hist-table tbody tr.row-selected td {
        background: rgba(28, 53, 98, 0.06);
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

    /* Grid 2 Kolom Baris 2 */
    .grid-detail-2 {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 20px;
        margin-top: 20px;
    }

    .detail-spec-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 9px 0;
        border-bottom: 1px solid rgba(71, 89, 116, 0.12);
        font-size: 13px;
    }

    .detail-spec-label {
        color: #475974;
    }

    .detail-spec-val {
        color: #1C3562;
        font-weight: 500;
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

    .btn-action-outline {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.35);
        color: #1C3562;
        font-size: 13px;
        font-weight: 500;
        padding: 9px 16px;
        border-radius: 7px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
        cursor: pointer;
    }

    .btn-action-outline:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
    }

    /* Timeline Log Aktivitas */
    .timeline-container {
        position: relative;
        padding-left: 20px;
        margin-top: 8px;
    }

    .timeline-container::before {
        content: '';
        position: absolute;
        top: 6px;
        bottom: 6px;
        left: 6px;
        width: 2px;
        background: rgba(71, 89, 116, 0.20);
    }

    .timeline-item {
        position: relative;
        padding-bottom: 20px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -20px;
        top: 4px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #A0AA54;
        border: 2px solid #FFFFFF;
        box-shadow: 0 0 0 1px #A0AA54;
    }

    .timeline-date {
        font-size: 11px;
        font-weight: 700;
        color: #1C3562;
        letter-spacing: 0.02em;
        margin-bottom: 3px;
    }

    .timeline-title {
        font-size: 13px;
        font-weight: 600;
        color: #1C3562;
        margin-bottom: 2px;
    }

    .timeline-desc {
        font-size: 12px;
        color: #475974;
        line-height: 1.4;
    }

    @media (max-width: 900px) {
        .filter-grid-3 {
            grid-template-columns: 1fr;
        }

        .grid-detail-2 {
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
                            $isSelected = ($selectedHistory && $selectedHistory->id === $item->id);
                            $dateClean = $item->reservation_date ? \Carbon\Carbon::parse($item->reservation_date)->translatedFormat('d M') : '-';
                        @endphp
                        <tr class="{{ $isSelected ? 'row-selected' : '' }}">
                            <!-- Kolom 1: ID / studio -->
                            <td>
                                <strong style="font-family: monospace; font-size: 13px;">{{ $item->booking_code }}</strong>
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
                                <a href="{{ route('history.index', array_merge(request()->query(), ['selected' => $item->id])) }}#detail-riwayat" class="action-link">
                                    Lihat detail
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

<!-- ================= BARIS 2: GRID 2 KOLOM (DETAIL & AKTIVITAS) ================= -->
@if ($selectedHistory)
    @php
        $resDateFormatted = $selectedHistory->reservation_date
            ? \Carbon\Carbon::parse($selectedHistory->reservation_date)->translatedFormat('l, d F Y')
            : '-';
    @endphp

    <div class="grid-detail-2" id="detail-riwayat">
        <!-- Kartu Kiri: Detail Reservasi Selesai -->
        <div class="cust-card">
            <h2 class="card-title-serif font-serif" style="margin-bottom: 2px;">
                Detail {{ $selectedHistory->booking_code }}
            </h2>
            <div class="card-subtitle-serif font-serif">
                {{ $selectedHistory->studio?->name ?? 'Studio' }} &middot; {{ $resDateFormatted }}
            </div>

            <!-- Baris Rincian Spesifikasi -->
            <div class="detail-spec-row">
                <span class="detail-spec-label">Waktu latihan</span>
                <span class="detail-spec-val">
                    {{ $selectedHistory->start_time }}–{{ $selectedHistory->end_time }}
                </span>
            </div>

            <div class="detail-spec-row">
                <span class="detail-spec-label">Tarif &times; durasi</span>
                <span class="detail-spec-val">
                    Rp{{ number_format($selectedHistory->studio?->price_per_hour ?? 0, 0, ',', '.') }} &times; {{ $selectedHistory->duration_hours }} jam
                </span>
            </div>

            <div class="detail-spec-row">
                <span class="detail-spec-label">Total dibayar</span>
                <span class="detail-spec-val" style="font-size: 15px; font-weight: 700; color: #1C3562;">
                    Rp{{ number_format($selectedHistory->total_price, 0, ',', '.') }}
                </span>
            </div>

            <div class="detail-spec-row">
                <span class="detail-spec-label">Metode pembayaran</span>
                <span class="detail-spec-val">
                    {{ $selectedHistory->payment_method ?? 'Transfer bank' }}
                </span>
            </div>

            <div class="detail-spec-row" style="border-bottom: none;">
                <span class="detail-spec-label">Waktu pembayaran</span>
                <span class="detail-spec-val">
                    {{ $selectedHistory->paid_at ? \Carbon\Carbon::parse($selectedHistory->paid_at)->translatedFormat('d M Y · H.i') : '-' }} WIB
                </span>
            </div>

            <!-- Baris Tombol: Unduh Bukti & Pesan Lagi -->
            <div style="display: flex; gap: 10px; margin-top: 22px; flex-wrap: wrap;">
                <!-- Unduh Bukti -->
                <a href="{{ route('history.receipt', $selectedHistory) }}" target="_blank" class="btn-action-outline">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Unduh bukti
                </a>

                <!-- Pesan Lagi -->
                <a href="{{ route('reservations.create', ['studio_id' => $selectedHistory->studio_id]) }}" class="btn-action-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Pesan lagi
                </a>
            </div>
        </div>

        <!-- Kartu Kanan: Aktivitas Reservasi (Timeline) -->
        <div class="cust-card">
            <h2 class="card-title-serif font-serif" style="margin-bottom: 18px;">Aktivitas Reservasi</h2>

            <div class="timeline-container">
                <!-- Log 1: Sesi Latihan Selesai -->
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">
                        {{ \Carbon\Carbon::parse($selectedHistory->reservation_date)->translatedFormat('d M Y') }} &middot; {{ $selectedHistory->end_time }} WIB
                    </div>
                    <div class="timeline-title">Sesi latihan selesai</div>
                    <div class="timeline-desc">
                        Sesi latihan di {{ $selectedHistory->studio?->name }} telah terlaksana dengan durasi {{ $selectedHistory->duration_hours }} jam.
                    </div>
                </div>

                <!-- Log 2: Reservasi Dikonfirmasi -->
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">
                        {{ $selectedHistory->paid_at ? \Carbon\Carbon::parse($selectedHistory->paid_at)->translatedFormat('d M Y · H.i') : \Carbon\Carbon::parse($selectedHistory->created_at)->translatedFormat('d M Y · H.i') }} WIB
                    </div>
                    <div class="timeline-title">Reservasi dikonfirmasi oleh admin</div>
                    <div class="timeline-desc">
                        Status reservasi telah disetujui dan jadwal slot latihan dikunci.
                    </div>
                </div>

                <!-- Log 3: Pembayaran Diterima -->
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">
                        {{ $selectedHistory->paid_at ? \Carbon\Carbon::parse($selectedHistory->paid_at)->translatedFormat('d M Y · H.i') : \Carbon\Carbon::parse($selectedHistory->created_at)->translatedFormat('d M Y · H.i') }} WIB
                    </div>
                    <div class="timeline-title">Pembayaran Rp{{ number_format($selectedHistory->total_price, 0, ',', '.') }} diterima</div>
                    <div class="timeline-desc">
                        Pembayaran telah diverifikasi lunas melalui {{ $selectedHistory->payment_method ?? 'Transfer bank' }}.
                    </div>
                </div>

                <!-- Log 4: Reservasi Dibuat -->
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">
                        {{ $selectedHistory->created_at ? $selectedHistory->created_at->translatedFormat('d M Y · H.i') : '-' }} WIB
                    </div>
                    <div class="timeline-title">Reservasi dibuat oleh {{ auth()->user()->name }}</div>
                    <div class="timeline-desc">
                        Kode reservasi {{ $selectedHistory->booking_code }} diterbitkan secara otomatis oleh sistem.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
