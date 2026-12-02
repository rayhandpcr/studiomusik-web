@extends('layouts.admin')

@section('title', 'Notifikasi Admin — Studio Musik Positif')

@section('page_css')
<style>
    /* Header Halaman */
    .notif-header {
        margin-bottom: 20px;
    }

    .notif-eyebrow {
        font-size: 11px;
        color: #475974;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .notif-h1 {
        font-size: 32px;
        font-weight: 400;
        color: #1C3562;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    .notif-sub {
        font-size: 13px;
        color: #475974;
    }

    /* Baris Filter & Aksi */
    .filter-actions-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 20px 0 16px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .filter-pills-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pill-filter {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.15s ease;
        border: 1px solid transparent;
    }

    .pill-all {
        background: #FFFFFF;
        color: #475974;
        border-color: rgba(71, 89, 116, 0.25);
    }

    .pill-all:hover {
        color: #1C3562;
        background: rgba(28, 53, 98, 0.04);
        border-color: #1C3562;
    }

    .pill-all.active {
        background: #1C3562;
        color: #F9FAFC;
        border-color: #1C3562;
    }

    .pill-unread {
        background: rgba(160, 170, 84, 0.12);
        color: #4B531B;
        border-color: rgba(160, 170, 84, 0.35);
    }

    .pill-unread:hover {
        background: rgba(160, 170, 84, 0.20);
    }

    .pill-unread.active {
        background: #A0AA54;
        border-color: #A0AA54;
        color: #FFFFFF;
        font-weight: 600;
    }

    .btn-mark-all {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.35);
        color: #1C3562;
        padding: 7px 15px;
        border-radius: 7px;
        font-size: 12.5px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-mark-all:hover {
        border-color: #1C3562;
        background: rgba(28, 53, 98, 0.04);
    }

    /* Kartu Daftar Notifikasi */
    .notif-card-container {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.05);
        border-radius: 10px;
        padding: 0 24px;
    }

    .notif-entry {
        padding: 20px 0;
        border-bottom: 1px solid rgba(71, 89, 116, 0.14);
    }

    .notif-entry:last-child {
        border-bottom: none;
    }

    .notif-entry-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .notif-entry-title {
        font-size: 18px;
        font-weight: 400;
        color: #1C3562;
        line-height: 1.3;
    }

    .badge-unread {
        background: rgba(160, 170, 84, 0.15);
        border: 1px solid rgba(160, 170, 84, 0.45);
        color: #4B531B;
        font-size: 11px;
        font-weight: 500;
        padding: 3px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .badge-read {
        background: rgba(71, 89, 116, 0.08);
        border: 1px solid rgba(71, 89, 116, 0.20);
        color: #475974;
        font-size: 11px;
        font-weight: 400;
        padding: 3px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .notif-entry-body {
        font-size: 13px;
        color: #475974;
        line-height: 1.6;
        margin: 8px 0 14px;
    }

    .notif-entry-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .notif-time-text {
        font-size: 11.5px;
        color: #475974;
    }

    .btn-notif-action-primary {
        background: #1C3562;
        border: 1px solid #1C3562;
        color: #F9FAFC;
        font-weight: 600;
        font-size: 12px;
        padding: 6px 14px;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.15s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-notif-action-primary:hover {
        background: #15284B;
    }

    .btn-notif-action-outline {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.35);
        color: #1C3562;
        font-size: 12px;
        font-weight: 500;
        padding: 6px 14px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-notif-action-outline:hover {
        border-color: #1C3562;
        background: rgba(28, 53, 98, 0.04);
    }
</style>
@endsection

@section('content')
<!-- Header Halaman -->
<div class="page-header">
    <div class="page-header-left">
        <div class="page-icon-badge">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
            </svg>
        </div>
        <div class="page-header-text">
            <div class="page-eyebrow">Admin / Desktop / Notifikasi Admin</div>
            <h1 class="notif-h1 font-serif">Notifikasi Admin</h1>
            <p class="page-subtitle">Pemberitahuan operasional, reservasi baru, pembayaran, dan permintaan perpanjangan.</p>
        </div>
    </div>
</div>

<!-- Baris Filter & Aksi -->
<div class="filter-actions-bar">
    <div class="filter-pills-wrap">
        <!-- Semua -->
        <a href="{{ route('admin.notifications.index', ['filter' => 'all']) }}"
           class="pill-filter pill-all {{ $filter === 'all' ? 'active' : '' }}">
            Semua ({{ $totalCount }})
        </a>

        <!-- Belum Dibaca -->
        <a href="{{ route('admin.notifications.index', ['filter' => 'unread']) }}"
           class="pill-filter pill-unread {{ $filter === 'unread' ? 'active' : '' }}">
            Belum dibaca ({{ $unreadCount }})
        </a>
    </div>

    @if ($unreadCount > 0)
        <form method="POST" action="{{ route('admin.notifications.mark-all-read') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-mark-all">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                Tandai semua dibaca
            </button>
        </form>
    @endif
</div>

<!-- ================= KARTU DAFTAR NOTIFIKASI ================= -->
<div class="notif-card-container">
    @if ($notifications->isEmpty())
        <div style="text-align: center; padding: 48px 16px; color: #475974;">
            <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin: 0 auto 12px; color: rgba(71, 89, 116, 0.4);">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <p style="font-size: 14px; margin-bottom: 4px;">Tidak ada notifikasi {{ $filter === 'unread' ? 'belum dibaca' : '' }} saat ini.</p>
            <p style="font-size: 12px; color: #475974;">Semua pemberitahuan aktivitas pelanggan akan muncul di sini secara otomatis.</p>
        </div>
    @else
        @foreach ($notifications as $notif)
            <div class="notif-entry">
                <!-- Baris Atas: Judul & Badge -->
                <div class="notif-entry-top">
                    <h3 class="notif-entry-title font-serif">
                        {{ $notif->title }}
                    </h3>

                    @if (! $notif->is_read)
                        <span class="badge-unread">Belum dibaca</span>
                    @else
                        <span class="badge-read">Sudah dibaca</span>
                    @endif
                </div>

                <!-- Pesan Notifikasi -->
                <p class="notif-entry-body">
                    {{ $notif->message }}
                </p>

                <!-- Baris Bawah: Waktu & Tombol Aksi -->
                <div class="notif-entry-bottom">
                    <span class="notif-time-text">
                        {{ $notif->created_at ? $notif->created_at->translatedFormat('d F Y · H.i') : '-' }} WIB
                    </span>

                    <div style="display: flex; gap: 8px; align-items: center;">
                        @if (! $notif->is_read)
                            <form method="POST" action="{{ route('admin.notifications.read', $notif) }}" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn-notif-action-outline">
                                    Tandai dibaca
                                </button>
                            </form>
                        @endif

                        @if ($notif->type === 'extension_requested')
                            <a href="{{ route('admin.extensions.index') }}" class="btn-notif-action-primary">
                                Tinjau perpanjangan
                            </a>
                        @elseif ($notif->reservation)
                            <a href="{{ route('admin.reservations.index', ['search' => $notif->reservation->booking_code]) }}" class="btn-notif-action-primary">
                                Lihat reservasi
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

<!-- Pagination -->
<div style="margin-top: 18px;">
    {{ $notifications->links() }}
</div>
@endsection
