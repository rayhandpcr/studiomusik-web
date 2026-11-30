@extends('layouts.admin')

@section('title', 'Ubah Pengguna — Studio Musik Positif')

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

    .btn-reset-outline {
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.32);
        color: #1C3562;
        font-size: 13px;
        font-weight: 500;
        padding: 10px 20px;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-reset-outline:hover {
        background: rgba(28, 53, 98, 0.05);
        border-color: #1C3562;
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
    <div class="users-eyebrow">Admin / desktop / kelola pengguna / ubah</div>
    <h1 class="users-h1 font-serif">Ubah pengguna &middot; {{ $user->name }}</h1>
    <p class="users-sub">Perbarui informasi akun pengguna. Perubahan tidak akan menghapus riwayat transaksi atau reservasi.</p>
</div>

<!-- Kartu Formulir Ubah -->
<div class="user-card">
    <h2 class="card-title-serif font-serif">Form ubah pengguna</h2>
    <p style="font-size: 12.5px; color: #475974; margin-bottom: 20px;">
        Sesuaikan nama, email, nomor WhatsApp, peran, atau status akun pengguna di bawah ini.
    </p>

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <!-- Baris 1: Nama & Email -->
        <div class="form-grid-2">
            <div class="form-group">
                <label for="name" class="form-label">Nama lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                @error('name')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                @error('email')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Baris 2: WhatsApp, Peran, Status -->
        <div class="form-grid-3">
            <div class="form-group">
                <label for="phone" class="form-label">WhatsApp</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required>
                @error('phone')
                    <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="role" class="form-label">Peran</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="pelanggan" {{ old('role', $user->role) === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label for="status" class="form-label">Status akun</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="aktif" {{ old('status', $user->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak_aktif" {{ old('status', $user->status) === 'tidak_aktif' ? 'selected' : '' }}>Tidak aktif</option>
                </select>
            </div>
        </div>

        <!-- Baris Tombol Aksi -->
        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px;">
            <button type="submit" class="btn-submit-primary">Simpan perubahan</button>
            <a href="{{ route('admin.users.index') }}" class="btn-cancel-outline">Batal</a>
        </div>
    </form>

    <!-- Tombol Kirim Reset Kata Sandi Terpisah -->
    <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid rgba(71, 89, 116, 0.15);">
        <p style="font-size: 12.5px; color: #475974; margin-bottom: 10px;">
            Lupa kata sandi atau butuh akses masuk kembali? Buat token dan kirim notifikasi reset kata sandi ke akun ini:
        </p>
        <form method="POST" action="{{ route('admin.users.send-reset', $user->id) }}">
            @csrf
            <button type="submit" class="btn-reset-outline">
                Kirim reset kata sandi
            </button>
        </form>
    </div>
</div>
@endsection
