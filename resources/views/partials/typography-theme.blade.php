<style id="unified-typography-theme">
    /* ================= DASAR, TEKS BIASA & PARAGRAF (PLUS JAKARTA SANS) ================= */
    body {
        font-family: var(--font-jakarta);
        font-size: 14.5px;
        line-height: 1.6;
        color: #334155;
    }

    p:not(.eyebrow):not(.page-subtitle):not(.hero-desc):not(.hero-meta):not(.sec-sub):not(.auth-sub):not(.card-sub):not(.footer-brand):not(.footer-tag):not(.footer-copy):not(.dash-sub):not(.users-sub):not(.studios-sub):not(.res-sub):not(.ext-sub):not(.notif-sub):not(.profile-sub):not(.cost-sub):not(.show-sub):not(.pay-sub):not(.hist-sub):not(.ext-page-sub),
    .feat-desc,
    .studio-desc,
    .loc-info,
    .timeline-desc,
    .card-footer-note,
    .notif-msg,
    .detail-spec-row,
    .detail-row {
        font-family: var(--font-jakarta);
        font-size: 14.5px;
        line-height: 1.6;
        color: #475974;
    }

    .detail-spec-val,
    .detail-val {
        color: #334155;
    }

    table tbody td,
    td,
    .split-table td,
    .cust-hist-table tbody td,
    .res-table tbody td {
        font-family: var(--font-jakarta) !important;
        font-size: 14px !important;
        line-height: 1.55 !important;
        color: #334155;
    }

    input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
    select,
    textarea,
    .form-control,
    .input-field,
    .input-custom,
    .select-res,
    .select-custom,
    .form-select-dark,
    .input-filter,
    .input,
    .textarea,
    .decision-textarea {
        font-family: var(--font-jakarta) !important;
        font-size: 14px !important;
        line-height: 1.55 !important;
        color: #334155;
    }

    input::placeholder,
    textarea::placeholder {
        color: #475974;
        opacity: 0.72;
    }

    /* ================= JUDUL UTAMA, BRAND & KARTU (PLAYFAIR DISPLAY) ================= */
    .font-serif,
    .font-serif-heading,
    h1,
    h2,
    .brand-title,
    .brand-name,
    .footer-brand,
    .sec-title,
    .feat-title,
    .studio-name {
        font-family: var(--font-playfair) !important;
        color: #1C3562;
    }

    .brand-title,
    .brand-name,
    .footer-brand {
        font-family: var(--font-playfair) !important;
        color: #1C3562 !important;
    }

    .footer-brand {
        font-size: 17px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
    }

    h2 {
        font-family: var(--font-playfair);
        font-size: 20px;
        font-weight: 700;
        color: #1C3562;
    }

    .page-header h1,
    .page-h1,
    .dash-h1,
    .users-h1,
    .studios-h1,
    .res-h1,
    .ext-h1,
    .notif-h1,
    .profile-h1,
    .cost-h1,
    .show-h1,
    .pay-h1,
    .hist-h1,
    .ext-page-h1 {
        font-family: var(--font-playfair) !important;
        font-size: 30px !important;
        font-weight: 700 !important;
        color: #1C3562 !important;
        line-height: 1.22 !important;
    }

    .hero-title {
        font-family: var(--font-playfair) !important;
        font-size: clamp(32px, 3.6vw, 44px) !important;
        font-weight: 700 !important;
        color: #1C3562 !important;
        line-height: 1.18 !important;
    }

    .page-content h2:not(.warning-h2),
    .card-h2,
    .card-title-serif,
    .card-header-serif,
    .profile-card-title,
    .cost-card-h2,
    .show-card-title,
    .pay-card-title,
    .ext-form-title,
    .studio-notes-title,
    .card-title,
    .feat-title,
    .studio-name {
        font-family: var(--font-playfair) !important;
        font-size: 20px !important;
        font-weight: 700 !important;
        color: #1C3562 !important;
        line-height: 1.3 !important;
    }

    .warning-h2 {
        font-family: var(--font-playfair) !important;
        font-size: 20px !important;
        font-weight: 700 !important;
        color: #B91C1C !important;
        line-height: 1.3 !important;
    }

    /* ================= SUB-JUDUL, NAVIGASI, LABEL, TH & TOMBOL (PLUS JAKARTA SANS) ================= */
    .nav-links a,
    .sidebar-link,
    .sidebar-label,
    .topbar-bc-page,
    .topbar-quick-btn,
    .topbar-status-pill,
    .topbar-user-name,
    .f-main,
    .f-sub {
        font-family: var(--font-jakarta) !important;
        font-size: 13px;
    }

    .page-eyebrow,
    .eyebrow,
    .dash-eyebrow,
    .users-eyebrow,
    .studios-eyebrow,
    .res-eyebrow,
    .ext-eyebrow,
    .notif-eyebrow,
    .profile-eyebrow,
    .cost-eyebrow,
    .show-eyebrow,
    .pay-eyebrow,
    .hist-eyebrow,
    .ext-page-eyebrow,
    .page-subtitle,
    .dash-sub,
    .users-sub,
    .studios-sub,
    .res-sub,
    .ext-sub,
    .notif-sub,
    .profile-sub,
    .cost-sub,
    .show-sub,
    .pay-sub,
    .hist-sub,
    .ext-page-sub,
    .sec-sub,
    .hero-desc,
    .brand-sub,
    .brand-tag,
    .footer-tag,
    .footer-copy,
    .card-sub,
    .card-subtitle-serif {
        font-family: var(--font-jakarta) !important;
        color: #475974 !important;
    }

    .page-subtitle,
    .sec-sub,
    .hero-desc {
        font-size: 13.5px !important;
        line-height: 1.55 !important;
    }

    .footer-tag,
    .footer-copy {
        font-size: 12px !important;
        line-height: 1.45 !important;
    }

    .card-subtitle-serif {
        font-size: 14px !important;
        font-weight: 500 !important;
    }

    label,
    .field-label,
    .form-label,
    .filter-label,
    .label,
    .date-filter-label,
    .stat-label {
        font-family: var(--font-jakarta) !important;
        font-size: 12.5px !important;
        font-weight: 600;
        color: #1C3562;
    }

    .stat-label,
    .filter-label,
    .date-filter-label {
        color: #475974;
    }

    table thead th,
    th,
    .split-table th,
    .cust-hist-table thead th {
        font-family: var(--font-jakarta) !important;
        font-size: 11.5px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.04em !important;
        color: #475974 !important;
    }

    button,
    .btn-primary,
    .btn-secondary,
    .btn-amber,
    .btn-dark,
    .btn-dark-outline,
    .btn-outline,
    .btn-back,
    .back-btn-pill,
    .pay-back-pill,
    .btn-header-action,
    .btn-detail-outline,
    .btn-action-primary,
    .btn-action-outline,
    .btn-nav,
    .btn-studio,
    .btn-submit-primary,
    .btn-add-primary,
    .btn-submit-amber,
    .btn-amber-submit,
    .btn-cancel-red,
    .btn-cancel-outline,
    .btn-reset-outline,
    .btn-filter-apply,
    .btn-filter-active,
    .btn-filter-outline,
    .btn-filter-submit,
    .btn-approve-primary,
    .btn-outline-primary,
    .btn-outline-danger,
    .btn-action-detail,
    .btn-action-pesan,
    .settings-tab-btn,
    .step-item {
        font-family: var(--font-jakarta) !important;
        font-size: 13px;
    }

    /* ================= ANGKA STATISTIK, HARGA, JADWAL, TANGGAL & KODE (DM SANS TABULAR-NUMS) ================= */
    .num-tabular,
    .stat-val,
    .stat-number,
    .studio-price,
    .nearest-total-price,
    .nearest-total-val,
    .big-progress-val,
    .total-price-val,
    .cell-price,
    .summary-val,
    .summary-total-val,
    .review-cost-row span:last-child,
    .detail-row-tarip span:last-child,
    .detail-row-total span:last-child,
    .price-line-row span:last-child,
    .table-total-row span:last-child,
    .cell-booking-id,
    .booking-code-highlight,
    .bill-code,
    .timeline-date,
    .res-schedule-text,
    .res-date-full,
    .res-time-hours,
    .hero-meta,
    .cal-date-btn,
    .cal-title,
    .slot-btn,
    .slot-time,
    [style*="monospace"] {
        font-family: var(--font-dm-sans) !important;
        font-variant-numeric: tabular-nums;
        font-feature-settings: "tnum" 1;
    }

    .stat-val,
    .stat-number {
        font-size: 24px !important;
        font-weight: 700 !important;
        color: #1C3562 !important;
        line-height: 1.2 !important;
    }

    .studio-price,
    .nearest-total-price,
    .nearest-total-val,
    .big-progress-val,
    .total-price-val,
    .cell-price,
    .cell-booking-id,
    .booking-code-highlight,
    .bill-code {
        color: #1C3562 !important;
    }

    .hero-meta {
        font-size: 12.5px !important;
        line-height: 1.45 !important;
        color: #475974 !important;
    }

    /* ================= LENCANA SAGE OLIVE ================= */
    .badge-green,
    .badge-paid,
    .badge-status-green,
    .badge-completed-paid,
    .receipt-badge-status,
    .flash-success,
    .alert-ok {
        font-family: var(--font-jakarta);
        color: #4B531B;
        background: rgba(160, 170, 84, 0.16);
        border: 1px solid rgba(160, 170, 84, 0.45);
    }
</style>
