@extends('layouts.admin')

@section('title', 'Tambah Pengguna — Studio Musik Positif')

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

    /* Kartu Form */
    .user-card {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.06);
        padding: 24px 28px;
        margin-bottom: 24px;
        max-width: 920px;
    }

    .card-title-serif {
        font-size: 19px;
        font-weight: 400;
        color: #1C3562;
        margin-bottom: 6px;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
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
        transition: border-color 0.15s ease, background 0.15s ease;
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
        padding: 10px 22px;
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
        padding: 10px 20px;
        border-radius: 7px;
        text-decoration: none;
        transition: all 0.15s ease;
        display: inline-block;
    }

    .btn-cancel-outline:hover {
        background: rgba(185, 28, 28, 0.06);
    }

    @media (max-width: 800px) {
        .form-grid-2,
        .form-grid-3 {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<!-- Tombol Kembali -->
<a href="{{ route('admin.users.index') }}" class="btn-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M19 12H5M12 19l-7-7 7-7"/>
    </svg>
    Kembali ke daftar pengguna
</a>

<!-- Header Halaman -->
<div class="users-header">
    <div class="users-eyebrow">Admin / desktop / kelola pengguna / tambah</div>
    <h1 class="users-h1 font-serif">Tambah pengguna</h1>
    <p class="users-sub">Tambahkan akun pelanggan atau admin baru ke dalam sistem.</p>
</div>

<!-- Kartu Formulir Tambah -->
<div class="user-card">
    <h2 class="card-title-serif font-serif">Form tambah pengguna</h2>
    <p style="font-size: 12.5px; color: #475974; margin-bottom: 20px;">
        Pastikan informasi akun valid dan nomor WhatsApp aktif untuk kebutuhan konfirmasi.
    </p>

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <!-- Baris 1: Nama & Email -->
        <div class="form-grid-2">
            <div class="form-group">
                <label for="name" class="form-label">Nama lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required placeholder="Contoh: Ahmad Dhani">
                @error('name')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required placeholder="contoh@gmail.com">
                @error('email')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Baris 2: WhatsApp, Peran, Status -->
        <div class="form-grid-3">
            <div class="form-group">
                <label for="phone" class="form-label">WhatsApp</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" required placeholder="081234567890">
                @error('phone')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="role" class="form-label">Peran</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="pelanggan" {{ old('role') === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label for="status" class="form-label">Status akun</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ old('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak aktif</option>
                </select>
            </div>
        </div>

        <!-- Baris 3: Kata Sandi Baru -->
        <div class="form-group" style="margin-bottom: 22px; max-width: 48%;">
            <label for="password" class="form-label">Kata sandi awal (minimal 8 karakter)</label>
            <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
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
</div>
@endsection
