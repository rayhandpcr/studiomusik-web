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

        /* ================= APP SHELL ================= */
        .app-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .app-shell.no-transition .sidebar,
        .app-shell.no-transition .sidebar-brand,
        .app-shell.no-transition .brand-text-wrap,
        .app-shell.no-transition .sidebar-link,
        .app-shell.no-transition .sidebar-label {
            transition: none !important;
        }

        /* ================= COLLAPSIBLE SIDEBAR ================= */
        .sidebar {
            width: 248px;
            min-width: 248px;
            flex-shrink: 0;
            background: #FFFFFF;
            border-right: 1px solid rgba(71, 89, 116, 0.14);
            display: flex;
            flex-direction: column;
            padding: 0 0 20px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 45;
            transition: width 0.3s cubic-bezier(0.22, 1, 0.36, 1), min-width 0.3s cubic-bezier(0.22, 1, 0.36, 1), transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 18px 18px;
            margin-bottom: 12px;
            border-bottom: 1px solid rgba(71, 89, 116, 0.12);
            text-decoration: none;
            overflow: hidden;
            transition: padding 0.25s ease, gap 0.25s ease;
        }

        .brand-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(28, 53, 98, 0.07);
            border: 1px solid rgba(160, 170, 84, 0.45);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #1C3562;
            flex-shrink: 0;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .brand-icon {
            width: 19px;
            height: 19px;
            color: #1C3562;
        }

        .sidebar-brand:hover .brand-badge {
            border-color: #A0AA54;
            background: rgba(160, 170, 84, 0.14);
        }

        .brand-text-wrap {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity 0.2s ease, width 0.25s ease;
        }

        .brand-title {
            font-size: 17px;
            line-height: 1.2;
            color: #1C3562;
            font-weight: 700;
        }

        .brand-sub {
            display: inline-block;
            margin-top: 5px;
            padding: 2.5px 9px;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.03em;
            color: #4B531B;
            background: rgba(160, 170, 84, 0.18);
            border: 1px solid rgba(160, 170, 84, 0.42);
            border-radius: 999px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 2px;
            flex: 1;
        }

        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 3px 12px;
            padding: 10px 13px;
            border-radius: 10px;
            color: #475974;
            font-size: 13.5px;
            font-weight: 500;
            white-space: nowrap;
            background: transparent;
            width: calc(100% - 24px);
            box-sizing: border-box;
            text-align: left;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-icon {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            stroke-width: 1.8;
            fill: none;
            flex-shrink: 0;
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-label {
            overflow: hidden;
            transition: opacity 0.18s ease, width 0.22s ease;
        }

        .sidebar-link:not(.active):hover {
            color: #1C3562;
            background: rgba(28, 53, 98, 0.045);
        }

        .sidebar-link:not(.active):hover .sidebar-icon {
            transform: translateX(2px);
        }

        .sidebar-link.active {
            background: rgba(28, 53, 98, 0.085);
            color: #1C3562;
            font-weight: 600;
            padding-left: 16px;
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 3.5px;
            height: 18px;
            border-radius: 99px;
            background: #1C3562;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(71, 89, 116, 0.14);
            margin: 14px 16px;
        }

        .sidebar-bottom {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .btn-sidebar-logout {
            color: #475974;
        }

        .btn-sidebar-logout:hover {
            color: #B91C1C !important;
            background: rgba(185, 28, 28, 0.06) !important;
        }

        /* Collapsed Mini-Icon Mode (Desktop >= 992px) */
        @media (min-width: 992px) {
            .app-shell.is-collapsed .sidebar {
                width: 76px;
                min-width: 76px;
            }

            .app-shell.is-collapsed .sidebar-brand {
                justify-content: center;
                padding: 20px 0 18px;
                gap: 0;
            }

            .app-shell.is-collapsed .brand-text-wrap {
                opacity: 0;
                width: 0;
                pointer-events: none;
            }

            .app-shell.is-collapsed .sidebar-link {
                justify-content: center;
                padding: 11px 0;
                gap: 0;
            }

            .app-shell.is-collapsed .sidebar-label {
                opacity: 0;
                width: 0;
                pointer-events: none;
            }

            .app-shell.is-collapsed .sidebar-link.active::before {
                left: 3px;
            }

            .app-shell.is-collapsed .sidebar-link:not(.active):hover .sidebar-icon {
                transform: scale(1.06);
            }
        }

        /* Floating Tooltip for Collapsed Sidebar */
        .sidebar-tooltip {
            position: fixed;
            z-index: 90;
            background: #1C3562;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: 500;
            padding: 6px 11px;
            border-radius: 7px;
            box-shadow: 0 6px 16px rgba(28, 53, 98, 0.18);
            pointer-events: none;
            white-space: nowrap;
            opacity: 0;
            transform: translateX(-4px);
            transition: opacity 0.15s ease, transform 0.15s ease;
        }

        .sidebar-tooltip.is-visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* Mobile Backdrop */
        .sidebar-backdrop {
            display: none;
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

        /* ================= FROSTED STICKY TOPBAR (66px) ================= */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            height: 66px;
            min-height: 66px;
            padding: 0 36px;
            width: 100%;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(71, 89, 116, 0.14);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            transition: box-shadow 0.25s ease;
        }

        .topbar.is-scrolled {
            box-shadow: 0 4px 20px rgba(28, 53, 98, 0.06);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .sidebar-toggle-btn {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            border: 1px solid rgba(71, 89, 116, 0.22);
            background: #FFFFFF;
            color: #1C3562;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-toggle-btn:hover {
            border-color: #1C3562;
            background: rgba(28, 53, 98, 0.045);
            transform: translateY(-1px);
        }

        .sidebar-toggle-btn:active {
            transform: scale(0.96);
        }

        .sidebar-toggle-btn svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            stroke-width: 1.9;
            fill: none;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .app-shell.is-collapsed .sidebar-toggle-btn svg {
            transform: rotate(180deg);
        }

        .topbar-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #475974;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-bc-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #475974;
            font-weight: 500;
        }

        .topbar-bc-sep {
            color: rgba(71, 89, 116, 0.45);
        }

        .topbar-bc-current {
            color: #1C3562;
            font-weight: 600;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .topbar-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(160, 170, 84, 0.16);
            border: 1px solid rgba(160, 170, 84, 0.45);
            color: #4B531B;
            font-size: 12px;
            font-weight: 600;
        }

        .topbar-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #A0AA54;
        }

        @keyframes bellSwing {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(12deg); }
            50% { transform: rotate(-10deg); }
            75% { transform: rotate(6deg); }
        }

        .topbar-bell-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid rgba(71, 89, 116, 0.20);
            background: #FFFFFF;
            color: #1C3562;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .topbar-bell-btn:hover {
            border-color: #1C3562;
            background: rgba(28, 53, 98, 0.045);
            transform: translateY(-1px);
        }

        .topbar-bell-btn:hover svg {
            animation: bellSwing 0.5s ease;
        }

        @keyframes softPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.22);
                opacity: 0.72;
            }
        }

        .notif-dot {
            position: absolute;
            top: 6px;
            right: 7px;
            width: 8px;
            height: 8px;
            background: #A0AA54;
            border-radius: 50%;
            border: 1.5px solid #FFFFFF;
            animation: softPulse 2.4s infinite ease-in-out;
        }

        .topbar-user-pill {
            padding: 4px 12px 4px 5px;
            border-radius: 999px;
            border: 1px solid rgba(71, 89, 116, 0.20);
            background: #F9FAFC;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .topbar-user-pill:hover {
            border-color: #1C3562;
            background: #FFFFFF;
            transform: translateY(-1px);
        }

        .topbar-user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #1C3562;
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .topbar-user-name {
            font-size: 13px;
            font-weight: 600;
            color: #1C3562;
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* ================= KONTEN HALAMAN GLOBAL ================= */
        @keyframes fluidFadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-content {
            flex: 1;
            width: 100%;
            max-width: 1280px;
            padding: 28px 36px 52px;
            margin: 0 auto;
            box-sizing: border-box;
            animation: fluidFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        /* Standar Tombol Kembali & Header Aksi */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.26);
            border-radius: 9px;
            color: #1C3562;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(28, 53, 98, 0.04);
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
            margin-bottom: 20px;
        }

        .btn-back svg {
            width: 15px;
            height: 15px;
            stroke: currentColor;
            stroke-width: 2;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
            flex-shrink: 0;
        }

        .btn-back:hover {
            background: rgba(28, 53, 98, 0.045);
            border-color: #1C3562;
            color: #1C3562;
            transform: translateY(-1px);
        }

        .btn-back:hover svg {
            transform: translateX(-3px);
        }

        .btn-header-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.26);
            border-radius: 9px;
            color: #1C3562;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(28, 53, 98, 0.04);
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn-header-action svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            stroke-width: 2;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
            flex-shrink: 0;
        }

        .btn-header-action:hover {
            background: rgba(28, 53, 98, 0.045);
            border-color: #1C3562;
            color: #1C3562;
            transform: translateY(-1px);
        }

        .btn-header-action:hover svg {
            transform: translateX(3px);
        }

        /* Alert Notifikasi */
        @keyframes alertSlideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .flash-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            animation: alertSlideDown 0.3s cubic-bezier(0.22, 1, 0.36, 1) both;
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

        /* Common Admin Cards & Badges */
        .admin-card {
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.16);
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(28, 53, 98, 0.04);
            padding: 24px 28px;
            width: 100%;
            box-sizing: border-box;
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

        /* Responsive Mobile & Tablet (< 992px) */
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                width: 256px;
                min-width: 256px;
                transform: translateX(-100%);
                z-index: 60;
                box-shadow: 4px 0 24px rgba(28, 53, 98, 0.12);
            }

            .app-shell.mobile-open .sidebar {
                transform: translateX(0);
            }

            .sidebar-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(28, 53, 98, 0.28);
                backdrop-filter: blur(2px);
                -webkit-backdrop-filter: blur(2px);
                z-index: 55;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.25s ease;
            }

            .app-shell.mobile-open .sidebar-backdrop {
                opacity: 1;
                pointer-events: auto;
            }

            .topbar {
                padding: 0 20px;
            }

            .page-content {
                padding: 24px 20px 48px;
            }

            .topbar-status-pill,
            .topbar-user-name {
                display: none;
            }

            .topbar-user-pill {
                padding: 4px;
            }
        }
    </style>
    @yield('page_css')
    <style id="unified-admin-theme">
        /* Standar Header Halaman & Tipografi */
        .page-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 20px !important;
            flex-wrap: wrap !important;
            padding-bottom: 20px !important;
            margin-bottom: 24px !important;
            border-bottom: 1px solid rgba(71, 89, 116, 0.14) !important;
            animation: fluidFadeUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .page-header-left {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            min-width: 0;
        }

        .page-header-text {
            min-width: 0;
        }

        .page-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        .page-icon-badge {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: linear-gradient(135deg, rgba(28, 53, 98, 0.08) 0%, rgba(160, 170, 84, 0.18) 100%);
            border: 1px solid rgba(28, 53, 98, 0.14);
            color: #1C3562;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(28, 53, 98, 0.05);
        }

        .page-icon-badge svg {
            width: 22px;
            height: 22px;
            stroke: currentColor;
            stroke-width: 1.85;
            fill: none;
        }

        .page-eyebrow,
        .dash-eyebrow,
        .users-eyebrow,
        .studios-eyebrow,
        .res-eyebrow,
        .ext-eyebrow,
        .notif-eyebrow,
        .profile-eyebrow {
            display: inline-flex !important;
            align-items: center !important;
            font-family: 'Inter', sans-serif !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            color: #475974 !important;
            letter-spacing: 0.02em !important;
            margin-bottom: 5px !important;
        }

        .page-eyebrow::before,
        .dash-eyebrow::before,
        .users-eyebrow::before,
        .studios-eyebrow::before,
        .res-eyebrow::before,
        .ext-eyebrow::before,
        .notif-eyebrow::before,
        .profile-eyebrow::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: #A0AA54;
            display: inline-block;
            margin-right: 6px;
            flex-shrink: 0;
        }

        .page-header h1,
        .dash-h1,
        .users-h1,
        .studios-h1,
        .res-h1,
        .ext-h1,
        .notif-h1,
        .profile-h1 {
            font-family: 'Times New Roman', Times, Georgia, serif !important;
            font-size: 31px !important;
            font-weight: 700 !important;
            color: #1C3562 !important;
            letter-spacing: -0.015em !important;
            line-height: 1.2 !important;
            margin: 0 0 6px !important;
        }

        .page-subtitle,
        .dash-sub,
        .users-sub,
        .studios-sub,
        .res-sub,
        .ext-sub,
        .notif-sub,
        .profile-sub {
            font-family: 'Inter', sans-serif !important;
            font-size: 13.5px !important;
            font-weight: 400 !important;
            line-height: 1.5 !important;
            color: #475974 !important;
            margin: 0 !important;
            max-width: 720px;
        }

        .page-content h2,
        .card-title-serif,
        .card-header-serif,
        .card-subtitle-serif,
        .profile-card-title {
            position: relative;
            padding-left: 14px !important;
            font-family: 'Times New Roman', Times, Georgia, serif !important;
            font-size: 20px !important;
            font-weight: 700 !important;
            color: #1C3562;
            line-height: 1.3 !important;
        }

        .page-content h2::before,
        .card-title-serif::before,
        .card-header-serif::before,
        .profile-card-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 18px;
            border-radius: 99px;
            background: #A0AA54;
        }

        .card-subtitle-serif {
            padding-left: 0 !important;
            font-size: 15px !important;
            font-weight: 400 !important;
            color: #475974 !important;
        }

        .card-subtitle-serif::before {
            display: none !important;
        }

        /* Standar Kartu Seragam */
        .card,
        .admin-card,
        .user-card,
        .studio-card,
        .profile-card,
        .stat-card,
        .table-container-card {
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.16) !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 8px rgba(28, 53, 98, 0.04) !important;
            width: 100%;
            box-sizing: border-box;
        }

        .notif-card-container {
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.16) !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 8px rgba(28, 53, 98, 0.04) !important;
            box-sizing: border-box;
        }

        /* Hover Kartu Statistik */
        .stat-card {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease !important;
        }

        .stat-card:hover {
            transform: translateY(-4px) !important;
            box-shadow: 0 12px 28px rgba(28, 53, 98, 0.08) !important;
            border-color: rgba(160, 170, 84, 0.65) !important;
        }

        /* Staggered Card Entrance */
        .stagger-card {
            animation: fluidFadeUp 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        /* Standar Tombol & Kontrol Form */
        .btn-primary,
        .btn-submit-primary,
        .btn-add-primary,
        .btn-submit-amber {
            background: #1C3562;
            color: #FFFFFF;
            border: 1px solid #1C3562;
            border-radius: 9px !important;
            padding: 10px 18px;
            font-size: 13.5px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-outline,
        .btn-back,
        .btn-header-action,
        .btn-outline-primary,
        .btn-reset-outline,
        .btn-filter-apply,
        .btn-filter-outline,
        .btn-cancel-outline,
        .btn-outline-danger {
            border-radius: 9px !important;
        }

        input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not(.date-input-field),
        select,
        textarea {
            border-radius: 9px !important;
            border: 1px solid rgba(71, 89, 116, 0.26);
            font-size: 13.5px;
            color: #1C3562;
            background: #FFFFFF;
            box-sizing: border-box;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control,
        .input-field,
        .input-filter {
            width: 100%;
            height: 42px !important;
            padding: 0 14px !important;
        }

        .input-pass-wrap .input-field {
            padding-right: 84px !important;
        }

        textarea.form-control,
        textarea.input-field,
        .textarea-control {
            height: auto !important;
            min-height: 96px !important;
            padding: 12px 14px !important;
        }

        input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        select:focus,
        textarea:focus {
            border-color: #1C3562 !important;
            box-shadow: 0 0 0 3.5px rgba(28, 53, 98, 0.10) !important;
            outline: none;
        }

        tbody tr {
            transition: background-color 0.18s ease;
        }

        tbody tr:hover {
            background-color: rgba(28, 53, 98, 0.028) !important;
        }

        .btn-primary,
        .btn-outline,
        .btn-back,
        .btn-header-action,
        .btn-submit-primary,
        .btn-add-primary,
        .btn-submit-amber,
        .btn-filter-active,
        .btn-filter-outline,
        .btn-filter-apply,
        .btn-cancel-outline,
        .btn-reset-outline,
        .btn-outline-primary,
        .btn-outline-danger,
        button[type="submit"] {
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn-primary:hover,
        .btn-outline:hover,
        .btn-back:hover,
        .btn-header-action:hover,
        .btn-submit-primary:hover,
        .btn-add-primary:hover,
        .btn-submit-amber:hover,
        .btn-filter-active:hover,
        .btn-filter-outline:hover,
        .btn-filter-apply:hover,
        .btn-cancel-outline:hover,
        .btn-reset-outline:hover,
        .btn-outline-primary:hover,
        .btn-outline-danger:hover,
        button[type="submit"]:hover {
            transform: translateY(-1px);
        }

        .btn-primary:active,
        .btn-outline:active,
        .btn-back:active,
        .btn-header-action:active,
        .btn-submit-primary:active,
        .btn-add-primary:active,
        .btn-submit-amber:active,
        .btn-filter-active:active,
        .btn-filter-outline:active,
        .btn-filter-apply:active,
        .btn-cancel-outline:active,
        .btn-reset-outline:active,
        .btn-outline-primary:active,
        .btn-outline-danger:active,
        button[type="submit"]:active {
            transform: scale(0.98) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>
    @php
        $activeSectionTitle = 'Dashboard';
        if (request()->routeIs('admin.users.create')) {
            $activeSectionTitle = 'Tambah Pengguna';
        } elseif (request()->routeIs('admin.users.edit')) {
            $activeSectionTitle = 'Ubah Pengguna';
        } elseif (request()->routeIs('admin.users.*')) {
            $activeSectionTitle = 'Kelola Pengguna';
        } elseif (request()->routeIs('admin.studios.create')) {
            $activeSectionTitle = 'Tambah Studio';
        } elseif (request()->routeIs('admin.studios.edit')) {
            $activeSectionTitle = 'Ubah Studio';
        } elseif (request()->routeIs('admin.studios.*')) {
            $activeSectionTitle = 'Kelola Studio';
        } elseif (request()->routeIs('admin.reservations.create')) {
            $activeSectionTitle = 'Tambah Reservasi';
        } elseif (request()->routeIs('admin.reservations.edit')) {
            $activeSectionTitle = 'Ubah Reservasi';
        } elseif (request()->routeIs('admin.reservations.*')) {
            $activeSectionTitle = 'Kelola Reservasi';
        } elseif (request()->routeIs('admin.extensions.*')) {
            $activeSectionTitle = 'Permintaan Perpanjangan';
        } elseif (request()->routeIs('admin.notifications.*')) {
            $activeSectionTitle = 'Notifikasi Admin';
        } elseif (request()->routeIs('admin.profile.*')) {
            $activeSectionTitle = 'Pengaturan Akun';
        }
        $userName = auth()->user()->name ?? 'Admin';
        $userInitial = strtoupper(mb_substr(trim($userName), 0, 1));
    @endphp

    <div class="app-shell no-transition" id="appShell">
        <script>
            (function () {
                try {
                    if (window.innerWidth >= 992 && localStorage.getItem('smp_sidebar_collapsed') === '1') {
                        document.getElementById('appShell').classList.add('is-collapsed');
                    }
                } catch (e) {}
            })();
        </script>

        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- ================= SIDEBAR KIRI ================= -->
        <aside class="sidebar" id="appSidebar">
            <!-- Brand Link -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                <div class="brand-badge">
                    <svg class="brand-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13" />
                        <circle cx="6" cy="18" r="3" />
                        <circle cx="18" cy="16" r="3" />
                    </svg>
                </div>
                <div class="brand-text-wrap">
                    <div class="brand-title font-serif">Studio Musik Positif</div>
                    <div class="brand-sub">Area admin</div>
                </div>
            </a>

            <!-- Menu Navigasi Utama -->
            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" data-tooltip="Dashboard" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                    </svg>
                    <span class="sidebar-label">Dashboard</span>
                </a>
                <a href="{{ route('admin.users.index') }}" data-tooltip="Kelola pengguna" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                    <span class="sidebar-label">Kelola pengguna</span>
                </a>
                <a href="{{ route('admin.studios.index') }}" data-tooltip="Kelola studio" class="sidebar-link {{ request()->routeIs('admin.studios.*') ? 'active' : '' }}">
                    <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 18V5l12-2v13" />
                        <circle cx="6" cy="18" r="3" />
                        <circle cx="18" cy="16" r="3" />
                    </svg>
                    <span class="sidebar-label">Kelola studio</span>
                </a>
                <a href="{{ route('admin.reservations.index') }}" data-tooltip="Kelola reservasi" class="sidebar-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                    <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4" />
                    </svg>
                    <span class="sidebar-label">Kelola reservasi</span>
                </a>
                <a href="{{ route('admin.extensions.index') }}" data-tooltip="Permintaan perpanjangan" class="sidebar-link {{ request()->routeIs('admin.extensions.*') ? 'active' : '' }}">
                    <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                    <span class="sidebar-label">Permintaan perpanjangan</span>
                </a>
            </nav>

            <!-- Garis Pemisah -->
            <div class="sidebar-divider"></div>

            <!-- Menu Utilitas Bawah -->
            <div class="sidebar-bottom">
                <a href="{{ route('admin.profile.edit') }}" data-tooltip="Pengaturan akun" class="sidebar-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
                    <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M20 21a8 8 0 1 0-16 0" />
                    </svg>
                    <span class="sidebar-label">Pengaturan akun</span>
                </a>
                <a href="{{ route('landing') }}" data-tooltip="Kembali ke beranda" class="sidebar-link">
                    <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7" />
                    </svg>
                    <span class="sidebar-label">Kembali ke beranda</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" data-tooltip="Keluar" class="sidebar-link btn-sidebar-logout">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                        </svg>
                        <span class="sidebar-label">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= AREA UTAMA KANAN ================= -->
        <div class="main-wrapper">
            <!-- Sticky Frosted Topbar (66px) -->
            <header class="topbar" id="appTopbar">
                <div class="topbar-left">
                    <button type="button" id="sidebarToggleBtn" class="sidebar-toggle-btn" title="Buka / Tutup Sidebar" aria-label="Toggle Sidebar">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <path d="M9 3v18" />
                        </svg>
                    </button>
                    <div class="topbar-breadcrumb">
                        <span class="topbar-bc-home">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                <polyline points="9 22 9 12 15 12 15 22" />
                            </svg>
                            <span>Area Admin</span>
                        </span>
                        <span class="topbar-bc-sep">/</span>
                        <span class="topbar-bc-current">{{ $activeSectionTitle }}</span>
                    </div>
                </div>

                <div class="topbar-right">
                    <span class="topbar-status-pill">
                        <span class="topbar-status-dot"></span>
                        <span>Administrator</span>
                    </span>

                    @php
                        $pendingExtCount = \App\Models\ReservationExtension::where('status', 'menunggu')->count();
                        $unreadAdminNotif = auth()->check()
                            ? \App\Models\CustomerNotification::where('user_id', auth()->id())->where('is_read', false)->count()
                            : 0;
                        $adminTotalBadge = $pendingExtCount + $unreadAdminNotif;
                    @endphp
                    <a href="{{ route('admin.notifications.index') }}" class="topbar-bell-btn" title="Notifikasi ({{ $adminTotalBadge }} baru)">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                        </svg>
                        @if ($adminTotalBadge > 0)
                            <span class="notif-dot"></span>
                        @endif
                    </a>

                    <a href="{{ route('admin.profile.edit') }}" class="topbar-user-pill" title="Pengaturan akun ({{ $userName }})">
                        <span class="topbar-user-avatar">{{ $userInitial }}</span>
                        <span class="topbar-user-name">{{ $userName }}</span>
                    </a>
                </div>
            </header>

            <!-- Konten Halaman -->
            <main class="page-content" id="pageContent">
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
    </div>

    <div class="sidebar-tooltip" id="sidebarTooltip"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const shell = document.getElementById('appShell');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const backdrop = document.getElementById('sidebarBackdrop');
            const topbar = document.getElementById('appTopbar');
            const tooltip = document.getElementById('sidebarTooltip');
            const sidebarLinks = document.querySelectorAll('.sidebar-link[data-tooltip]');

            requestAnimationFrame(() => {
                shell.classList.remove('no-transition');
            });

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    if (window.innerWidth >= 992) {
                        const collapsed = shell.classList.toggle('is-collapsed');
                        try {
                            localStorage.setItem('smp_sidebar_collapsed', collapsed ? '1' : '0');
                        } catch (e) {}
                    } else {
                        shell.classList.toggle('mobile-open');
                    }
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    shell.classList.remove('mobile-open');
                });
            }

            function handleTopbarScroll() {
                if (topbar) {
                    topbar.classList.toggle('is-scrolled', window.scrollY > 10);
                }
            }
            window.addEventListener('scroll', handleTopbarScroll, { passive: true });
            handleTopbarScroll();

            // Tooltip saat sidebar collapsed
            sidebarLinks.forEach(link => {
                link.addEventListener('mouseenter', function () {
                    if (window.innerWidth >= 992 && shell.classList.contains('is-collapsed')) {
                        const rect = this.getBoundingClientRect();
                        tooltip.textContent = this.getAttribute('data-tooltip');
                        tooltip.style.left = (rect.right + 12) + 'px';
                        tooltip.style.top = (rect.top + (rect.height / 2) - (tooltip.offsetHeight / 2 || 14)) + 'px';
                        tooltip.classList.add('is-visible');
                    }
                });

                link.addEventListener('mouseleave', function () {
                    tooltip.classList.remove('is-visible');
                });
            });

            // Staggered entrance kartu
            const cards = document.querySelectorAll('.page-content .stat-card, .page-content .card, .page-content .admin-card, .page-content .user-card, .page-content .studio-card, .page-content .profile-card, .page-content .table-container-card, .page-content .notif-card-container');
            cards.forEach((card, idx) => {
                card.style.animationDelay = Math.min(idx * 45, 360) + 'ms';
                card.classList.add('stagger-card');
            });
        });
    </script>
    @yield('page_js')
    @stack('scripts')
</body>

</html>
