@extends('layouts.admin')

@section('title', 'Ubah Reservasi — Studio Musik Positif')

@section('page_css')
<style>
    /* Tombol Kembali */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.28);
        border-radius: 8px;
        color: #1C3562;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        box-shadow: 0 1px 2px rgba(28, 53, 98, 0.05);
        transition: all 0.2s ease;
        margin-bottom: 20px;
    }

    .btn-back:hover {
        background: #F1F4F9;
        border-color: #1C3562;
        color: #1C3562;
        transform: translateX(-2px);
    }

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

    /* Kartu */
    .admin-card {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.06);
        padding: 24px 28px;
        margin-bottom: 24px;
        max-width: 960px;
    }

    .card-title-serif {
        font-size: 19px;
        font-weight: 400;
        color: #1C3562;
        margin-bottom: 6px;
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
        transition: border-color 0.15s ease, background 0.15s ease;
        height: 40px;
        width: 100%;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #1C3562;
        background: #FFFFFF;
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
        padding: 10px 22px;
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
        padding: 10px 20px;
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
        margin-bottom: 16px;
        padding: 11px 15px;
        border-radius: 7px;
        font-size: 12.5px;
        display: none;
    }

    @media (max-width: 850px) {
        .form-row-3 {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<!-- Tombol Kembali -->
<a href="{{ route('admin.reservations.index') }}" class="btn-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M19 12H5M12 19l-7-7 7-7"/>
    </svg>
    Kembali ke daftar reservasi
</a>

<!-- Header Halaman -->
<div class="res-header">
    <div class="res-eyebrow">Admin / desktop / kelola reservasi / ubah</div>
    <h1 class="res-h1 font-serif">Ubah reservasi &middot; {{ $reservation->booking_code }}</h1>
    <p class="res-sub">Perbarui jadwal, status reservasi, metode pembayaran, atau catatan admin.</p>
</div>

<!-- Kartu Formulir Ubah Reservasi -->
<div class="admin-card">
    <h2 class="card-title-serif font-serif">Form ubah reservasi &middot; {{ $reservation->booking_code }}</h2>
    <p style="font-size: 12.5px; color: #475974; margin-bottom: 20px;">
        Jadwal yang diubah harus dicek ketersediaannya terlebih dahulu agar tidak bertabrakan dengan jadwal lain.
    </p>

    <!-- Kotak Hasil Cek Ketersediaan AJAX -->
    <div id="availCheckResult"></div>

    <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}">
        @csrf
        @method('PUT')

        <!-- Baris 1: Pelanggan, Studio, Tanggal -->
        <div class="form-row-3">
            <!-- Pelanggan -->
            <div class="form-group">
                <label class="form-label" for="resUserId">Pelanggan</label>
                <select id="resUserId" name="user_id" class="form-control" required>
                    <option value="">Pilih pelanggan...</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ old('user_id', $reservation->user_id) == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Studio -->
            <div class="form-group">
                <label class="form-label" for="adminStudioSelect">Studio</label>
                <select id="adminStudioSelect" name="studio_id" class="form-control" required>
                    <option value="">Pilih studio...</option>
                    @foreach ($studios as $s)
                        <option value="{{ $s->id }}" data-rate="{{ $s->price_per_hour }}" {{ old('studio_id', $reservation->studio_id) == $s->id ? 'selected' : '' }}>
                            {{ $s->name }} &middot; Rp{{ number_format($s->price_per_hour, 0, ',', '.') }} / jam
                        </option>
                    @endforeach
                </select>
                @error('studio_id')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tanggal -->
            <div class="form-group">
                <label class="form-label" for="adminDateInput">Tanggal</label>
                @php
                    $valDate = old('reservation_date', $reservation->reservation_date ? \Carbon\Carbon::parse($reservation->reservation_date)->format('Y-m-d') : '');
                @endphp
                <input type="date" id="adminDateInput" name="reservation_date" value="{{ $valDate }}" class="form-control" required>
                @error('reservation_date')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Baris 2: Jam mulai, Jam selesai, Durasi -->
        <div class="form-row-3">
            <!-- Jam Mulai -->
            <div class="form-group">
                <label class="form-label" for="adminStartTime">Jam mulai</label>
                <select id="adminStartTime" name="start_time" class="form-control" required>
                    @for ($h = 9; $h <= 22; $h++)
                        @php
                            $timeStr = sprintf('%02d.00', $h);
                        @endphp
                        <option value="{{ $timeStr }}" {{ old('start_time', $reservation->start_time) === $timeStr ? 'selected' : '' }}>{{ $timeStr }}</option>
                    @endfor
                </select>
                @error('start_time')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jam Selesai -->
            <div class="form-group">
                <label class="form-label" for="adminEndTime">Jam selesai</label>
                <select id="adminEndTime" name="end_time" class="form-control" required>
                    @for ($h = 10; $h <= 23; $h++)
                        @php
                            $timeStr = sprintf('%02d.00', $h);
                        @endphp
                        <option value="{{ $timeStr }}" {{ old('end_time', $reservation->end_time) === $timeStr ? 'selected' : '' }}>{{ $timeStr }}</option>
                    @endfor
                </select>
                @error('end_time')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Durasi -->
            <div class="form-group">
                <label class="form-label" for="adminDurationDisplay">Durasi</label>
                <input type="text" id="adminDurationDisplay" readonly value="{{ $duration }} jam (otomatis)" class="form-control">
            </div>
        </div>

        <!-- Baris 3: Status reservasi, Status pembayaran, Metode pembayaran -->
        <div class="form-row-3">
            <!-- Status Reservasi -->
            <div class="form-group">
                <label class="form-label" for="resStatus">Status reservasi</label>
                <select id="resStatus" name="status" class="form-control" required>
                    @php
                        $curStatus = old('status', $reservation->status);
                    @endphp
                    <option value="dikonfirmasi" {{ $curStatus === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="menunggu_bayar" {{ $curStatus === 'menunggu_bayar' ? 'selected' : '' }}>Menunggu bayar</option>
                    <option value="selesai" {{ $curStatus === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ $curStatus === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                @error('status')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Status Pembayaran -->
            <div class="form-group">
                <label class="form-label" for="resPaymentStatus">Status pembayaran</label>
                <select id="resPaymentStatus" name="payment_status" class="form-control" required>
                    @php
                        $curPayStatus = old('payment_status', $reservation->payment_status);
                    @endphp
                    <option value="lunas" {{ $curPayStatus === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="belum_bayar" {{ $curPayStatus === 'belum_bayar' ? 'selected' : '' }}>Belum bayar</option>
                </select>
                @error('payment_status')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Metode Pembayaran -->
            <div class="form-group">
                <label class="form-label" for="resPaymentMethod">Metode pembayaran</label>
                <select id="resPaymentMethod" name="payment_method" class="form-control">
                    @php
                        $curPayMethod = old('payment_method', $reservation->payment_method);
                    @endphp
                    <option value="Transfer bank" {{ $curPayMethod === 'Transfer bank' ? 'selected' : '' }}>Transfer bank</option>
                    <option value="QRIS / E-Wallet" {{ $curPayMethod === 'QRIS / E-Wallet' ? 'selected' : '' }}>QRIS / E-Wallet</option>
                    <option value="Tunai di studio" {{ $curPayMethod === 'Tunai di studio' ? 'selected' : '' }}>Tunai di studio</option>
                </select>
            </div>
        </div>

        <!-- Baris 4: Catatan Admin -->
        <div class="form-row-1">
            <div class="form-group">
                <label class="form-label" for="adminNotesInput">Catatan admin</label>
                <input type="text" id="adminNotesInput" name="admin_notes" value="{{ old('admin_notes', $reservation->admin_notes) }}" placeholder="Contoh: Pembayaran diverifikasi oleh admin..." class="form-control">
            </div>
        </div>

        <!-- Baris Total Biaya -->
        @php
            $initialRate = $reservation->studio ? (int) $reservation->studio->price_per_hour : 70000;
            $initialTotal = $initialRate * $duration;
        @endphp
        <div class="total-cost-bar">
            <div class="total-cost-calc">
                Total &middot; Rp<span id="adminRateText">{{ number_format($initialRate, 0, ',', '.') }}</span> &times; <span id="adminHoursText">{{ $duration }}</span> jam
            </div>
            <div class="total-cost-amount">
                Rp<span id="adminTotalText">{{ number_format($initialTotal, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Baris Tombol Aksi -->
        <div class="form-btn-actions">
            <!-- Tombol Cek Ketersediaan -->
            <button type="button" id="btnCheckAvail" class="btn-outline-primary">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Cek ketersediaan
            </button>

            <!-- Tombol Simpan -->
            <button type="submit" class="btn-submit-primary">
                Simpan perubahan
            </button>

            <!-- Tombol Batal -->
            <a href="{{ route('admin.reservations.index') }}" class="btn-outline-danger">
                Batal
            </a>
        </div>

        <span class="form-foot-note">
            Jadwal yang diubah harus dicek ulang agar tidak bertabrakan dengan reservasi lain.
        </span>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const studioSelect = document.getElementById('adminStudioSelect');
        const startSelect = document.getElementById('adminStartTime');
        const endSelect = document.getElementById('adminEndTime');
        const durationDisplay = document.getElementById('adminDurationDisplay');
        const rateText = document.getElementById('adminRateText');
        const hoursText = document.getElementById('adminHoursText');
        const totalText = document.getElementById('adminTotalText');
        const btnCheckAvail = document.getElementById('btnCheckAvail');
        const availBox = document.getElementById('availCheckResult');
        const dateInput = document.getElementById('adminDateInput');

        const excludeId = {{ $reservation->id }};

        function recalculate() {
            const startH = parseInt(startSelect.value.replace('.', '').substring(0, 2), 10);
            const endH = parseInt(endSelect.value.replace('.', '').substring(0, 2), 10);
            const duration = Math.max(1, endH - startH);

            durationDisplay.value = duration + ' jam (otomatis)';
            hoursText.textContent = duration;

            const selectedOpt = studioSelect.options[studioSelect.selectedIndex];
            const rate = selectedOpt && selectedOpt.dataset.rate ? parseInt(selectedOpt.dataset.rate, 10) : 70000;

            rateText.textContent = new Intl.NumberFormat('id-ID').format(rate);
            totalText.textContent = new Intl.NumberFormat('id-ID').format(rate * duration);
        }

        studioSelect.addEventListener('change', recalculate);
        startSelect.addEventListener('change', recalculate);
        endSelect.addEventListener('change', recalculate);

        // Tombol Cek Ketersediaan AJAX
        btnCheckAvail.addEventListener('click', function () {
            const studioId = studioSelect.value;
            const resDate = dateInput.value;
            const startTime = startSelect.value;
            const endTime = endSelect.value;

            if (!studioId || !resDate) {
                alert('Pilih studio dan tanggal terlebih dahulu!');
                return;
            }

            availBox.style.display = 'block';
            availBox.style.background = '#EEF2F6';
            availBox.style.color = '#475974';
            availBox.style.border = '1px solid rgba(71, 89, 116, 0.25)';
            availBox.textContent = 'Memeriksa ketersediaan slot jadwal...';

            fetch(`{{ route('admin.reservations.check-availability') }}?studio_id=${studioId}&reservation_date=${resDate}&start_time=${startTime}&end_time=${endTime}&exclude_id=${excludeId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.available) {
                        availBox.style.background = 'rgba(160, 170, 84, 0.20)';
                        availBox.style.color = '#4B531B';
                        availBox.style.border = '1px solid rgba(160, 170, 84, 0.50)';
                        availBox.innerHTML = `<strong>Tersedia:</strong> ${data.message}`;
                    } else {
                        availBox.style.background = 'rgba(185, 28, 28, 0.10)';
                        availBox.style.color = '#B91C1C';
                        availBox.style.border = '1px solid rgba(185, 28, 28, 0.28)';
                        availBox.innerHTML = `<strong>Bentrok:</strong> ${data.message}`;
                    }
                })
                .catch(err => {
                    availBox.style.background = 'rgba(185, 28, 28, 0.10)';
                    availBox.style.color = '#B91C1C';
                    availBox.textContent = 'Gagal memeriksa ketersediaan slot. Coba lagi.';
                });
        });

        recalculate();
    });
</script>
@endpush
