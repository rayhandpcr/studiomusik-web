<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Area Admin — Studio Musik Positif')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #F9FAFC;
            color: #1E293B;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 13.5px;
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
        }

        ::selection {
            background: #A0AA54;
            color: #1C3562;
        }

        ::-moz-selection {
            background: #A0AA54;
            color: #1C3562;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        input,
        button,
        select,
        textarea {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .font-serif {
            font-family: 'Times New Roman', Times, Georgia, serif;
        }

        /* ================= SIDEBAR KIRI (230px) ================= */
        .sidebar {
            width: 230px;
            min-width: 230px;
            flex-shrink: 0;
            background: #FFFFFF;
            border-right: 1px solid rgba(71, 89, 116, 0.16);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 24px 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 40;
        }

        .sidebar-brand {
            padding: 0 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            text-decoration: none;
            transition: opacity 0.2s ease;
        }

        .brand-icon {
            width: 20px;
            height: 20px;
            color: #1C3562;
            transition: color 0.2s ease;
        }

        .sidebar-brand:hover .brand-icon {
            color: #A0AA54;
        }

        .brand-title {
            font-size: 18px;
            line-height: 1.2;
            color: #1C3562;
            font-weight: 400;
        }

        .brand-sub {
            font-size: 11px;
            color: #475974;
            margin-top: 4px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 2px;
            flex: 1;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 20px;
            color: #475974;
            font-size: 13px;
            font-weight: 400;
            transition: all 0.15s ease;
            border-left: 3px solid transparent;
            background: transparent;
            width: 100%;
            text-align: left;
            border-top: none;
            border-right: none;
            border-bottom: none;
            cursor: pointer;
        }

        .sidebar-link:hover {
            color: #1C3562;
            background: rgba(28, 53, 98, 0.05);
        }

        .sidebar-link.active {
            background: rgba(28, 53, 98, 0.08);
            border-left-color: #1C3562;
            color: #1C3562;
            font-weight: 600;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(71, 89, 116, 0.16);
            margin: 18px 20px;
        }

        .sidebar-bottom {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .btn-sidebar-logout {
            color: #475974;
            cursor: pointer;
        }

        .btn-sidebar-logout:hover {
            color: #B91C1C;
            background: rgba(185, 28, 28, 0.06);
        }

        /* ================= AREA UTAMA KANAN ================= */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 100vh;
            background: #F9FAFC;
        }

        /* ================= TOPBAR (64px) ================= */
        .topbar {
            height: 64px;
            min-height: 64px;
            border-bottom: 1px solid rgba(71, 89, 116, 0.16);
            padding: 0 36px;
            width: 100%;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #FFFFFF;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .topbar-left {
            font-size: 12px;
            color: #475974;
            letter-spacing: 0.01em;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
            color: #1C3562;
        }

        .topbar-action-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            padding: 0;
            cursor: pointer;
            text-decoration: none;
            line-height: 1;
            position: relative;
        }

        .topbar-action-icon svg {
            fill: #1C3562;
            transition: fill 0.2s ease;
        }

        .topbar-action-icon:hover svg {
            fill: #A0AA54 !important;
        }

        /* ================= KONTEN HALAMAN ================= */
        .page-content {
            flex: 1;
            width: 100%;
            max-width: 1240px;
            padding: 28px 36px 48px;
            margin: 0;
            box-sizing: border-box;
        }

        /* Tombol Kembali Standar Global */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.26);
            border-radius: 8px;
            color: #1C3562;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(28, 53, 98, 0.05);
            transition: all 0.2s ease;
            margin-bottom: 20px;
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

        /* Tombol Header Aksi Modern */
        .btn-header-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.28);
            border-radius: 8px;
            color: #1C3562;
            font-family: 'Inter', sans-serif;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(28, 53, 98, 0.05);
            transition: all 0.2s ease;
        }

        .btn-header-action svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            stroke-width: 2;
            transition: transform 0.2s ease;
            flex-shrink: 0;
        }

        .btn-header-action:hover {
            background: rgba(28, 53, 98, 0.05);
            border-color: #1C3562;
            color: #1C3562;
        }

        .btn-header-action:hover svg {
            transform: translateX(2px);
        }

        /* Alert Notifikasi */
        .flash-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 13px;
        }

        .flash-success {
            background: rgba(160, 170, 84, 0.15);
            border: 1px solid rgba(160, 170, 84, 0.40);
            color: #4B531B;
        }

        .flash-error {
            background: rgba(185, 28, 28, 0.10);
            border: 1px solid rgba(185, 28, 28, 0.28);
            color: #B91C1C;
        }

        /* Common Admin Card & Utility Styles */
        .admin-card {
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.18);
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(28, 53, 98, 0.06);
            padding: 22px 24px;
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 500;
            padding: 3px 10px;
            border-radius: 999px;
            white-space: nowrap;
            line-height: 1.3;
        }

        .badge-active {
            color: #4B531B;
            background: rgba(160, 170, 84, 0.20);
            border: 1px solid rgba(160, 170, 84, 0.50);
        }

        .badge-pending {
            color: #1C3562;
            background: rgba(71, 89, 116, 0.12);
            border: 1px solid rgba(71, 89, 116, 0.32);
        }

        .badge-inactive {
            color: #B91C1C;
            background: rgba(185, 28, 28, 0.10);
            border: 1px solid rgba(185, 28, 28, 0.28);
        }

        /* Responsive Mobile Drawer */
        .mobile-header-bar {
            display: none;
        }

        @media (max-width: 900px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                position: fixed;
                left: -240px;
                transition: left 0.25s ease;
                z-index: 99;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            }

            .sidebar.mobile-open {
                left: 0;
            }

            .mobile-header-bar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 12px 20px;
                background: #FFFFFF;
                border-bottom: 1px solid rgba(71, 89, 116, 0.16);
                position: sticky;
                top: 0;
                z-index: 50;
            }

            .page-content {
                padding: 20px 16px 48px;
            }

            .topbar {
                padding: 0 16px;
            }
        }
    </style>
    @yield('page_css')
</head>

<body>
    <!-- Mobile Header Bar -->
    <div class="mobile-header-bar">
        <button type="button" onclick="document.querySelector('.sidebar').classList.toggle('mobile-open')" style="background: none; border: none; cursor: pointer; color: #1C3562; display: flex; align-items: center; gap: 8px;">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <span style="font-weight: 600; font-size: 13px;">Menu Admin</span>
        </button>
        <span style="font-size: 11px; color: #475974;">Area Admin</span>
    </div>

    <!-- ================= SIDEBAR KIRI ================= -->
    <aside class="sidebar">
        <!-- Brand Link -->
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <svg class="brand-icon" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z" />
            </svg>
            <div>
                <h1 class="brand-title font-serif">Studio Musik<br>Positif</h1>
                <p class="brand-sub">Area admin</p>
            </div>
        </a>

        <!-- Menu Navigasi Utama -->
        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <span>Kelola pengguna</span>
            </a>
            <a href="{{ route('admin.studios.index') }}" class="sidebar-link {{ request()->routeIs('admin.studios.*') ? 'active' : '' }}">
                <span>Kelola studio</span>
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="sidebar-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                <span>Kelola reservasi</span>
            </a>
            <a href="{{ route('admin.extensions.index') }}" class="sidebar-link {{ request()->routeIs('admin.extensions.*') ? 'active' : '' }}">
                <span>Permintaan perpanjangan</span>
            </a>
        </nav>

        <!-- Garis Pemisah -->
        <div class="sidebar-divider"></div>

        <!-- Menu Utilitas Bawah -->
        <div class="sidebar-bottom">
            <a href="{{ route('admin.profile.edit') }}" class="sidebar-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
                <span>Pengaturan akun</span>
            </a>
            <a href="{{ route('landing') }}" class="sidebar-link">
                <span>Kembali ke beranda</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="sidebar-link btn-sidebar-logout">
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ================= AREA UTAMA KANAN ================= -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                Studio Musik Positif / admin
            </div>

            <div class="topbar-right">
                @php
                    $pendingExtCount = \App\Models\ReservationExtension::where('status', 'menunggu')->count();
                    $unreadAdminNotif = auth()->check()
                        ? \App\Models\CustomerNotification::where('user_id', auth()->id())->where('is_read', false)->count()
                        : 0;
                    $adminTotalBadge = $pendingExtCount + $unreadAdminNotif;
                @endphp
                <!-- Ikon Lonceng -->
                <a href="{{ route('admin.notifications.index') }}" class="topbar-action-icon" title="Notifikasi ({{ $adminTotalBadge }} baru)" style="position: relative;">
                    <svg width="20" height="20" viewBox="0 0 24 24">
                        <path d="M12 2a6 6 0 0 0-6 6v3.586l-.707.707A1 1 0 0 0 5 13v1a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-1a1 1 0 0 0-.293-.707L18 11.586V8a6 6 0 0 0-6-6zm0 19a3 3 0 0 0 2.83-2H9.17A3 3 0 0 0 12 21z" />
                    </svg>
                    @if ($adminTotalBadge > 0)
                        <span style="position: absolute; top: -1px; right: -1px; width: 8px; height: 8px; background: #A0AA54; border-radius: 50%; border: 1.5px solid #FFFFFF;"></span>
                    @endif
                </a>

                <!-- Ikon Profil Bulat -->
                <a href="{{ route('admin.profile.edit') }}" class="topbar-action-icon" title="Pengaturan akun ({{ auth()->user()->name ?? 'Admin' }})">
                    <svg width="22" height="22" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 4a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm-6 11.606c1.47-2.19 3.593-3.606 6-3.606s4.53 1.416 6 3.606A7.962 7.962 0 0 1 12 20a7.962 7.962 0 0 1-6-2.394z" />
                    </svg>
                </a>
            </div>
        </header>

        <!-- Konten Halaman -->
        <main class="page-content">
            @if (session('success'))
                <div class="flash-alert flash-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="flash-alert flash-error">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @yield('page_js')
</body>

</html>
