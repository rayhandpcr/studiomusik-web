@extends('layouts.admin')

@section('title', 'Permintaan Perpanjangan — Studio Musik Positif')

@section('page_css')
<style>
    /* Header Halaman */
    .ext-header {
        margin-bottom: 24px;
    }

    .ext-eyebrow {
        font-size: 11px;
        color: #475974;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .ext-h1 {
        font-size: 32px;
        font-weight: 400;
        color: #1C3562;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    .ext-sub {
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

    .card-subtitle-serif {
        font-size: 20px;
        font-weight: 400;
        color: #1C3562;
        margin-bottom: 14px;
    }

    /* Baris Filter 2 Kolom */
    .filter-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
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

    /* Tabel Antrean */
    .table-container {
        overflow-x: auto;
        border: 1px solid rgba(71, 89, 116, 0.16);
        border-radius: 8px;
    }

    .admin-ext-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .admin-ext-table thead th {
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

    .admin-ext-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.12);
        color: #1C3562;
        vertical-align: middle;
    }

    .admin-ext-table tbody tr:last-child td {
        border-bottom: none;
    }

    .admin-ext-table tbody tr {
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .admin-ext-table tbody tr:hover td {
        background: rgba(28, 53, 98, 0.03);
    }

    .admin-ext-table tbody tr.row-selected td {
        background: rgba(28, 53, 98, 0.06);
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

    .badge-confirmed {
        background: rgba(160, 170, 84, 0.20);
        color: #4B531B;
        border: 1px solid rgba(160, 170, 84, 0.50);
    }

    .badge-pending {
        background: rgba(71, 89, 116, 0.12);
        color: #1C3562;
        border: 1px solid rgba(71, 89, 116, 0.32);
    }

    .badge-cancelled {
        background: rgba(185, 28, 28, 0.10);
        color: #B91C1C;
        border: 1px solid rgba(185, 28, 28, 0.28);
    }

    /* Grid 2 Kolom Baris 2 */
    .grid-detail-2 {
        display: grid;
        grid-template-columns: 1.15fr 1fr;
        gap: 20px;
        margin-top: 20px;
    }

    /* Detail Row */
    .detail-spec-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid rgba(71, 89, 116, 0.10);
        font-size: 13px;
    }

    .detail-spec-label {
        color: #475974;
    }

    .detail-spec-val {
        color: #1C3562;
        font-weight: 500;
    }

    .detail-divider {
        height: 1px;
        background: rgba(71, 89, 116, 0.16);
        margin: 14px 0;
    }

    /* Box Ketersediaan */
    .avail-status-box {
        padding: 12px 14px;
        border-radius: 8px;
        margin-bottom: 14px;
        font-size: 12.5px;
    }

    .avail-safe {
        background: rgba(160, 170, 84, 0.15);
        border: 1px solid rgba(160, 170, 84, 0.40);
        color: #4B531B;
    }

    .avail-conflict {
        background: rgba(185, 28, 28, 0.10);
        border: 1px solid rgba(185, 28, 28, 0.30);
        color: #B91C1C;
    }

    /* Form Kontrol Keputusan */
    .decision-textarea {
        width: 100%;
        background: #F9FAFC;
        border: 1px solid rgba(71, 89, 116, 0.25);
        border-radius: 7px;
        padding: 9px 12px;
        font-size: 13px;
        color: #1C3562;
        outline: none;
        resize: vertical;
        box-sizing: border-box;
        font-family: inherit;
    }

    .decision-textarea:focus {
        border-color: #1C3562;
    }

    .btn-actions-row {
        display: flex;
        gap: 10px;
        margin-top: 14px;
    }

    .btn-approve-primary {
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

    .btn-approve-primary:hover:not(:disabled) {
        background: #15284B;
    }

    .btn-approve-primary:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .btn-reject-danger {
        background: #FFFFFF;
        border: 1px solid rgba(185, 28, 28, 0.35);
        color: #B91C1C;
        font-size: 13px;
        font-weight: 500;
        padding: 9px 18px;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-reject-danger:hover {
        background: rgba(185, 28, 28, 0.06);
    }

    .btn-outline-check {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.32);
        color: #1C3562;
        font-size: 12.5px;
        font-weight: 500;
        padding: 7px 14px;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 12px;
    }

    .btn-outline-check:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
    }

    .note-micro {
        font-size: 11.5px;
        color: #475974;
        margin-top: 12px;
        line-height: 1.5;
        display: block;
    }

    /* Kartu Informasi Penting */
    .card-warning-conflict {
        background: #FFFFFF;
        border: 1px solid rgba(185, 28, 28, 0.38);
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(185, 28, 28, 0.06);
        padding: 22px 24px;
        margin-top: 20px;
    }

    .warning-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 8px;
    }

    @media (max-width: 900px) {
        .filter-grid-2 {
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
                <circle cx="12" cy="12" r="9" />
                <path d="M12 7v5l3 2" />
            </svg>
        </div>
        <div class="page-header-text">
            <div class="page-eyebrow">Admin / Desktop / Kelola Perpanjangan</div>
            <h1 class="ext-h1 font-serif">Kelola Perpanjangan</h1>
            <p class="page-subtitle">Periksa ketersediaan jam tambahan sebelum menyetujui atau menolak pengajuan.</p>
        </div>
    </div>
</div>

<!-- ================= KARTU 1: ANTREAN PERMINTAAN ================= -->
<div class="admin-card">
    <h2 class="card-title-serif font-serif">Antrean Permintaan</h2>

    <!-- Baris Filter 2 Kolom -->
    <form method="GET" action="{{ route('admin.extensions.index') }}" class="filter-grid-2">
        <!-- Filter Status -->
        <div class="filter-col">
            <label class="filter-label" for="extStatusFilter">Status</label>
            <select id="extStatusFilter" name="status" class="input-filter" onchange="this.form.submit()">
                <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu persetujuan</option>
                <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua status</option>
                <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <!-- Filter Cari ID Reservasi -->
        <div class="filter-col">
            <label class="filter-label" for="searchExt">Cari ID reservasi</label>
            <div style="display: flex; gap: 8px;">
                <input type="text" id="searchExt" name="search" value="{{ request('search') }}" placeholder="Studio-001" class="input-filter">
                <button type="submit" class="btn-approve-primary" style="padding: 0 16px; height: 38px;">Cari</button>
            </div>
        </div>
    </form>

    <!-- Tabel Antrean (6 Kolom persis Foto 2) -->
    <div class="table-container">
        <table class="admin-ext-table">
            <thead>
                <tr>
                    <th>Reservasi</th>
                    <th>Pelanggan / studio</th>
                    <th>Jadwal awal</th>
                    <th>Tambahan</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @if ($extensions->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 36px 14px; color: #475974;">
                            Tidak ada antrean permintaan perpanjangan saat ini.
                        </td>
                    </tr>
                @else
                    @foreach ($extensions as $ext)
                        @php
                            $isSelected = ($selectedExtension && $selectedExtension->id === $ext->id);
                            $custName = $ext->reservation?->user ? explode(' ', $ext->reservation->user->name)[0] : '-';
                            $studioName = $ext->reservation?->studio?->name ?? 'Studio';
                            $dateStr = $ext->reservation?->reservation_date ? \Carbon\Carbon::parse($ext->reservation->reservation_date)->translatedFormat('d M') : '-';
                        @endphp
                        <tr class="{{ $isSelected ? 'row-selected' : '' }}" onclick="window.location='{{ route('admin.extensions.index', array_merge(request()->query(), ['selected' => $ext->id])) }}#detail-pengajuan'">
                            <!-- Kolom 1: Reservasi -->
                            <td>
                                <strong style="font-family: monospace; font-size: 13px;">{{ $ext->reservation?->booking_code ?? '-' }}</strong>
                            </td>

                            <!-- Kolom 2: Pelanggan / studio -->
                            <td>
                                <strong>{{ $custName }}</strong> / <span style="color: #475974;">{{ $studioName }}</span>
                            </td>

                            <!-- Kolom 3: Jadwal awal -->
                            <td>
                                <strong>{{ $dateStr }}</strong><br>
                                <span style="color: #475974; font-size: 12px;">{{ $ext->reservation?->start_time }}–{{ $ext->reservation?->end_time }}</span>
                            </td>

                            <!-- Kolom 4: Tambahan -->
                            <td>
                                <strong>{{ $ext->reservation?->end_time }}–{{ $ext->new_end_time }}</strong><br>
                                <span style="color: #475974; font-size: 12px;">{{ $ext->extra_hours }} jam</span>
                            </td>

                            <!-- Kolom 5: Biaya -->
                            <td style="font-weight: 600;">
                                Rp{{ number_format($ext->extra_cost, 0, ',', '.') }}
                            </td>

                            <!-- Kolom 6: Status -->
                            <td>
                                @if ($ext->status === 'disetujui')
                                    <span class="pill-badge badge-confirmed">disetujui</span>
                                @elseif ($ext->status === 'ditolak')
                                    <span class="pill-badge badge-cancelled">ditolak</span>
                                @else
                                    <span class="pill-badge badge-pending">menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px; font-size: 12.5px; color: #475974;">
        <div>Menampilkan {{ $extensions->firstItem() ?? 0 }}–{{ $extensions->lastItem() ?? 0 }} dari {{ $extensions->total() }} permintaan</div>
        <div>{{ $extensions->links() }}</div>
    </div>
</div>

<!-- ================= BARIS 2: GRID 2 KOLOM (DETAIL & KEPUTUSAN) ================= -->
@if ($selectedExtension && $selectedExtension->reservation)
    @php
        $res = $selectedExtension->reservation;
        $totalIfApproved = (int) $res->total_price + (int) $selectedExtension->extra_cost;
    @endphp

    <div class="grid-detail-2" id="detail-pengajuan">
        <!-- Kartu Kiri: Rincian Pengajuan -->
        <div class="admin-card">
            <h2 class="card-title-serif font-serif" style="margin-bottom: 2px;">
                Pengajuan {{ $res->booking_code }}
            </h2>
            <div class="card-subtitle-serif font-serif">
                {{ $res->user?->name ?? 'Pelanggan' }} &middot; {{ $res->studio?->name ?? 'Studio' }}
            </div>

            <!-- Baris Rincian Spesifikasi -->
            <div class="detail-spec-row">
                <span class="detail-spec-label">Jadwal awal</span>
                <span class="detail-spec-val">
                    {{ \Carbon\Carbon::parse($res->reservation_date)->translatedFormat('d M') }} &middot; {{ $res->start_time }}–{{ $res->end_time }}
                </span>
            </div>

            <div class="detail-spec-row">
                <span class="detail-spec-label">Tambahan diminta</span>
                <span class="detail-spec-val" style="color: #1C3562; font-weight: 600;">
                    {{ $res->end_time }}–{{ $selectedExtension->new_end_time }} &middot; {{ $selectedExtension->extra_hours }} jam
                </span>
            </div>

            <div class="detail-spec-row">
                <span class="detail-spec-label">Biaya awal &middot; {{ $res->payment_status }}</span>
                <span class="detail-spec-val">
                    Rp{{ number_format($res->total_price, 0, ',', '.') }}
                </span>
            </div>

            <div class="detail-spec-row">
                <span class="detail-spec-label">Biaya tambahan</span>
                <span class="detail-spec-val">
                    Rp{{ number_format($selectedExtension->extra_cost, 0, ',', '.') }}
                </span>
            </div>

            <div class="detail-spec-row" style="padding-top: 10px; border-bottom: none;">
                <span class="detail-spec-label" style="font-weight: 600; color: #1C3562;">Total jika disetujui</span>
                <span class="detail-spec-val" style="font-size: 15px; font-weight: 700; color: #1C3562;">
                    Rp{{ number_format($totalIfApproved, 0, ',', '.') }}
                </span>
            </div>

            <div class="detail-divider"></div>

            <!-- Alasan Pelanggan -->
            <div style="margin-bottom: 12px;">
                <span style="font-size: 12px; font-weight: 600; color: #475974; display: block; margin-bottom: 4px;">Alasan pelanggan</span>
                <p style="font-size: 13px; color: #1C3562; line-height: 1.5; margin: 0; background: #F9FAFC; padding: 10px 12px; border-radius: 6px; border: 1px solid rgba(71, 89, 116, 0.16);">
                    {{ $selectedExtension->reason ?: 'Tidak ada alasan tambahan.' }}
                </p>
            </div>

            <!-- Waktu Pengajuan -->
            <span style="font-size: 11.5px; color: #475974;">
                Pengajuan: {{ $selectedExtension->created_at ? $selectedExtension->created_at->translatedFormat('d M Y · H.i') : '-' }} WIB
            </span>
        </div>

        <!-- Kartu Kanan: Cek Bentrok & Keputusan -->
        <div class="admin-card">
            <h2 class="card-title-serif font-serif" style="margin-bottom: 8px;">Cek Bentrok &amp; Keputusan</h2>

            <!-- Tombol Cek Ulang Ketersediaan via AJAX -->
            <button type="button" id="btnRecheck" class="btn-outline-check">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Cek ulang ketersediaan
            </button>

            <!-- Kotak Status Bentrok -->
            <div id="availStatusBox" class="avail-status-box {{ $hasConflict ? 'avail-conflict' : 'avail-safe' }}">
                @if ($hasConflict && $conflictingReservation)
                    <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                        <span class="pill-badge badge-cancelled">Bentrok &middot; {{ $res->end_time }}–{{ $selectedExtension->new_end_time }}</span>
                    </div>
                    <div>
                        Slot jam {{ $conflictingReservation->start_time }}–{{ $conflictingReservation->end_time }} telah dipesan untuk <strong>{{ $conflictingReservation->booking_code }}</strong> ({{ $conflictingReservation->user?->name ?? 'Pelanggan lain' }}).
                    </div>
                @else
                    <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                        <span class="pill-badge badge-confirmed">Tersedia &middot; {{ $res->end_time }}–{{ $selectedExtension->new_end_time }}</span>
                    </div>
                    <div>
                        Tidak ada bentrok jadwal untuk pengajuan {{ $selectedExtension->extra_hours }} jam ini.
                    </div>
                @endif
            </div>

            <!-- Form Keputusan (Setujui / Tolak) -->
            <form id="decisionForm" method="POST" action="">
                @csrf
                <div style="margin-bottom: 12px;">
                    <label class="filter-label" for="adminNotesText" style="margin-bottom: 5px; display: block;">Catatan keputusan</label>
                    <textarea id="adminNotesText" name="admin_notes" rows="3" placeholder="Tulis catatan untuk pelanggan..." class="decision-textarea">{{ $selectedExtension->admin_notes }}</textarea>
                </div>

                <!-- 2 Tombol Sejajar -->
                <div class="btn-actions-row">
                    <!-- Tombol Setujui -->
                    <button type="submit"
                            formaction="{{ route('admin.extensions.approve', $selectedExtension) }}"
                            class="btn-approve-primary"
                            id="btnApprove"
                            {{ $hasConflict || $selectedExtension->status !== 'menunggu' ? 'disabled' : '' }}>
                        Setujui
                    </button>

                    <!-- Tombol Tolak -->
                    <button type="submit"
                            formaction="{{ route('admin.extensions.reject', $selectedExtension) }}"
                            class="btn-reject-danger"
                            id="btnReject"
                            {{ $selectedExtension->status !== 'menunggu' ? 'disabled' : '' }}
                            onclick="return confirm('Tolak pengajuan perpanjangan {{ $res->booking_code }}?')">
                        Tolak
                    </button>
                </div>
            </form>

            <span class="note-micro">
                Jika disetujui: jadwal menjadi <strong>{{ $res->start_time }}–{{ $selectedExtension->new_end_time }}</strong> dan tagihan tambahan <strong>Rp{{ number_format($selectedExtension->extra_cost, 0, ',', '.') }}</strong> diterbitkan.<br>
                Jika ditolak: jadwal dan biaya awal tetap.
            </span>
        </div>
    </div>

    <!-- ================= BARIS 3: KARTU LEBAR PENUH (INFORMASI PENTING!!!) ================= -->
    <div class="card-warning-conflict">
        <div class="warning-header-row">
            <h2 class="card-title-serif font-serif" style="margin-bottom: 0; color: #B91C1C;">
                Informasi Penting!!!
            </h2>
            <span class="pill-badge badge-cancelled">
                Bentrok &middot; alternatif tambah {{ $altHours }} jam
            </span>
        </div>

        <p style="font-size: 13px; color: #475974; line-height: 1.6; margin-bottom: 16px;">
            @if ($hasConflict && $conflictingReservation)
                Pengajuan tambahan {{ $selectedExtension->extra_hours }} jam (pukul {{ $res->end_time }}–{{ $selectedExtension->new_end_time }}) bertabrakan dengan jadwal <strong>{{ $conflictingReservation->booking_code }}</strong> ({{ $conflictingReservation->start_time }}–{{ $conflictingReservation->end_time }}). Jika pelanggan membutuhkan tambahan waktu, disarankan untuk menyetujui alternatif {{ $altHours }} jam atau menolak dan menyarankan sesi di hari lain.
            @else
                Pemeriksaan otomatis mendeteksi bahwa slot perpanjangan hingga {{ $selectedExtension->new_end_time }} saat ini aman dari bentrok. Namun jika ada booking baru yang masuk bersamaan, tombol persetujuan akan dinonaktifkan secara otomatis.
            @endif
        </p>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="button" class="btn-approve-primary" style="opacity: 0.5; cursor: not-allowed;" disabled>
                Setujui (nonaktif jika bentrok)
            </button>
            <form method="POST" action="{{ route('admin.extensions.reject', $selectedExtension) }}" style="margin: 0;">
                @csrf
                <input type="hidden" name="admin_notes" value="Disarankan mengambil alternatif {{ $altHours }} jam karena jadwal setelahnya terisi.">
                <button type="submit" class="btn-reject-danger" onclick="return confirm('Tolak dan sarankan alternatif durasi ke pelanggan?')">
                    Tolak / sarankan {{ $altHours }} jam
                </button>
            </form>
        </div>
    </div>
@endif

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnRecheck = document.getElementById('btnRecheck');
        const availBox = document.getElementById('availStatusBox');
        const btnApprove = document.getElementById('btnApprove');

        if (btnRecheck && availBox) {
            btnRecheck.addEventListener('click', function () {
                availBox.className = 'avail-status-box';
                availBox.style.background = '#EEF2F6';
                availBox.style.color = '#475974';
                availBox.textContent = 'Memeriksa ketersediaan jadwal di database...';

                fetch(`{{ route('admin.extensions.check-availability') }}?extension_id={{ $selectedExtension?->id ?? 0 }}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.available) {
                            availBox.className = 'avail-status-box avail-safe';
                            availBox.innerHTML = `
                                <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                                    <span class="pill-badge badge-confirmed">Tersedia</span>
                                </div>
                                <div>${data.message}</div>
                            `;
                            if (btnApprove) btnApprove.disabled = false;
                        } else {
                            availBox.className = 'avail-status-box avail-conflict';
                            availBox.innerHTML = `
                                <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                                    <span class="pill-badge badge-cancelled">Bentrok</span>
                                </div>
                                <div>${data.message}</div>
                            `;
                            if (btnApprove) btnApprove.disabled = true;
                        }
                    })
                    .catch(err => {
                        availBox.className = 'avail-status-box avail-conflict';
                        availBox.textContent = 'Gagal memeriksa ketersediaan slot. Coba lagi.';
                    });
            });
        }
    });
</script>
@endpush
@endsection
