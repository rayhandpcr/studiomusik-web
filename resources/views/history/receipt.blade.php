<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Bukti Pembayaran — {{ $reservation->booking_code }}</title>
    @include('partials.typography')
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-didact);
            background: #F9FAFC;
            color: #334155;
            font-size: 14.5px;
            line-height: 1.6;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .receipt-card {
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.22);
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(28, 53, 98, 0.08);
            width: 100%;
            max-width: 620px;
            padding: 36px 40px;
            position: relative;
        }

        /* Header Struk */
        .receipt-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 20px;
            border-bottom: 2px solid #1C3562;
            margin-bottom: 24px;
        }

        .brand-title {
            font-family: var(--font-playfair);
            font-size: 24px;
            font-weight: 700;
            color: #1C3562;
            line-height: 1.1;
        }

        .brand-sub {
            font-size: 11.5px;
            color: #475974;
            margin-top: 4px;
        }

        .receipt-badge-status {
            background: rgba(160, 170, 84, 0.20);
            color: #4B531B;
            border: 1px solid rgba(160, 170, 84, 0.50);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        /* Baris Informasi Metadata */
        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
            font-size: 13px;
        }

        .meta-label {
            font-size: 11px;
            color: #475974;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 3px;
        }

        .meta-val {
            font-weight: 600;
            color: #1C3562;
        }

        /* Tabel Rincian Biaya */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-bottom: 24px;
        }

        .items-table th {
            text-align: left;
            padding: 10px 12px;
            background: #F1F4F9;
            color: #475974;
            font-size: 11.5px;
            font-weight: 600;
            border-bottom: 1px solid rgba(71, 89, 116, 0.18);
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid rgba(71, 89, 116, 0.12);
            color: #1C3562;
        }

        .items-table td.text-right, .items-table th.text-right {
            text-align: right;
        }

        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #F9FAFC;
            border: 1px solid rgba(71, 89, 116, 0.18);
            border-radius: 8px;
            padding: 14px 18px;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .total-amount {
            font-size: 18px;
            font-weight: 700;
            color: #1C3562;
        }

        /* Stempel Lunas Visual */
        .stamp-box {
            display: inline-block;
            border: 2px dashed #A0AA54;
            color: #4B531B;
            padding: 6px 14px;
            font-weight: 700;
            font-size: 12px;
            border-radius: 6px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transform: rotate(-3deg);
            background: rgba(160, 170, 84, 0.08);
        }

        .footer-note {
            font-size: 11px;
            color: #475974;
            text-align: center;
            line-height: 1.5;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid rgba(71, 89, 116, 0.14);
        }

        /* Tombol Aksi */
        .actions-bar {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .btn-print {
            background: #1C3562;
            color: #F9FAFC;
            font-weight: 600;
            font-size: 13px;
            padding: 10px 22px;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background 0.15s ease;
        }

        .btn-print:hover {
            background: #15284B;
        }

        .btn-back {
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
            cursor: pointer;
        }

        .btn-back svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
            stroke-width: 2;
            transition: transform 0.2s ease;
            flex-shrink: 0;
        }

        .btn-back:hover {
            background: rgba(28, 53, 98, 0.05);
            border-color: #1C3562;
            color: #1C3562;
        }

        .btn-back:hover svg {
            transform: translateX(-2px);
        }

        @media print {
            body {
                background: #FFFFFF;
                padding: 0;
            }

            .receipt-card {
                box-shadow: none;
                border: 1px solid #CCC;
                max-width: 100%;
                border-radius: 0;
            }

            .actions-bar {
                display: none !important;
            }
        }
    </style>
    @include('partials.typography-theme')
</head>
<body>

    <div class="receipt-card">
        <!-- Header Struk -->
        <div class="receipt-header">
            <div>
                <div class="brand-title">Studio Musik Positif</div>
                <div class="brand-sub">Struk Bukti Pembayaran Resmi</div>
            </div>
            <div>
                <span class="receipt-badge-status">
                    {{ $reservation->payment_status === 'lunas' ? 'Lunas' : 'Belum Bayar' }}
                </span>
            </div>
        </div>

        <!-- Meta Grid -->
        <div class="meta-grid">
            <div>
                <div class="meta-label">Kode Reservasi</div>
                <div class="meta-val font-serif" style="font-size: 15px;">{{ $reservation->booking_code }}</div>
            </div>

            <div>
                <div class="meta-label">Waktu Transaksi</div>
                <div class="meta-val">
                    {{ $reservation->paid_at ? \Carbon\Carbon::parse($reservation->paid_at)->translatedFormat('d M Y · H.i') : \Carbon\Carbon::parse($reservation->created_at)->translatedFormat('d M Y · H.i') }} WIB
                </div>
            </div>

            <div>
                <div class="meta-label">Nama Pelanggan</div>
                <div class="meta-val">{{ $reservation->user?->name ?? '-' }}</div>
            </div>

            <div>
                <div class="meta-label">Metode Pembayaran</div>
                <div class="meta-val">{{ $reservation->payment_method ?? 'Transfer bank' }}</div>
            </div>

            <div>
                <div class="meta-label">Studio</div>
                <div class="meta-val">{{ $reservation->studio?->name ?? 'Studio' }}</div>
            </div>

            <div>
                <div class="meta-label">Jadwal Sesi</div>
                <div class="meta-val">
                    {{ \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('d M Y') }} ({{ $reservation->start_time }}–{{ $reservation->end_time }})
                </div>
            </div>
        </div>

        <!-- Tabel Rincian -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Deskripsi Layanan</th>
                    <th class="text-right">Durasi</th>
                    <th class="text-right">Tarif / Jam</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Sesi Latihan Studio</strong><br>
                        <span style="font-size: 12px; color: #475974;">{{ $reservation->studio?->name }} ({{ $reservation->start_time }}–{{ $reservation->end_time }})</span>
                    </td>
                    <td class="text-right">{{ $reservation->duration_hours }} jam</td>
                    <td class="text-right">Rp{{ number_format($reservation->studio?->price_per_hour ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right" style="font-weight: 600;">Rp{{ number_format($reservation->total_price, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Total Box -->
        <div class="total-box">
            <span style="font-weight: 600;">Total Pembayaran Diterima</span>
            <span class="total-amount">Rp{{ number_format($reservation->total_price, 0, ',', '.') }}</span>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div class="stamp-box">
                &#10003; TERVERIFIKASI LUNAS
            </div>
            <div style="font-size: 11.5px; color: #475974; text-align: right;">
                Studio Musik Positif &middot; Kasir / Sistem
            </div>
        </div>

        <div class="footer-note">
            Struk ini merupakan bukti pembayaran yang sah diterbitkan secara otomatis oleh sistem Studio Musik Positif.<br>
            Terima kasih telah bermusik bersama kami.
        </div>
    </div>

    <!-- Tombol Aksi Cetak / Kembali -->
    <div class="actions-bar">
        <button type="button" onclick="window.print()" class="btn-print">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak / Simpan PDF
        </button>

        <a href="{{ route('history.index') }}" class="btn-back">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            <span>Kembali ke Riwayat</span>
        </a>
    </div>

</body>
</html>
