@extends('layouts.admin')

@section('title', 'Kelola Studio — Studio Musik Positif')

@section('page_css')
<style>
    /* Header Halaman */
    .studios-header {
        margin-bottom: 24px;
    }

    .studios-eyebrow {
        font-size: 11px;
        color: #475974;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .studios-h1 {
        font-size: 32px;
        font-weight: 400;
        color: #1C3562;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    .studios-sub {
        font-size: 13px;
        color: #475974;
    }

    /* Kartu */
    .studio-card {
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

    /* Baris Filter & Tambah */
    .filter-action-row {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .filter-inputs-group {
        display: flex;
        align-items: flex-end;
        gap: 12px;
        flex-wrap: wrap;
        flex: 1;
    }

    .filter-item {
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
    }

    .input-filter:focus {
        border-color: #1C3562;
    }

    .btn-filter-apply {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.32);
        color: #1C3562;
        font-size: 12.5px;
        font-weight: 500;
        padding: 0 16px;
        height: 38px;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-filter-apply:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
    }

    .btn-add-primary {
        background: #1C3562;
        color: #F9FAFC;
        font-weight: 600;
        font-size: 13px;
        padding: 0 18px;
        height: 38px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s ease;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-add-primary:hover {
        background: #15284B;
    }

    /* Tabel Studio */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .studios-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .studios-table th {
        background: #F1F4F9;
        color: #475974;
        font-weight: 600;
        font-size: 11.5px;
        padding: 10px 14px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.18);
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .studios-table td {
        padding: 13px 14px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.12);
        color: #1C3562;
        vertical-align: middle;
    }

    .studios-table tr:hover td {
        background: rgba(28, 53, 98, 0.02);
    }

    .studios-table tr.selected-studio td {
        background: rgba(28, 53, 98, 0.04);
    }

    .link-action {
        color: #1C3562;
        text-decoration: underline;
        font-weight: 500;
        font-size: 12.5px;
        cursor: pointer;
        background: none;
        border: none;
        padding: 0;
    }

    .link-action:hover {
        color: #15284B;
    }

    .action-divider {
        color: rgba(71, 89, 116, 0.35);
        margin: 0 4px;
        font-size: 12px;
    }

    /* Footer Tabel & Pagination */
    .table-footer-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid rgba(71, 89, 116, 0.14);
        flex-wrap: wrap;
        gap: 12px;
    }

    .pagination-wrap {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .page-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 500;
        border: 1px solid transparent;
        color: #475974;
        transition: all 0.15s ease;
    }

    .page-btn:hover:not(.active):not(.disabled) {
        background: rgba(28, 53, 98, 0.05);
        color: #1C3562;
    }

    .page-btn.active {
        background: #1C3562;
        color: #F9FAFC;
        font-weight: 600;
    }

    .page-btn.disabled {
        opacity: 0.35;
        cursor: not-allowed;
    }

    /* Grid Form 2 Kolom (Foto di Kiri 280px, Detail di Kanan) */
    .studio-form-grid {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 24px;
        align-items: start;
    }

    /* Kolom Foto */
    .photo-col {
        display: flex;
        flex-direction: column;
    }

    .photo-preview-box {
        width: 100%;
        aspect-ratio: 16 / 10;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid rgba(71, 89, 116, 0.20);
        background: #F1F4F9;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .photo-preview-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .photo-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: #475974;
        font-size: 12px;
        padding: 16px;
        text-align: center;
    }

    .btn-upload-trigger {
        margin-top: 12px;
        width: 100%;
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.32);
        color: #1C3562;
        font-size: 12.5px;
        font-weight: 500;
        padding: 9px;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.15s ease;
        text-align: center;
    }

    .btn-upload-trigger:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
    }

    .photo-hint {
        font-size: 11.5px;
        color: #475974;
        margin-top: 8px;
        text-align: center;
    }

    /* Kolom Input Detail */
    .fields-col {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 16px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-label {
        font-size: 12.5px;
        font-weight: 500;
        color: #1C3562;
    }

    .form-control {
        width: 100%;
        background: #F9FAFC;
        border: 1px solid rgba(71, 89, 116, 0.28);
        border-radius: 7px;
        padding: 9px 12px;
        font-size: 13px;
        color: #1C3562;
        outline: none;
        transition: border-color 0.15s ease;
    }

    .form-control:focus {
        border-color: #1C3562;
        background: #FFFFFF;
    }

    .textarea-control {
        resize: vertical;
        min-height: 72px;
    }

    .rate-note-box {
        font-size: 11.5px;
        color: #475974;
        margin-top: 6px;
    }

    .btn-submit-primary {
        background: #1C3562;
        color: #F9FAFC;
        font-weight: 600;
        font-size: 13px;
        padding: 10px 20px;
        border-radius: 7px;
        border: none;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-submit-primary:hover {
        background: #15284B;
    }

    .btn-cancel-outline {
        background: #FFFFFF;
        border: 1px solid rgba(185, 28, 28, 0.35);
        color: #B91C1C;
        font-size: 13px;
        font-weight: 500;
        padding: 10px 18px;
        border-radius: 7px;
        text-decoration: none;
        transition: all 0.15s ease;
        display: inline-block;
    }

    .btn-cancel-outline:hover {
        background: rgba(185, 28, 28, 0.06);
    }

    @media (max-width: 900px) {
        .studio-form-grid {
            grid-template-columns: 1fr;
        }

        .photo-preview-box {
            max-width: 320px;
        }

        .form-grid-2,
        .form-grid-3 {
            grid-template-columns: 1fr;
        }

        .filter-action-row {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-inputs-group {
            flex-direction: column;
            align-items: stretch;
        }

        .input-filter,
        .btn-filter-apply,
        .btn-add-primary {
            width: 100%;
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
                <path d="M9 18V5l12-2v13" />
                <circle cx="6" cy="18" r="3" />
                <circle cx="18" cy="16" r="3" />
            </svg>
        </div>
        <div class="page-header-text">
            <div class="page-eyebrow">Admin / Desktop / Kelola Studio</div>
            <h1 class="studios-h1 font-serif">Kelola Studio</h1>
            <p class="page-subtitle">Atur ruang studio, tarif per jam, kapasitas, peralatan, dan ketersediaannya.</p>
        </div>
    </div>

    <div class="page-header-actions">
        <a href="{{ route('admin.studios.create') }}" class="btn-add-primary">
            + Tambah Studio
        </a>
    </div>
</div>

<!-- ================= KARTU 1: DAFTAR STUDIO ================= -->
<div class="studio-card">
    <h2 class="card-title-serif font-serif">Daftar Studio</h2>

    <!-- Baris Filter -->
    <div class="filter-action-row">
        <form method="GET" action="{{ route('admin.studios.index') }}" class="filter-inputs-group">
            <!-- Cari Studio -->
            <div class="filter-item" style="flex: 1.5; min-width: 180px;">
                <label for="searchFilter" class="filter-label">Cari studio</label>
                <input type="text" id="searchFilter" name="search" placeholder="Nama studio" value="{{ request('search') }}" class="input-filter">
            </div>

            <!-- Filter Status -->
            <div class="filter-item" style="flex: 1; min-width: 140px;">
                <label for="statusFilter" class="filter-label">Status studio</label>
                <select id="statusFilter" name="status" class="input-filter">
                    <option value="">Semua status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <button type="submit" class="btn-filter-apply">Filter</button>
            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.studios.index') }}" class="btn-filter-apply" style="display: flex; align-items: center; justify-content: center; text-decoration: none;">Reset</a>
            @endif
        </form>
    </div>

    <!-- Tabel Studio -->
    <div class="table-responsive">
        <table class="studios-table">
            <thead>
                <tr>
                    <th>Nama studio</th>
                    <th>Tarif / jam</th>
                    <th>Kapasitas</th>
                    <th>Luas</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @if ($studios->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 36px 14px; color: #475974;">
                            Tidak ada studio yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                @else
                    @foreach ($studios as $s)
                        <tr>
                            <td style="font-weight: 600;">{{ $s->name }}</td>
                            <td>Rp{{ number_format($s->price_per_hour, 0, ',', '.') }}</td>
                            <td>{{ $s->capacity }}</td>
                            <td>{{ $s->area ?? '24 m²' }}</td>
                            <td>
                                @if ($s->status === 'aktif')
                                    <span class="badge-pill badge-active">Aktif</span>
                                @else
                                    <span class="badge-pill badge-inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.studios.edit', $s) }}" class="link-action">
                                    Ubah
                                </a>
                                <span class="action-divider">/</span>
                                <form method="POST" action="{{ route('admin.studios.toggle-status', $s->id) }}" style="display: inline; margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="link-action" style="color: {{ $s->status === 'aktif' ? '#B91C1C' : '#4B531B' }};">
                                        {{ $s->status === 'aktif' ? 'nonaktifkan' : 'aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <!-- Footer Tabel & Pagination -->
    <div class="table-footer-bar">
        <div style="font-size: 12.5px; color: #475974;">
            Menampilkan {{ $studios->firstItem() ?? 0 }}–{{ $studios->lastItem() ?? 0 }} dari {{ $studios->total() }} data
        </div>

        @if ($studios->hasPages())
            <div class="pagination-wrap">
                {{-- Previous Page Link --}}
                @if ($studios->onFirstPage())
                    <span class="page-btn disabled">&lsaquo;</span>
                @else
                    <a href="{{ $studios->previousPageUrl() }}" class="page-btn">&lsaquo;</a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($studios->getUrlRange(1, $studios->lastPage()) as $page => $url)
                    @if ($page == $studios->currentPage())
                        <span class="page-btn active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($studios->hasMorePages())
                    <a href="{{ $studios->nextPageUrl() }}" class="page-btn">&rsaquo;</a>
                @else
                    <span class="page-btn disabled">&rsaquo;</span>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
