@extends('layouts.pelanggan')

@section('title', 'Detail Riwayat ' . $reservation->booking_code . ' — Studio Musik Positif')

@section('page_css')
<style>
    /* Navigasi Kembali */
    .show-back-nav {
        margin-bottom: 16px;
    }

    .back-btn-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.26);
        border-radius: 8px;
        color: #1C3562;
        font-family: var(--font-montserrat);
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        box-shadow: 0 1px 2px rgba(28, 53, 98, 0.05);
        transition: all 0.2s ease;
    }

    .back-btn-pill:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
        color: #1C3562;
    }

    .back-btn-pill svg {
        width: 15px;
        height: 15px;
        stroke: currentColor;
        stroke-width: 2;
        transition: transform 0.2s ease;
        flex-shrink: 0;
    }

    .back-btn-pill:hover svg {
        transform: translateX(-2px);
    }

    /* Kartu & Grid 2 Kolom */
    .cust-card {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.05);
        padding: 24px;
        width: 100%;
        box-sizing: border-box;
    }

    .grid-detail-2 {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 20px;
        align-items: start;
    }

    .detail-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 6px;
    }

    .card-title-serif {
        font-size: 20px;
        font-weight: 700;
        color: #1C3562;
        margin: 0;
    }

    .card-subtitle-serif {
        font-size: 14px;
        font-weight: 400;
        color: #475974;
        margin-bottom: 18px;
    }

    .pill-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 11px;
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

    .detail-spec-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 10px 0;
        border-bottom: 1px solid rgba(71, 89, 116, 0.12);
        font-size: 13px;
    }

    .detail-spec-label {
        color: #475974;
    }

    .detail-spec-val {
        color: #1C3562;
        font-weight: 500;
        text-align: right;
    }

    .btn-action-primary {
        background: #1C3562;
        color: #F9FAFC;
        font-weight: 600;
        font-size: 13px;
        padding: 9px 18px;
        border-radius: 8px;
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
        color: #F9FAFC;
    }

    .btn-action-outline {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.35);
        color: #1C3562;
        font-size: 13px;
        font-weight: 500;
        padding: 9px 16px;
        border-radius: 8px;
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
        color: #1C3562;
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
        line-height: 1.45;
    }

    @media (max-width: 900px) {
        .grid-detail-2 {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
@php
    $resDateFormatted = $reservation->reservation_date
        ? \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('l, d F Y')
        : '-';
    $paidAtText = $reservation->paid_at
        ? \Carbon\Carbon::parse($reservation->paid_at)->translatedFormat('d M Y · H.i') . ' WIB'
        : '-';
    $paymentLabel = $reservation->payment_status === 'lunas' ? 'lunas' : ($reservation->payment_label ?? 'belum bayar');
@endphp

<!-- Navigasi Kembali -->
<div class="show-back-nav">
    <a href="{{ route('history.index') }}" class="back-btn-pill">
        <svg fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
        <span>Kembali ke riwayat reservasi</span>
    </a>
</div>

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
            <div class="page-eyebrow">Pelanggan / Desktop / Riwayat Reservasi / Detail</div>
            <h1 class="hist-h1 font-serif">Detail Riwayat {{ $reservation->booking_code }}</h1>
            <p class="page-subtitle">Rincian sesi latihan yang telah selesai, bukti pembayaran, dan linimasa aktivitas reservasi.</p>
        </div>
    </div>
</div>

<!-- Grid 2 Kolom: Detail Reservasi & Aktivitas Reservasi -->
<div class="grid-detail-2">
    <!-- Kartu Kiri: Detail Reservasi Selesai -->
    <div class="cust-card">
        <div class="detail-card-head">
            <h2 class="card-title-serif font-serif">Detail {{ $reservation->booking_code }}</h2>
            <span class="pill-badge badge-completed-paid">
                {{ ucfirst($reservation->status_label ?? 'Selesai') }} &middot; {{ $paymentLabel }}
            </span>
        </div>
        <div class="card-subtitle-serif">
            {{ $reservation->studio?->name ?? 'Studio Musik' }} &middot; {{ $resDateFormatted }}
        </div>

        <div class="detail-spec-row">
            <span class="detail-spec-label">ID Booking</span>
            <span class="detail-spec-val num-tabular" style="font-weight: 700;">{{ $reservation->booking_code }}</span>
        </div>

        <div class="detail-spec-row">
            <span class="detail-spec-label">Studio</span>
            <span class="detail-spec-val">{{ $reservation->studio?->name ?? 'Studio Musik' }}</span>
        </div>

        <div class="detail-spec-row">
            <span class="detail-spec-label">Waktu Latihan</span>
            <span class="detail-spec-val">{{ $reservation->start_time }}–{{ $reservation->end_time }}</span>
        </div>

        <div class="detail-spec-row">
            <span class="detail-spec-label">Tarif &times; Durasi</span>
            <span class="detail-spec-val">
                Rp{{ number_format($reservation->studio?->price_per_hour ?? 0, 0, ',', '.') }} &times; {{ $reservation->duration_hours }} jam
            </span>
        </div>

        <div class="detail-spec-row">
            <span class="detail-spec-label">Total Dibayar</span>
            <span class="detail-spec-val" style="font-size: 15px; font-weight: 700; color: #1C3562;">
                Rp{{ number_format($reservation->total_price, 0, ',', '.') }}
            </span>
        </div>

        <div class="detail-spec-row">
            <span class="detail-spec-label">Metode Pembayaran</span>
            <span class="detail-spec-val">{{ $reservation->payment_method ?? 'Transfer bank' }}</span>
        </div>

        <div class="detail-spec-row" style="border-bottom: none;">
            <span class="detail-spec-label">Waktu Pembayaran</span>
            <span class="detail-spec-val">{{ $paidAtText }}</span>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 22px; flex-wrap: wrap;">
            <a href="{{ route('history.receipt', $reservation) }}" target="_blank" class="btn-action-outline">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Unduh bukti</span>
            </a>

            <a href="{{ route('reservations.create', ['studio_id' => $reservation->studio_id]) }}" class="btn-action-primary">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Pesan lagi</span>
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
                    {{ $reservation->reservation_date ? \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('d M Y') : '-' }} &middot; {{ $reservation->end_time }} WIB
                </div>
                <div class="timeline-title">Sesi latihan selesai</div>
                <div class="timeline-desc">
                    Sesi latihan di {{ $reservation->studio?->name ?? 'Studio Musik' }} telah terlaksana dengan durasi {{ $reservation->duration_hours }} jam.
                </div>
            </div>

            @foreach ($reservation->extensions as $ext)
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">
                        {{ $ext->created_at ? $ext->created_at->translatedFormat('d M Y · H.i') : '-' }} WIB
                    </div>
                    <div class="timeline-title">
                        Perpanjangan waktu (+{{ $ext->extra_hours ?? 1 }} jam) &middot; {{ ucfirst(str_replace('_', ' ', (string) $ext->status)) }}
                    </div>
                    <div class="timeline-desc">
                        Penambahan waktu sesi hingga {{ $ext->new_end_time ?? '-' }} dengan biaya tambahan Rp{{ number_format($ext->extra_cost ?? 0, 0, ',', '.') }}.
                    </div>
                </div>
            @endforeach

            <!-- Log 2: Reservasi Dikonfirmasi -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-date">
                    {{ $reservation->paid_at ? \Carbon\Carbon::parse($reservation->paid_at)->translatedFormat('d M Y · H.i') : ($reservation->created_at ? $reservation->created_at->translatedFormat('d M Y · H.i') : '-') }} WIB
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
                    {{ $reservation->paid_at ? \Carbon\Carbon::parse($reservation->paid_at)->translatedFormat('d M Y · H.i') : ($reservation->created_at ? $reservation->created_at->translatedFormat('d M Y · H.i') : '-') }} WIB
                </div>
                <div class="timeline-title">Pembayaran Rp{{ number_format($reservation->total_price, 0, ',', '.') }} diterima</div>
                <div class="timeline-desc">
                    Pembayaran telah diverifikasi lunas melalui {{ $reservation->payment_method ?? 'Transfer bank' }}.
                </div>
            </div>

            <!-- Log 4: Reservasi Dibuat -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-date">
                    {{ $reservation->created_at ? $reservation->created_at->translatedFormat('d M Y · H.i') : '-' }} WIB
                </div>
                <div class="timeline-title">Reservasi dibuat oleh {{ $reservation->user?->name ?? auth()->user()->name }}</div>
                <div class="timeline-desc">
                    Kode reservasi {{ $reservation->booking_code }} diterbitkan secara otomatis oleh sistem.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
