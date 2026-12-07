@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan — Studio Musik Positif')

@section('page_css')
<style>
    /* Grid 3 Kartu Statistik */
    .dash-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
        width: 100%;
        margin-bottom: 24px;
    }

    .stat-box {
        min-width: 0;
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.05);
        border-radius: 10px;
        padding: 20px 24px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .stat-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(28, 53, 98, 0.07);
    }

    .stat-label {
        font-size: 12px;
        color: #475974;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 700;
        line-height: 1.15;
        color: #1C3562;
    }

    .stat-number.amber {
        color: #1C3562;
    }

    .stat-sub {
        font-size: 11.5px;
        color: #475974;
    }

    /* Baris 2: Kartu Jadwal Terdekat Lebar Penuh */
    .dash-row-2 {
        display: grid;
        grid-template-columns: 1fr;
        width: 100%;
        gap: 16px;
        margin-bottom: 24px;
    }

    /* Kartu Jadwal Terdekat */
    .nearest-card {
        width: 100%;
        box-sizing: border-box;
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.05);
        border-radius: 10px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .nearest-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .nearest-studio-title {
        font-size: 22px;
        font-weight: 400;
        color: #1C3562;
        line-height: 1.25;
        margin-bottom: 6px;
    }

    .nearest-datetime {
        font-size: 13.5px;
        color: #475974;
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .nearest-datetime strong {
        color: #1C3562;
    }

    .nearest-divider {
        height: 1px;
        background: rgba(71, 89, 116, 0.16);
        margin: 16px 0;
    }

    .nearest-total-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .nearest-total-label {
        font-size: 12.5px;
        color: #475974;
    }

    .nearest-total-price {
        font-size: 18px;
        font-weight: 700;
        color: #1C3562;
    }

    .nearest-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Tabel Reservasi Terbaru */
    .table-card {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.05);
        border-radius: 10px;
        padding: 24px;
    }

    .table-container {
        overflow-x: auto;
        margin-top: 16px;
    }

    .dash-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    .dash-table th {
        background: #F1F4F9;
        color: #475974;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 16px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.18);
        white-space: nowrap;
    }

    .dash-table td {
        padding: 14px 16px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.12);
        color: #1E293B;
        vertical-align: middle;
        white-space: nowrap;
    }

    .dash-table tbody tr:hover {
        background: rgba(28, 53, 98, 0.03);
    }

    .cell-primary {
        color: #1C3562;
        font-weight: 500;
    }

    .cell-sub {
        font-size: 11.5px;
        color: #475974;
        margin-top: 2px;
    }

    .cell-action {
        color: #1C3562;
        font-size: 12.5px;
        cursor: pointer;
    }

    .cell-action:hover {
        text-decoration: underline;
    }

    .btn-action-detail {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.3);
        color: #1C3562;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.15s ease;
    }

    .btn-action-detail:hover {
        border-color: #1C3562;
        background: rgba(28, 53, 98, 0.05);
        color: #1C3562;
    }

    .btn-action-pesan {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.3);
        color: #1C3562;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.15s ease;
    }

    .btn-action-pesan:hover {
        border-color: #1C3562;
        background: rgba(28, 53, 98, 0.05);
        color: #1C3562;
    }

    /* Responsive */
    @media (max-width: 960px) {
        .dash-stats-grid {
            grid-template-columns: 1fr;
        }

        .dash-row-2 {
            grid-template-columns: 1fr;
        }
    }

    /* Pil Sapaan Waktu Dinamis */
    .dashboard-greeting {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
        padding: 5px 13px;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(160, 170, 84, 0.42);
        border-radius: 999px;
        font-family: var(--font-jakarta, 'Plus Jakarta Sans', sans-serif);
        font-size: 13px;
        font-weight: 400;
        line-height: 1.4;
        color: #475974;
        box-shadow: 0 1px 4px rgba(28, 53, 98, 0.04);
        max-width: 100%;
        flex-wrap: wrap;
    }

    .dashboard-greeting .greeting-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #7D8738;
        flex-shrink: 0;
    }

    .dashboard-greeting .greeting-user {
        font-weight: 600;
        color: #1C3562;
        text-transform: capitalize;
    }
</style>
@endsection

@section('content')
@php
    // Helper format tanggal Indonesia
    $formatIndoFull = function($dateStr) {
        if (!$dateStr) return '-';
        $days = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
        $months = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        $dt = \Carbon\Carbon::parse($dateStr);
        $dayName = $days[$dt->format('l')] ?? $dt->format('l');
        $monthName = $months[$dt->month] ?? $dt->format('F');
        return $dayName . ', ' . $dt->day . ' ' . $monthName . ' ' . $dt->year;
    };

    $formatIndoShort = function($dateStr) {
        if (!$dateStr) return '-';
        $months = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
        $dt = \Carbon\Carbon::parse($dateStr);
        $monthName = $months[$dt->month] ?? $dt->format('M');
        return $dt->day . ' ' . $monthName . ' ' . $dt->year;
    };

    $jakartaHour = now('Asia/Jakarta')->hour;
    if ($jakartaHour >= 4 && $jakartaHour < 11) {
        $greeting = 'Selamat pagi';
        $greetingPeriod = 'pagi';
    } elseif ($jakartaHour >= 11 && $jakartaHour < 15) {
        $greeting = 'Selamat siang';
        $greetingPeriod = 'siang';
    } elseif ($jakartaHour >= 15 && $jakartaHour < 18) {
        $greeting = 'Selamat sore';
        $greetingPeriod = 'sore';
    } else {
        $greeting = 'Selamat malam';
        $greetingPeriod = 'malam';
    }
@endphp

<!-- ================= 1. HEADER HALAMAN ================= -->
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
            <div class="page-eyebrow">Pelanggan / Desktop / Dashboard</div>
            <h1 class="page-h1 font-serif">Dashboard Pelanggan</h1>
            <div class="dashboard-greeting" id="dashboardGreeting">
                <span class="greeting-icon" id="greetingIcon" aria-hidden="true">
                    @if ($greetingPeriod === 'pagi')
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v4M4.93 10.93l1.41 1.41M2 18h2M20 18h2M17.66 12.34l1.41-1.41M22 22H2M8 6l4-4 4 4M16 18a4 4 0 0 0-8 0" />
                        </svg>
                    @elseif ($greetingPeriod === 'siang')
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                        </svg>
                    @elseif ($greetingPeriod === 'sore')
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 10V2M4.93 10.93l1.41 1.41M2 18h2M20 18h2M17.66 12.34l1.41-1.41M22 22H2M16 6l-4 4-4-4M16 18a4 4 0 0 0-8 0" />
                        </svg>
                    @else
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                        </svg>
                    @endif
                </span>
                <span>
                    <span id="greetingText">{{ $greeting }}</span>, <strong class="greeting-user">{{ auth()->user()->name }}</strong> &middot; Siap bermusik hari ini?
                </span>
            </div>
        </div>
    </div>
</div>

<!-- ================= 2. BARIS 1: 3 KARTU RINGKASAN STATISTIK ================= -->
<div class="dash-stats-grid">
    <!-- Kartu 1: Reservasi Aktif -->
    <div class="stat-box">
        <div class="stat-label">Reservasi aktif</div>
        <div class="stat-number font-serif">{{ $activeReservationsCount }}</div>
        <div class="stat-sub">Sesi terkonfirmasi &amp; menunggu bayar</div>
    </div>

    <!-- Kartu 2: Jadwal Bulan Ini -->
    <div class="stat-box">
        <div class="stat-label">Jadwal bulan ini</div>
        <div class="stat-number font-serif">{{ $monthlySessionsCount }} sesi</div>
        <div class="stat-sub">Bulan {{ date('F Y') }}</div>
    </div>

    <!-- Kartu 3: Belum Dibayar -->
    <div class="stat-box">
        <div class="stat-label">Belum dibayar</div>
        <div class="stat-number font-serif amber">Rp{{ number_format($unpaidTotal, 0, ',', '.') }}</div>
        <div class="stat-sub">Total tagihan menunggu pembayaran</div>
    </div>
</div>

<!-- ================= 3. BARIS 2: JADWAL TERDEKAT (LEBAR PENUH) ================= -->
<div class="dash-row-2">
    <!-- Kartu Jadwal Terdekat -->
    <div class="nearest-card" id="jadwal-terdekat">
        <div>
            <div class="nearest-header">
                <h2 class="card-h2 font-serif">Jadwal Terdekat</h2>
                @if ($nearest)
                    @php
                        $st = strtolower($nearest->status);
                        $badgeClass = 'badge-amber';
                        if ($st === 'dikonfirmasi' || $st === 'confirmed') {
                            $badgeClass = 'badge-green';
                        } elseif ($st === 'selesai') {
                            $badgeClass = 'badge-gray';
                        }
                    @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ $nearest->booking_code }} &middot; {{ $nearest->status_label }}
                    </span>
                @endif
            </div>

            @if ($nearest)
                <div class="nearest-studio-title font-serif">
                    {{ $nearest->studio?->name ?? 'Studio Musik' }}
                </div>
                <div class="nearest-datetime">
                    <strong>{{ $formatIndoFull($nearest->reservation_date) }}</strong>
                    <span>{{ $nearest->start_time }}–{{ $nearest->end_time }} &middot; {{ $nearest->duration_hours }} jam</span>
                    @if ($nearest->extensions->isNotEmpty())
                        @php
                            $latestNearestExt = $nearest->extensions->sortByDesc('id')->first();
                            $nearestExtRange = $nearest->end_time . '–' . $latestNearestExt->new_end_time;
                        @endphp
                        <span style="color: #A0AA54; font-size: 12px; margin-top: 2px;">
                            + Perpanjangan {{ $latestNearestExt->extra_hours }} jam ({{ $nearestExtRange }})
                        </span>
                    @endif
                </div>

                <div class="nearest-divider"></div>

                <div class="nearest-total-row">
                    <span class="nearest-total-label">
                        Total &middot; {{ $nearest->payment_label }}
                    </span>
                    <span class="nearest-total-price">
                        Rp{{ number_format($nearest->total_price, 0, ',', '.') }}
                    </span>
                </div>
            @else
                <div style="padding: 24px 0; text-align: center;">
                    <p style="font-size: 14px; color: #475974; margin-bottom: 6px;">
                        Belum ada jadwal latihan terdekat.
                    </p>
                    <p style="font-size: 12px; color: #475974;">
                        Pilih studio dan jadwalkan sesi latihan bandmu sekarang.
                    </p>
                </div>
            @endif
        </div>

        <div class="nearest-actions">
            @if ($nearest)
                <a href="{{ route('reservations.show', $nearest->id) }}" class="btn-dark">
                    Lihat detail
                </a>
            @endif
            <a href="{{ route('reservations.create') }}" class="btn-amber">
                Reservasi baru
            </a>
        </div>
    </div>
</div>

<!-- ================= 4. BARIS 3: KARTU LEBAR PENUH (Reservasi Terbaru) ================= -->
<div class="table-card" id="reservasi-terbaru">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 8px;">
        <div>
            <h2 class="card-h2 font-serif" style="margin-bottom: 2px;">Reservasi Terbaru</h2>
            <div class="card-sub">Daftar riwayat pemesanan studio musikmu</div>
        </div>
        <a href="{{ route('reservations.index') }}" class="btn-header-action">
            <span>Lihat semua</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14M12 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    @if ($reservations->isEmpty())
        <div style="text-align: center; padding: 40px 16px;">
            <p style="color: #475974; font-size: 14px; margin-bottom: 12px;">
                Belum ada riwayat reservasi yang tercatat.
            </p>
            <a href="{{ route('reservations.create') }}" class="btn-amber">
                + Buat Reservasi Sekarang
            </a>
        </div>
    @else
        <div class="table-container">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>ID / studio</th>
                        <th>Tanggal &amp; jam</th>
                        <th>Total</th>
                        <th>Reservasi</th>
                        <th>Pembayaran</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservations as $res)
                        @php
                            $st = strtolower($res->status);
                            $badgeRes = 'badge-amber';
                            if ($st === 'dikonfirmasi' || $st === 'confirmed') {
                                $badgeRes = 'badge-green';
                            } elseif ($st === 'selesai') {
                                $badgeRes = 'badge-gray';
                            } elseif ($st === 'dibatalkan' || $st === 'cancelled') {
                                $badgeRes = 'badge-red';
                            }

                            $paySt = strtolower($res->payment_status);
                            $badgePay = ($paySt === 'lunas' || $paySt === 'paid') ? 'badge-green' : 'badge-amber';

                            // Aksi kontekstual
                            $actionUrl = route('reservations.index');
                            $actionText = 'Detail';
                            if ($st === 'dikonfirmasi') {
                                $actionUrl = route('extensions.create', ['reservation_id' => $res->id]);
                                $actionText = 'Perpanjang';
                            } elseif ($paySt === 'belum_bayar') {
                                $actionUrl = route('reservations.payment', $res->id);
                                $actionText = 'Bayar sekarang';
                            } elseif ($st === 'selesai') {
                                $actionUrl = route('reservations.create', ['studio_id' => $res->studio_id]);
                                $actionText = 'Pesan lagi';
                            }
                        @endphp
                        <tr>
                            <!-- ID / studio -->
                            <td>
                                <div class="cell-primary num-tabular" style="color: #1C3562; font-weight: 600;">
                                    {{ $res->booking_code }}
                                </div>
                                <div class="cell-sub">
                                    {{ $res->studio?->name ?? 'Studio Musik' }}
                                </div>
                            </td>

                            <!-- Tanggal & jam -->
                            <td>
                                <div class="cell-primary">
                                    {{ $formatIndoShort($res->reservation_date) }}
                                </div>
                                <div class="cell-sub">
                                    {{ $res->start_time }}–{{ $res->end_time }}
                                </div>
                            </td>

                            <!-- Total -->
                            <td>
                                <span class="cell-primary">
                                    Rp{{ number_format($res->total_price, 0, ',', '.') }}
                                </span>
                            </td>

                            <!-- Status Reservasi -->
                            <td>
                                <span class="badge {{ $badgeRes }}">
                                    {{ ucfirst($res->status_label) }}
                                </span>
                                @if ($res->extensions->isNotEmpty())
                                    @php
                                        $latestExt = $res->extensions->sortByDesc('id')->first();
                                        $extStatusLabel = ucfirst($latestExt->status_label ?? $latestExt->status);
                                    @endphp
                                    <div style="display: flex; align-items: center; gap: 4px; font-size: 11px; color: #475974; margin-top: 4px;">
                                        <span>+ Perpanjangan {{ $latestExt->extra_hours }} jam &middot; {{ $extStatusLabel }}</span>
                                    </div>
                                @endif
                            </td>

                            <!-- Status Pembayaran -->
                            <td>
                                <span class="badge {{ $badgePay }}">
                                    {{ ucfirst($res->payment_label) }}
                                </span>
                            </td>

                            <!-- Tindakan -->
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <a href="{{ route('reservations.show', $res->id) }}" class="btn-action-detail">
                                        Detail
                                    </a>
                                    @if ($paySt === 'belum_bayar' && $st !== 'dibatalkan')
                                        <a href="{{ route('reservations.payment', $res->id) }}" class="btn-action-detail" style="border-color: rgba(160, 170, 84, 0.5); color: #4B531B; background: rgba(160, 170, 84, 0.15); font-weight: 600;">
                                            Bayar
                                        </a>
                                    @endif
                                    <a href="{{ route('reservations.create', ['studio_id' => $res->studio_id]) }}" class="btn-action-pesan">
                                        Pesan
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@section('page_js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const greetingTextEl = document.getElementById('greetingText');
        const greetingIconEl = document.getElementById('greetingIcon');
        if (!greetingTextEl || !greetingIconEl) {
            return;
        }

        const icons = {
            pagi: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M4.93 10.93l1.41 1.41M2 18h2M20 18h2M17.66 12.34l1.41-1.41M22 22H2M8 6l4-4 4 4M16 18a4 4 0 0 0-8 0" /></svg>',
            siang: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" /></svg>',
            sore: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 10V2M4.93 10.93l1.41 1.41M2 18h2M20 18h2M17.66 12.34l1.41-1.41M22 22H2M16 6l-4 4-4-4M16 18a4 4 0 0 0-8 0" /></svg>',
            malam: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" /></svg>'
        };

        const hour = new Date().getHours();
        let text = 'Selamat malam';
        let period = 'malam';

        if (hour >= 4 && hour < 11) {
            text = 'Selamat pagi';
            period = 'pagi';
        } else if (hour >= 11 && hour < 15) {
            text = 'Selamat siang';
            period = 'siang';
        } else if (hour >= 15 && hour < 18) {
            text = 'Selamat sore';
            period = 'sore';
        }

        greetingTextEl.textContent = text;
        greetingIconEl.innerHTML = icons[period];
    });
</script>
@endsection
