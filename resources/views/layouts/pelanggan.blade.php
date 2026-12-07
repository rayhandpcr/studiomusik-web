<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Area Pelanggan — Studio Musik Positif')</title>
    @include('partials.typography')
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #F9FAFC;
            color: #334155;
            font-family: var(--font-didact);
            font-size: 14.5px;
            line-height: 1.6;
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
            font-family: var(--font-didact);
        }

        .font-serif {
            font-family: var(--font-playfair);
        }

        /* ================= APP SHELL ================= */
        .app-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background: #F9FAFC;
        }

        /* ================= COLLAPSIBLE SIDEBAR ================= */
        .sidebar {
            width: 274px;
            min-width: 274px;
            flex-shrink: 0;
            background: #FFFFFF;
            border-right: 1px solid rgba(71, 89, 116, 0.14);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow: visible;
            z-index: 45;
        }

        .sidebar-scroll {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            padding: 0 0 20px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .app-shell.is-animated .sidebar {
            transition: width 0.34s cubic-bezier(0.22, 1, 0.36, 1), min-width 0.34s cubic-bezier(0.22, 1, 0.36, 1), transform 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 18px 14px 16px;
            margin-bottom: 12px;
            border-bottom: 1px solid rgba(71, 89, 116, 0.12);
        }

        .app-shell.is-animated .sidebar-header {
            transition: padding 0.34s cubic-bezier(0.22, 1, 0.36, 1), gap 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
            flex: 1;
            text-decoration: none;
            overflow: hidden;
        }

        .app-shell.is-animated .sidebar-brand {
            transition: gap 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .brand-badge {
            position: relative;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(28, 53, 98, 0.07);
            border: 1px solid rgba(160, 170, 84, 0.45);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #1C3562;
            flex-shrink: 0;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .sidebar-minimal-toggle {
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: #475974;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            padding: 0;
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), width 0.28s cubic-bezier(0.22, 1, 0.36, 1), height 0.28s cubic-bezier(0.22, 1, 0.36, 1), border-radius 0.28s ease;
        }

        .sidebar-minimal-toggle:hover {
            background: rgba(28, 53, 98, 0.07);
            color: #1C3562;
        }

        .sidebar-minimal-toggle:active {
            transform: scale(0.95);
        }

        .sidebar-minimal-toggle svg {
            width: 16px;
            height: 16px;
            transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .brand-badge::after {
            content: '';
            position: absolute;
            top: -3px;
            right: -3px;
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #A0AA54;
            border: 2px solid #FFFFFF;
            opacity: 0;
            transform: scale(0.5);
            transition: opacity 0.22s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .brand-icon {
            width: 18px;
            height: 18px;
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
            opacity: 1;
            transform: translateX(0);
        }

        .app-shell.is-animated .brand-text-wrap {
            transition: opacity 0.2s ease 0.06s, transform 0.28s cubic-bezier(0.22, 1, 0.36, 1) 0.04s, width 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .brand-title {
            font-family: var(--font-playfair);
            font-size: 17px;
            line-height: 1.2;
            letter-spacing: -0.01em;
            color: #1C3562;
            font-weight: 700;
            white-space: nowrap;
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
            padding: 10px 16px;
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
            transition: background-color 0.22s cubic-bezier(0.22, 1, 0.36, 1), color 0.22s ease;
        }

        .app-shell.is-animated .sidebar-link {
            transition: background-color 0.22s cubic-bezier(0.22, 1, 0.36, 1), color 0.22s ease, gap 0.34s cubic-bezier(0.22, 1, 0.36, 1), padding 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-icon-box {
            width: 22px;
            height: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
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
            white-space: nowrap;
            opacity: 1;
            transform: translateX(0);
        }

        .app-shell.is-animated .sidebar-label {
            transition: opacity 0.2s ease 0.06s, transform 0.28s cubic-bezier(0.22, 1, 0.36, 1) 0.04s, width 0.3s cubic-bezier(0.22, 1, 0.36, 1);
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
                width: 78px;
                min-width: 78px;
            }

            .app-shell.is-collapsed .sidebar-header {
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 10px;
                padding: 16px 0 14px;
            }

            .app-shell.is-collapsed .sidebar-brand {
                flex: 0 0 auto;
                justify-content: center;
                gap: 0;
            }

            .app-shell.is-collapsed .sidebar-minimal-toggle {
                width: 36px;
                height: 26px;
                border-radius: 999px;
                background: rgba(28, 53, 98, 0.05);
                color: #1C3562;
            }

            .app-shell.is-collapsed .sidebar-minimal-toggle:hover {
                background: rgba(160, 170, 84, 0.22);
                color: #1C3562;
            }

            .app-shell.is-collapsed .sidebar-minimal-toggle svg {
                transform: rotate(180deg);
            }

            .app-shell.is-collapsed .brand-badge::after {
                opacity: 1;
                transform: scale(1);
            }

            .app-shell.is-collapsed .brand-text-wrap {
                opacity: 0;
                transform: translateX(-8px);
                width: 0;
                transition-delay: 0s;
                pointer-events: none;
            }

            .app-shell.is-collapsed .sidebar-link {
                padding: 10px 16px;
                gap: 0;
            }

            .app-shell.is-collapsed .sidebar-label {
                opacity: 0;
                transform: translateX(-8px);
                width: 0;
                transition-delay: 0s;
                pointer-events: none;
            }

            .app-shell.is-collapsed .sidebar-link.active {
                background: rgba(28, 53, 98, 0.10);
            }

            .app-shell.is-collapsed .sidebar-link.active::before {
                left: 4px;
            }

            .app-shell.is-collapsed .sidebar-link:not(.active):hover .sidebar-icon {
                transform: scale(1.06);
            }

            .app-shell.is-collapsed .topbar {
                padding: 0 44px;
            }

            .app-shell.is-collapsed .page-content {
                max-width: 1420px;
                padding: 28px 44px 52px;
            }
        }

        /* Floating Tooltip for Collapsed Sidebar */
        .sidebar-tooltip {
            position: fixed;
            z-index: 90;
            background: #1C3562;
            color: #FFFFFF;
            font-family: var(--font-jakarta, 'Plus Jakarta Sans', sans-serif);
            font-size: 12.5px;
            font-weight: 600;
            padding: 7px 12px;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(28, 53, 98, 0.20);
            pointer-events: none;
            white-space: nowrap;
            opacity: 0;
            transform: translateY(-50%) translateX(-6px);
            transition: opacity 0.2s cubic-bezier(0.22, 1, 0.36, 1), transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .sidebar-tooltip::before {
            content: '';
            position: absolute;
            right: 100%;
            top: 50%;
            transform: translateY(-50%);
            border-width: 5px;
            border-style: solid;
            border-color: transparent #1C3562 transparent transparent;
        }

        .sidebar-tooltip.is-visible {
            opacity: 1;
            transform: translateY(-50%) translateX(0);
        }

        /* Mobile Backdrop */
        .sidebar-backdrop {
            display: none;
        }

        /* ================= AREA UTAMA KANAN ================= */
        .main-wrapper {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 100vh;
            background: #F9FAFC;
        }

        .app-shell.is-animated .main-wrapper {
            transition: all 0.34s cubic-bezier(0.22, 1, 0.36, 1);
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

        .app-shell.is-animated .topbar {
            transition: padding 0.34s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
        }

        .topbar.is-scrolled {
            box-shadow: 0 4px 20px rgba(28, 53, 98, 0.06);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .topbar-mobile-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: none;
            background: transparent;
            border-radius: 8px;
            color: #1C3562;
            cursor: pointer;
            flex-shrink: 0;
            padding: 0;
            transition: background-color 0.2s ease;
        }

        .topbar-mobile-toggle:hover {
            background: rgba(28, 53, 98, 0.06);
        }

        .topbar-mobile-toggle svg {
            width: 19px;
            height: 19px;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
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

        .topbar-quick-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 999px;
            background: #1C3562;
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 500;
            border: 1px solid #1C3562;
            text-decoration: none;
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .topbar-quick-btn:hover {
            background: #15284B;
            border-color: #15284B;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(28, 53, 98, 0.14);
        }

        .topbar-quick-btn:active {
            transform: scale(0.98);
        }

        .role-badge-pelanggan {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 14px;
            background: rgba(160, 170, 84, 0.16);
            border: 1px solid rgba(160, 170, 84, 0.45);
            border-radius: 999px;
            font-family: var(--font-jakarta, 'Plus Jakarta Sans', sans-serif);
            font-size: 12.5px;
            font-weight: 600;
            color: #4B531B;
            line-height: 1;
            white-space: nowrap;
        }

        .role-badge-pelanggan .role-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #A0AA54;
            flex-shrink: 0;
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

        .app-shell.is-animated .page-content {
            transition: max-width 0.34s cubic-bezier(0.22, 1, 0.36, 1), padding 0.34s cubic-bezier(0.22, 1, 0.36, 1);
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
            font-family: var(--font-montserrat);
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
            font-family: var(--font-montserrat);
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

        /* Common Cards & Badges */
        .card {
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.16);
            box-shadow: 0 2px 8px rgba(28, 53, 98, 0.04);
            border-radius: 12px;
            padding: 24px 28px;
            width: 100%;
            box-sizing: border-box;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            padding: 3px 10px;
            white-space: nowrap;
            line-height: 1.3;
        }

        .badge-green {
            color: #4B531B;
            background: rgba(160, 170, 84, 0.20);
            border: 1px solid rgba(160, 170, 84, 0.50);
        }

        .badge-amber {
            color: #1C3562;
            background: rgba(71, 89, 116, 0.12);
            border: 1px solid rgba(71, 89, 116, 0.32);
        }

        .badge-gray {
            color: #475974;
            background: #EEF2F6;
            border: 1px solid rgba(71, 89, 116, 0.20);
        }

        .badge-red {
            color: #B91C1C;
            background: rgba(185, 28, 28, 0.10);
            border: 1px solid rgba(185, 28, 28, 0.28);
        }

        /* Buttons Base */
        .btn-amber {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #1C3562;
            color: #FFFFFF;
            padding: 10px 18px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 500;
            border: 1px solid #1C3562;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        .btn-amber:hover {
            background: #15284B;
            border-color: #15284B;
        }

        .btn-dark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #FFFFFF;
            color: #1C3562;
            padding: 8px 15px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid rgba(71, 89, 116, 0.26);
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }

        .btn-dark:hover {
            border-color: #1C3562;
            color: #1C3562;
            background: rgba(28, 53, 98, 0.045);
        }

        /* Responsive Mobile & Tablet (< 992px) */
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                width: 274px;
                min-width: 274px;
                transform: translateX(-100%);
                z-index: 60;
                box-shadow: 4px 0 24px rgba(28, 53, 98, 0.14);
            }

            .topbar-mobile-toggle {
                display: inline-flex;
            }

            .app-shell.mobile-open .sidebar {
                transform: translateX(0);
            }

            .sidebar-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(28, 53, 98, 0.30);
                backdrop-filter: blur(3px);
                -webkit-backdrop-filter: blur(3px);
                z-index: 55;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.28s ease;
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

            .topbar-quick-btn,
            .topbar-user-name {
                display: none;
            }

            .topbar-user-pill {
                padding: 4px;
            }
        }

        @media (max-width: 639.98px) {
            .role-badge-pelanggan {
                display: none;
            }
        }
    </style>
    @yield('page_css')
    <style id="unified-pelanggan-theme">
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
            align-items: center;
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
        .cost-eyebrow,
        .show-eyebrow,
        .pay-eyebrow,
        .hist-eyebrow,
        .ext-page-eyebrow,
        .notif-eyebrow,
        .profile-eyebrow {
            display: inline-flex !important;
            align-items: center !important;
            font-family: var(--font-montserrat) !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            color: #475974 !important;
            letter-spacing: 0.02em !important;
            margin-bottom: 5px !important;
        }

        .page-eyebrow::before,
        .cost-eyebrow::before,
        .show-eyebrow::before,
        .pay-eyebrow::before,
        .hist-eyebrow::before,
        .ext-page-eyebrow::before,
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
        .page-h1,
        .cost-h1,
        .show-h1,
        .pay-h1,
        .hist-h1,
        .ext-page-h1,
        .notif-h1,
        .profile-h1 {
            font-family: var(--font-playfair) !important;
            font-size: 30px !important;
            font-weight: 700 !important;
            color: #1C3562 !important;
            letter-spacing: -0.015em !important;
            line-height: 1.2 !important;
            margin: 0 !important;
        }

        .page-content h2,
        .card-h2,
        .card-title-serif,
        .card-subtitle-serif,
        .profile-card-title,
        .cost-card-h2,
        .show-card-title,
        .pay-card-title {
            position: relative;
            padding-left: 14px !important;
            font-family: var(--font-playfair) !important;
            font-size: 20px !important;
            font-weight: 700 !important;
            color: #1C3562;
            line-height: 1.3 !important;
        }

        .page-content h2::before,
        .card-h2::before,
        .card-title-serif::before,
        .profile-card-title::before,
        .cost-card-h2::before,
        .show-card-title::before,
        .pay-card-title::before {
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
        .stat-box,
        .nearest-card,
        .notif-card,
        .table-card,
        .profile-card,
        .cost-card,
        .show-card,
        .pay-card,
        .cust-card,
        .res-card,
        .ext-card,
        .card-selected-res,
        .summary-card,
        .filter-bar {
            background: #FFFFFF;
            border: 1px solid rgba(71, 89, 116, 0.16) !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 8px rgba(28, 53, 98, 0.04) !important;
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
        .stat-box {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease !important;
        }

        .stat-box:hover {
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
        .btn-amber,
        .btn-submit-amber,
        .btn-submit-primary {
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
        .back-btn-pill,
        .pay-back-pill,
        .btn-header-action,
        .btn-dark,
        .btn-dark-outline {
            border-radius: 9px !important;
        }

        .back-btn-pill,
        .pay-back-pill {
            padding: 8px 15px !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            border: 1px solid rgba(71, 89, 116, 0.26) !important;
            box-shadow: 0 1px 2px rgba(28, 53, 98, 0.04) !important;
        }

        .back-btn-pill:hover svg,
        .pay-back-pill:hover svg {
            transform: translateX(-3px) !important;
        }

        input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not(.cal-date-btn),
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
        .select-custom,
        .select-res,
        .form-select-dark,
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

        .page-content [class*="-grid"] > *,
        .page-content [class*="grid-"] > * {
            min-width: 0;
        }

        .table-container,
        .table-responsive,
        .split-table-wrap,
        .ext-table-wrap {
            width: 100%;
            overflow-x: auto;
            box-sizing: border-box;
        }

        .page-content table {
            width: 100%;
            border-collapse: collapse;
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
        .back-btn-pill,
        .pay-back-pill,
        .btn-header-action,
        .btn-amber,
        .btn-dark,
        .btn-dark-outline,
        .btn-submit-amber,
        .btn-submit-primary,
        button[type="submit"],
        .btn-action-detail,
        .btn-action-pesan {
            transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .btn-primary:hover,
        .btn-outline:hover,
        .btn-back:hover,
        .back-btn-pill:hover,
        .pay-back-pill:hover,
        .btn-header-action:hover,
        .btn-amber:hover,
        .btn-dark:hover,
        .btn-dark-outline:hover,
        .btn-submit-amber:hover,
        .btn-submit-primary:hover,
        button[type="submit"]:hover {
            transform: translateY(-1px);
        }

        .btn-primary:active,
        .btn-outline:active,
        .btn-back:active,
        .back-btn-pill:active,
        .pay-back-pill:active,
        .btn-header-action:active,
        .btn-amber:active,
        .btn-dark:active,
        .btn-dark-outline:active,
        .btn-submit-amber:active,
        .btn-submit-primary:active,
        button[type="submit"]:active,
        .btn-action-detail:active,
        .btn-action-pesan:active {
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
    @include('partials.typography-theme')
</head>

<body>
    @php
        $activeSectionTitle = 'Dashboard';
        if (request()->routeIs('reservations.create')) {
            $activeSectionTitle = 'Reservasi Baru';
        } elseif (request()->routeIs('reservations.payment')) {
            $activeSectionTitle = 'Pembayaran';
        } elseif (request()->routeIs('reservations.show')) {
            $activeSectionTitle = 'Detail Reservasi';
        } elseif (request()->routeIs('reservations.*')) {
            $activeSectionTitle = 'Reservasi Saya';
        } elseif (request()->routeIs('extensions.*')) {
            $activeSectionTitle = 'Perpanjangan Waktu';
        } elseif (request()->routeIs('cost-splits.*')) {
            $activeSectionTitle = 'Pembagian Biaya';
        } elseif (request()->routeIs('notifications.*')) {
            $activeSectionTitle = 'Notifikasi';
        } elseif (request()->routeIs('history*')) {
            $activeSectionTitle = 'Riwayat Reservasi';
        } elseif (request()->routeIs('profile.*')) {
            $activeSectionTitle = 'Pengaturan Akun';
        }
        $userName = auth()->user()->name ?? 'Pelanggan';
        $userInitial = strtoupper(mb_substr(trim($userName), 0, 1));
    @endphp

    <div class="app-shell" id="appShell">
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
            <div class="sidebar-scroll">
                <!-- Header Brand & Tombol Minimalis -->
                <div class="sidebar-header">
                    <a href="{{ route('landing') }}" class="sidebar-brand">
                        <div class="brand-badge">
                            <svg class="brand-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13" />
                                <circle cx="6" cy="18" r="3" />
                                <circle cx="18" cy="16" r="3" />
                            </svg>
                        </div>
                        <div class="brand-text-wrap">
                            <div class="brand-title font-serif">Studio Musik Positif</div>
                            <div class="brand-sub">Area pelanggan</div>
                        </div>
                    </a>

                    <button type="button" id="sidebarMinimalToggle" class="sidebar-minimal-toggle" title="Buka / Tutup Sidebar (Ctrl+B)" aria-label="Buka atau tutup sidebar" aria-expanded="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m11 17-5-5 5-5" />
                            <path d="m18 17-5-5 5-5" />
                        </svg>
                    </button>
                </div>

                <!-- Menu Navigasi Utama -->
                <nav class="sidebar-menu">
                    <a href="{{ route('dashboard') }}" data-tooltip="Dashboard" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="sidebar-icon-box">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                <rect x="3" y="14" width="7" height="7" rx="1.5" />
                            </svg>
                        </span>
                        <span class="sidebar-label">Dashboard</span>
                    </a>
                    <a href="{{ route('reservations.create') }}" data-tooltip="Reservasi baru" class="sidebar-link {{ request()->routeIs('reservations.create') ? 'active' : '' }}">
                        <span class="sidebar-icon-box">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18M12 14v4M10 16h4" />
                            </svg>
                        </span>
                        <span class="sidebar-label">Reservasi baru</span>
                    </a>
                    <a href="{{ route('reservations.index') }}" data-tooltip="Reservasi saya" class="sidebar-link {{ request()->routeIs('reservations.index') ? 'active' : '' }}">
                        <span class="sidebar-icon-box">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4" />
                            </svg>
                        </span>
                        <span class="sidebar-label">Reservasi saya</span>
                    </a>
                    <a href="{{ route('extensions.create') }}" data-tooltip="Ajukan perpanjangan" class="sidebar-link {{ request()->routeIs('extensions.*') ? 'active' : '' }}">
                        <span class="sidebar-icon-box">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg>
                        </span>
                        <span class="sidebar-label">Ajukan perpanjangan</span>
                    </a>
                    <a href="{{ route('cost-splits.index') }}" data-tooltip="Pembagian biaya" class="sidebar-link {{ request()->routeIs('cost-splits.*') ? 'active' : '' }}">
                        <span class="sidebar-icon-box">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </span>
                        <span class="sidebar-label">Pembagian biaya</span>
                    </a>
                    <a href="{{ route('notifications.index') }}" data-tooltip="Notifikasi" class="sidebar-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                        <span class="sidebar-icon-box">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                            </svg>
                        </span>
                        <span class="sidebar-label">Notifikasi</span>
                    </a>
                    <a href="{{ route('history.index') }}" data-tooltip="Riwayat" class="sidebar-link {{ request()->routeIs('history*') ? 'active' : '' }}">
                        <span class="sidebar-icon-box">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                                <path d="M3 3v5h5M12 7v5l3 2" />
                            </svg>
                        </span>
                        <span class="sidebar-label">Riwayat</span>
                    </a>
                </nav>

                <div class="sidebar-divider"></div>

                <!-- Menu Utilitas Bawah -->
                <div class="sidebar-bottom">
                    <a href="{{ route('profile.edit') }}" data-tooltip="Pengaturan akun" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <span class="sidebar-icon-box">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M20 21a8 8 0 1 0-16 0" />
                            </svg>
                        </span>
                        <span class="sidebar-label">Pengaturan akun</span>
                    </a>
                    <a href="{{ route('landing') }}" data-tooltip="Kembali ke beranda" class="sidebar-link">
                        <span class="sidebar-icon-box">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 12H5M12 19l-7-7 7-7" />
                            </svg>
                        </span>
                        <span class="sidebar-label">Kembali ke beranda</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" data-tooltip="Keluar" class="sidebar-link btn-sidebar-logout">
                            <span class="sidebar-icon-box">
                                <svg class="sidebar-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                                </svg>
                            </span>
                            <span class="sidebar-label">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- ================= AREA UTAMA KANAN ================= -->
        <div class="main-wrapper">
            <!-- Sticky Frosted Topbar (66px) -->
            <header class="topbar" id="appTopbar">
                <div class="topbar-left">
                    <button type="button" id="mobileSidebarToggle" class="topbar-mobile-toggle" title="Buka Menu" aria-label="Buka menu navigasi" aria-expanded="false">
                        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="4" y1="6" x2="20" y2="6" />
                            <line x1="4" y1="12" x2="20" y2="12" />
                            <line x1="4" y1="18" x2="20" y2="18" />
                        </svg>
                    </button>
                    <div class="topbar-breadcrumb">
                        <span class="topbar-bc-home">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                <polyline points="9 22 9 12 15 12 15 22" />
                            </svg>
                            <span>Area Pelanggan</span>
                        </span>
                        <span class="topbar-bc-sep">/</span>
                        <span class="topbar-bc-current">{{ $activeSectionTitle }}</span>
                    </div>
                </div>

                <div class="topbar-right">
                    <span class="role-badge-pelanggan">
                        <span class="role-dot"></span>
                        Pelanggan
                    </span>

                    @php
                        $unreadNotifCount = auth()->check()
                            ? \App\Models\CustomerNotification::where('user_id', auth()->id())->where('is_read', false)->count()
                            : 0;
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="topbar-bell-btn" title="Notifikasi">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                        </svg>
                        @if ($unreadNotifCount > 0)
                            <span class="notif-dot"></span>
                        @endif
                    </a>

                    <a href="{{ route('profile.edit') }}" class="topbar-user-pill" title="Pengaturan akun ({{ $userName }})">
                        <span class="topbar-user-avatar">{{ $userInitial }}</span>
                        <span class="topbar-user-name">{{ $userName }}</span>
                    </a>
                </div>
            </header>

            <!-- Konten Halaman -->
            <main class="page-content" id="pageContent">
                @if (session('success'))
                    <div class="flash-alert flash-success">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="flash-alert flash-error">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
            const minimalToggle = document.getElementById('sidebarMinimalToggle');
            const mobileToggle = document.getElementById('mobileSidebarToggle');
            const backdrop = document.getElementById('sidebarBackdrop');
            const topbar = document.getElementById('appTopbar');
            const tooltip = document.getElementById('sidebarTooltip');
            const sidebarLinks = document.querySelectorAll('.sidebar-link[data-tooltip]');

            function syncAriaExpanded() {
                const isDesktopExpanded = !shell.classList.contains('is-collapsed');
                const isMobileOpen = shell.classList.contains('mobile-open');
                if (minimalToggle) {
                    minimalToggle.setAttribute('aria-expanded', (window.innerWidth >= 992 ? isDesktopExpanded : isMobileOpen) ? 'true' : 'false');
                }
                if (mobileToggle) {
                    mobileToggle.setAttribute('aria-expanded', isMobileOpen ? 'true' : 'false');
                }
            }

            function closeMobileDrawer() {
                shell.classList.remove('mobile-open');
                document.body.style.overflow = '';
                syncAriaExpanded();
            }

            function toggleSidebar() {
                if (window.innerWidth >= 992) {
                    const collapsed = shell.classList.toggle('is-collapsed');
                    if (!collapsed && tooltip) {
                        tooltip.classList.remove('is-visible');
                    }
                    try {
                        localStorage.setItem('smp_sidebar_collapsed', collapsed ? '1' : '0');
                    } catch (e) {}
                } else {
                    const isOpen = shell.classList.toggle('mobile-open');
                    document.body.style.overflow = isOpen ? 'hidden' : '';
                }
                syncAriaExpanded();
            }

            syncAriaExpanded();

            requestAnimationFrame(() => {
                shell.classList.add('is-animated');
            });

            if (minimalToggle) {
                minimalToggle.addEventListener('click', toggleSidebar);
            }

            if (mobileToggle) {
                mobileToggle.addEventListener('click', toggleSidebar);
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeMobileDrawer);
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && shell.classList.contains('mobile-open')) {
                    closeMobileDrawer();
                } else if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') {
                    e.preventDefault();
                    toggleSidebar();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992 && shell.classList.contains('mobile-open')) {
                    closeMobileDrawer();
                } else {
                    syncAriaExpanded();
                }
            });

            function handleTopbarScroll() {
                if (topbar) {
                    topbar.classList.toggle('is-scrolled', window.scrollY > 10);
                }
            }
            window.addEventListener('scroll', handleTopbarScroll, { passive: true });
            handleTopbarScroll();

            // Tooltip berpanah saat sidebar collapsed
            sidebarLinks.forEach(link => {
                link.addEventListener('mouseenter', function () {
                    if (window.innerWidth >= 992 && shell.classList.contains('is-collapsed')) {
                        const rect = this.getBoundingClientRect();
                        tooltip.textContent = this.getAttribute('data-tooltip');
                        tooltip.style.left = (rect.right + 14) + 'px';
                        tooltip.style.top = (rect.top + (rect.height / 2)) + 'px';
                        tooltip.classList.add('is-visible');
                    }
                });

                link.addEventListener('mouseleave', function () {
                    tooltip.classList.remove('is-visible');
                });
            });

            // Staggered entrance kartu
            const cards = document.querySelectorAll('.page-content .stat-box, .page-content .card, .page-content .nearest-card, .page-content .notif-card, .page-content .table-card, .page-content .profile-card, .page-content .cost-card, .page-content .show-card, .page-content .pay-card, .page-content .cust-card, .page-content .res-card, .page-content .ext-card, .page-content .card-selected-res, .page-content .summary-card, .page-content .notif-card-container');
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
