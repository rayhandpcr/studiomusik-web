@extends('layouts.admin')

@section('title', 'Kelola Pengguna — Studio Musik Positif')

@section('page_css')
<style>
    /* Header Halaman */
    .users-header {
        margin-bottom: 24px;
    }

    .users-eyebrow {
        font-size: 11px;
        color: #475974;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .users-h1 {
        font-size: 32px;
        font-weight: 400;
        color: #1C3562;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    .users-sub {
        font-size: 13px;
        color: #475974;
    }

    /* Kartu Wrapper */
    .user-card {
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

    /* Baris Filter & Tombol Tambah */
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

    /* Tabel Pengguna */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .users-table th {
        background: #F1F4F9;
        color: #475974;
        font-weight: 600;
        font-size: 11.5px;
        padding: 10px 14px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.18);
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .users-table td {
        padding: 13px 14px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.12);
        color: #1C3562;
        vertical-align: middle;
    }

    .users-table tr:hover td {
        background: rgba(28, 53, 98, 0.02);
    }

    .users-table tr.selected-user td {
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

    /* Form Bawah (Tambah / Ubah) */
    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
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

    .btn-reset-outline {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.32);
        color: #1C3562;
        font-size: 13px;
        font-weight: 500;
        padding: 10px 18px;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-reset-outline:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
    }

    @media (max-width: 900px) {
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
<div class="users-header">
    <div class="users-eyebrow">Admin / desktop</div>
    <h1 class="users-h1 font-serif">Kelola pengguna</h1>
    <p class="users-sub">Kelola akun pelanggan, hak akses, dan status pengguna.</p>
</div>

<!-- ================= KARTU 1: DAFTAR PENGGUNA ================= -->
<div class="user-card">
    <h2 class="card-title-serif font-serif">Daftar pengguna</h2>

    <!-- Baris Filter & Tombol Tambah -->
    <div class="filter-action-row">
        <form method="GET" action="{{ route('admin.users.index') }}" class="filter-inputs-group">
            <!-- Cari Pengguna -->
            <div class="filter-item" style="flex: 1.4; min-width: 180px;">
                <label for="searchFilter" class="filter-label">Cari pengguna</label>
                <input type="text" id="searchFilter" name="search" placeholder="Nama atau email" value="{{ request('search') }}" class="input-filter">
            </div>

            <!-- Filter Peran -->
            <div class="filter-item" style="flex: 1; min-width: 130px;">
                <label for="roleFilter" class="filter-label">Peran</label>
                <select id="roleFilter" name="role" class="input-filter">
                    <option value="">Semua peran</option>
                    <option value="pelanggan" {{ request('role') === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <!-- Filter Status -->
            <div class="filter-item" style="flex: 1; min-width: 130px;">
                <label for="statusFilter" class="filter-label">Status</label>
                <select id="statusFilter" name="status" class="input-filter">
                    <option value="">Semua status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ request('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak aktif</option>
                </select>
            </div>

            <button type="submit" class="btn-filter-apply">Filter</button>
            @if (request()->hasAny(['search', 'role', 'status']))
                <a href="{{ route('admin.users.index') }}" class="btn-filter-apply" style="display: flex; align-items: center; justify-content: center; text-decoration: none;">Reset</a>
            @endif
        </form>

        <!-- Tombol Tambah Pengguna Baru -->
        <a href="{{ route('admin.users.index', ['create' => 1]) }}#form-pengguna" class="btn-add-primary">
            + Pengguna
        </a>
    </div>

    <!-- Tabel Pengguna -->
    <div class="table-responsive">
        <table class="users-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>WhatsApp</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @if ($users->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 36px 14px; color: #475974;">
                            Tidak ada pengguna yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                @else
                    @foreach ($users as $u)
                        <tr class="{{ (!$isCreating && $editingUser && $editingUser->id === $u->id) ? 'selected-user' : '' }}">
                            <td style="font-weight: 600;">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->phone ?? '-' }}</td>
                            <td>{{ ucfirst($u->role) }}</td>
                            <td>
                                @if ($u->status === 'aktif')
                                    <span class="badge-pill badge-active">Aktif</span>
                                @else
                                    <span class="badge-pill badge-inactive">Tidak aktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.users.index', ['edit' => $u->id]) }}#form-pengguna" class="link-action">
                                    Ubah
                                </a>

                                @if ($u->role === 'pelanggan')
                                    <span class="action-divider">/</span>
                                    <form method="POST" action="{{ route('admin.users.toggle-status', $u->id) }}" style="display: inline; margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="link-action" style="color: {{ $u->status === 'aktif' ? '#B91C1C' : '#4B531B' }};">
                                            {{ $u->status === 'aktif' ? 'nonaktifkan' : 'aktifkan' }}
                                        </button>
                                    </form>
                                @endif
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
            Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
        </div>

        @if ($users->hasPages())
            <div class="pagination-wrap">
                {{-- Previous Page Link --}}
                @if ($users->onFirstPage())
                    <span class="page-btn disabled">&lsaquo;</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}" class="page-btn">&lsaquo;</a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    @if ($page == $users->currentPage())
                        <span class="page-btn active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" class="page-btn">&rsaquo;</a>
                @else
                    <span class="page-btn disabled">&rsaquo;</span>
                @endif
            </div>
        @endif
    </div>
</div>

<!-- ================= KARTU 2: FORM TAMBAH / UBAH PENGGUNA ================= -->
<div class="user-card" id="form-pengguna">
    <h2 class="card-title-serif font-serif" style="margin-bottom: 4px;">
        @if ($isCreating)
            Form tambah pengguna
        @elseif ($editingUser)
            Form ubah pengguna &middot; {{ $editingUser->name }}
        @else
            Form pengguna
        @endif
    </h2>
    <p style="font-size: 12.5px; color: #475974; margin-bottom: 20px;">
        Pengguna dipilih dari tabel. Perubahan tidak menghapus riwayat reservasi.
    </p>

    @if ($isCreating)
        <!-- Form Tambah Pengguna Baru -->
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <!-- Baris 1: Nama & Email -->
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="createName" class="form-label">Nama lengkap</label>
                    <input type="text" id="createName" name="name" value="{{ old('name') }}" class="form-control" required placeholder="Contoh: Ahmad Dhani">
                    @error('name')
                        <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="createEmail" class="form-label">Email</label>
                    <input type="email" id="createEmail" name="email" value="{{ old('email') }}" class="form-control" required placeholder="contoh@gmail.com">
                    @error('email')
                        <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Baris 2: WhatsApp, Peran, Status -->
            <div class="form-grid-3">
                <div class="form-group">
                    <label for="createPhone" class="form-label">WhatsApp</label>
                    <input type="text" id="createPhone" name="phone" value="{{ old('phone') }}" class="form-control" required placeholder="081234567890">
                    @error('phone')
                        <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="createRole" class="form-label">Peran</label>
                    <select id="createRole" name="role" class="form-control" required>
                        <option value="pelanggan" {{ old('role') === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="createStatus" class="form-label">Status akun</label>
                    <select id="createStatus" name="status" class="form-control" required>
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak_aktif" {{ old('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak aktif</option>
                    </select>
                </div>
            </div>

            <!-- Baris 3: Kata Sandi Baru -->
            <div class="form-group" style="margin-bottom: 20px; max-width: 50%;">
                <label for="createPassword" class="form-label">Kata sandi awal (minimal 8 karakter)</label>
                <input type="password" id="createPassword" name="password" class="form-control" required placeholder="••••••••">
                @error('password')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Baris Tombol -->
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" class="btn-submit-primary">Simpan pengguna</button>
                <a href="{{ route('admin.users.index') }}" class="btn-cancel-outline">Batal</a>
            </div>
        </form>
    @elseif ($editingUser)
        <!-- Form Ubah Pengguna -->
        <form method="POST" action="{{ route('admin.users.update', $editingUser->id) }}">
            @csrf
            @method('PUT')

            <!-- Baris 1: Nama & Email -->
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="editName" class="form-label">Nama lengkap</label>
                    <input type="text" id="editName" name="name" value="{{ old('name', $editingUser->name) }}" class="form-control" required>
                    @error('name')
                        <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="editEmail" class="form-label">Email</label>
                    <input type="email" id="editEmail" name="email" value="{{ old('email', $editingUser->email) }}" class="form-control" required>
                    @error('email')
                        <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Baris 2: WhatsApp, Peran, Status -->
            <div class="form-grid-3">
                <div class="form-group">
                    <label for="editPhone" class="form-label">WhatsApp</label>
                    <input type="text" id="editPhone" name="phone" value="{{ old('phone', $editingUser->phone) }}" class="form-control" required>
                    @error('phone')
                        <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="editRole" class="form-label">Peran</label>
                    <select id="editRole" name="role" class="form-control" required>
                        <option value="pelanggan" {{ old('role', $editingUser->role) === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                        <option value="admin" {{ old('role', $editingUser->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="editStatus" class="form-label">Status akun</label>
                    <select id="editStatus" name="status" class="form-control" required>
                        <option value="aktif" {{ old('status', $editingUser->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak_aktif" {{ old('status', $editingUser->status) === 'tidak_aktif' ? 'selected' : '' }}>Tidak aktif</option>
                    </select>
                </div>
            </div>

            <!-- Baris Tombol Bawah -->
            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 18px;">
                <button type="submit" class="btn-submit-primary">Simpan perubahan</button>
                <a href="{{ route('admin.users.index') }}" class="btn-cancel-outline">Batal</a>
            </div>
        </form>

        <!-- Form Kirim Reset Kata Sandi Terpisah -->
        <form method="POST" action="{{ route('admin.users.send-reset', $editingUser->id) }}" style="margin-top: 12px;">
            @csrf
            <button type="submit" class="btn-reset-outline">
                Kirim reset kata sandi
            </button>
        </form>
    @else
        <p style="font-size: 13px; color: #475974;">
            Pilih pengguna dari tabel di atas untuk mengubah data, atau klik tombol <strong>+ Pengguna</strong> untuk membuat akun baru.
        </p>
    @endif
</div>
@endsection
