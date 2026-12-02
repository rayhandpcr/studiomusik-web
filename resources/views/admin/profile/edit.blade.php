@extends('layouts.admin')

@section('title', 'Pengaturan Akun — Studio Musik Positif')

@section('page_css')
<style>
    /* Bilah Tab Navigasi Modern */
    .settings-tabs {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px;
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        border-radius: 11px;
        margin-bottom: 20px;
        box-shadow: 0 2px 6px rgba(28, 53, 98, 0.04);
        max-width: 100%;
        flex-wrap: wrap;
    }

    .settings-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: var(--warna-subjudul, #475974);
        font-family: var(--font-montserrat, sans-serif);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .settings-tab-btn svg {
        width: 16px;
        height: 16px;
        stroke: currentColor;
        stroke-width: 1.9;
        fill: none;
        flex-shrink: 0;
    }

    .settings-tab-btn .tab-active-dot {
        width: 6px;
        height: 6px;
        border-radius: 999px;
        background: #A0AA54;
        display: none;
        flex-shrink: 0;
    }

    .settings-tab-btn.is-active {
        background: #1C3562;
        color: #FFFFFF;
        box-shadow: 0 3px 10px rgba(28, 53, 98, 0.16);
    }

    .settings-tab-btn.is-active .tab-active-dot {
        display: inline-block;
    }

    .settings-tab-btn:not(.is-active):hover {
        background: rgba(28, 53, 98, 0.05);
        color: #1C3562;
    }

    /* Panel Tab & Animasi Halus */
    @keyframes tabPanelFade {
        from {
            opacity: 0;
            transform: translateY(6px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .settings-panels {
        width: 100%;
        box-sizing: border-box;
    }

    .settings-panel {
        display: none;
        width: 100%;
        box-sizing: border-box;
    }

    .settings-panel.is-active {
        display: block;
        animation: tabPanelFade 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .profile-card {
        width: 100%;
        box-sizing: border-box;
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.18);
        box-shadow: 0 1px 3px rgba(28, 53, 98, 0.06);
        border-radius: 10px;
        padding: 24px 28px;
    }

    .profile-card-title {
        font-size: 20px;
        font-weight: 700;
        color: #1C3562;
        margin-bottom: 18px;
    }

    /* Info Header Akun */
    .user-overview-box {
        display: flex;
        align-items: center;
        gap: 16px;
        padding-bottom: 20px;
        margin-bottom: 22px;
        border-bottom: 1px solid rgba(71, 89, 116, 0.16);
    }

    .avatar-circle {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: #1C3562;
        border: 2px solid #A0AA54;
        color: #F9FAFC;
        font-size: 22px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .user-meta-name {
        font-size: 17px;
        font-weight: 600;
        color: #1C3562;
        line-height: 1.2;
        margin-bottom: 3px;
    }

    .user-meta-sub {
        font-size: 12.5px;
        color: #475974;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .badge-role {
        font-size: 10.5px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 4px;
        background: rgba(160, 170, 84, 0.20);
        border: 1px solid rgba(160, 170, 84, 0.50);
        color: #4B531B;
        text-transform: capitalize;
    }

    /* Grid Form 2 Kolom */
    .profile-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        width: 100%;
        margin-bottom: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
        margin-bottom: 0;
    }

    .form-group-row-start {
        grid-column: 1 / 2;
    }

    .form-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #1C3562;
    }

    .input-field {
        width: 100%;
        box-sizing: border-box;
        height: 42px;
        background: #FFFFFF;
        border: 1px solid rgba(71, 89, 116, 0.28);
        border-radius: 8px;
        padding: 0 14px;
        color: #334155;
        font-size: 14.5px;
        outline: none;
        transition: border-color 0.15s ease;
    }

    .input-field:focus {
        border-color: #1C3562;
    }

    .input-pass-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-pass-wrap .input-field {
        padding-right: 92px;
    }

    .pass-toggle-btn {
        position: absolute;
        right: 12px;
        background: none;
        border: none;
        color: #475974;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        padding: 0;
    }

    .pass-toggle-btn:hover {
        color: #1C3562;
    }

    .btn-submit-amber {
        background: #1C3562;
        color: #F9FAFC;
        font-weight: 600;
        font-size: 13px;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-submit-amber:hover {
        background: #15284B;
    }

    .err-text {
        color: #B91C1C;
        font-size: 11.5px;
        margin-top: 2px;
    }

    @media (max-width: 767.98px) {
        .profile-form-grid {
            grid-template-columns: 1fr;
        }

        .form-group-row-start {
            grid-column: auto;
        }
    }
</style>
@endsection

@section('content')
@php
    $passwordSuccess = session('success') && str_contains(strtolower((string) session('success')), 'kata sandi');
    $hasPasswordErrors = $errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation');
    $activeTab = ($hasPasswordErrors || $passwordSuccess) ? 'pengaturan-akun' : 'informasi-diri';
@endphp

<!-- Header Halaman -->
<div class="page-header">
    <div class="page-header-left">
        <div class="page-icon-badge">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4" />
                <path d="M20 21a8 8 0 1 0-16 0" />
            </svg>
        </div>
        <div class="page-header-text">
            <div class="page-eyebrow">Admin / Desktop / Pengaturan Akun</div>
            <h1 class="profile-h1 font-serif">Pengaturan Akun</h1>
            <p class="page-subtitle">Kelola informasi data diri dan keamanan kata sandi akunmu.</p>
        </div>
    </div>
</div>

<!-- Navigasi 2 Tab Modern -->
<div class="settings-tabs" role="tablist" aria-label="Menu Pengaturan Akun">
    <button type="button"
        class="settings-tab-btn {{ $activeTab === 'informasi-diri' ? 'is-active' : '' }}"
        data-tab="informasi-diri"
        role="tab"
        aria-selected="{{ $activeTab === 'informasi-diri' ? 'true' : 'false' }}"
        aria-controls="panel-informasi-diri">
        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="8" r="4" />
            <path d="M20 21a8 8 0 1 0-16 0" />
        </svg>
        <span>Informasi Diri</span>
        <span class="tab-active-dot" aria-hidden="true"></span>
    </button>

    <button type="button"
        class="settings-tab-btn {{ $activeTab === 'pengaturan-akun' ? 'is-active' : '' }}"
        data-tab="pengaturan-akun"
        role="tab"
        aria-selected="{{ $activeTab === 'pengaturan-akun' ? 'true' : 'false' }}"
        aria-controls="panel-pengaturan-akun">
        <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="11" width="18" height="11" rx="2" />
            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
        </svg>
        <span>Pengaturan Akun</span>
        <span class="tab-active-dot" aria-hidden="true"></span>
    </button>
</div>

<!-- Panel Konten Lebar Penuh -->
<div class="settings-panels">
    <!-- ================= PANEL 1: INFORMASI DIRI ================= -->
    <div id="panel-informasi-diri" class="settings-panel {{ $activeTab === 'informasi-diri' ? 'is-active' : '' }}" role="tabpanel">
        <div class="profile-card">
            <h2 class="profile-card-title font-serif">Informasi Data Diri</h2>

            <!-- Ringkasan Avatar & Identitas -->
            <div class="user-overview-box">
                <div class="avatar-circle font-serif">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="user-meta-name font-serif">{{ $user->name }}</div>
                    <div class="user-meta-sub">
                        <span>{{ $user->email }}</span>
                        <span>&middot;</span>
                        <span class="badge-role">{{ ucfirst($user->role) }}</span>
                    </div>
                    <div style="font-size: 11.5px; color: #475974; margin-top: 4px;">
                        Bergabung sejak {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="profile-form-grid">
                    <!-- Nama Lengkap -->
                    <div class="form-group">
                        <label class="form-label" for="inputName">Nama lengkap</label>
                        <input type="text" id="inputName" name="name" value="{{ old('name', $user->name) }}" class="input-field" required>
                        @error('name')
                            <span class="err-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label" for="inputEmail">Email</label>
                        <input type="email" id="inputEmail" name="email" value="{{ old('email', $user->email) }}" class="input-field" required>
                        @error('email')
                            <span class="err-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Nomor WhatsApp -->
                    <div class="form-group form-group-row-start">
                        <label class="form-label" for="inputPhone">Nomor WhatsApp</label>
                        <input type="text" id="inputPhone" name="phone" value="{{ old('phone', $user->phone) }}" class="input-field" placeholder="081234567890">
                        @error('phone')
                            <span class="err-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn-submit-amber">
                    Simpan perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- ================= PANEL 2: PENGATURAN AKUN & KEAMANAN ================= -->
    <div id="panel-pengaturan-akun" class="settings-panel {{ $activeTab === 'pengaturan-akun' ? 'is-active' : '' }}" role="tabpanel">
        <div class="profile-card">
            <h2 class="profile-card-title font-serif">Pengaturan Akun &amp; Keamanan</h2>

            <form method="POST" action="{{ route('admin.profile.password') }}">
                @csrf
                @method('PUT')

                <div class="profile-form-grid">
                    <!-- Kata Sandi Saat Ini -->
                    <div class="form-group form-group-row-start">
                        <label class="form-label" for="currentPasswordInput">Kata sandi saat ini</label>
                        <div class="input-pass-wrap">
                            <input type="password" id="currentPasswordInput" name="current_password" class="input-field" placeholder="••••••••" required>
                            <button type="button" class="pass-toggle-btn" onclick="togglePasswordVisibility('currentPasswordInput', this)">Tampilkan</button>
                        </div>
                        @error('current_password')
                            <span class="err-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Kata Sandi Baru -->
                    <div class="form-group form-group-row-start">
                        <label class="form-label" for="newPasswordInput">Kata sandi baru</label>
                        <div class="input-pass-wrap">
                            <input type="password" id="newPasswordInput" name="password" class="input-field" placeholder="Minimal 8 karakter" required>
                            <button type="button" class="pass-toggle-btn" onclick="togglePasswordVisibility('newPasswordInput', this)">Tampilkan</button>
                        </div>
                        @error('password')
                            <span class="err-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Konfirmasi Kata Sandi Baru -->
                    <div class="form-group">
                        <label class="form-label" for="confirmPasswordInput">Konfirmasi kata sandi baru</label>
                        <div class="input-pass-wrap">
                            <input type="password" id="confirmPasswordInput" name="password_confirmation" class="input-field" placeholder="Ulangi kata sandi baru" required>
                            <button type="button" class="pass-toggle-btn" onclick="togglePasswordVisibility('confirmPasswordInput', this)">Tampilkan</button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit-amber">
                    Perbarui kata sandi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('page_js')
<script>
    function togglePasswordVisibility(fieldId, btn) {
        const input = document.getElementById(fieldId);
        if (!input) {
            return;
        }
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = 'Sembunyikan';
        } else {
            input.type = 'password';
            btn.textContent = 'Tampilkan';
        }
    }

    (function () {
        const tabButtons = document.querySelectorAll('.settings-tab-btn');
        const tabPanels = {
            'informasi-diri': document.getElementById('panel-informasi-diri'),
            'pengaturan-akun': document.getElementById('panel-pengaturan-akun')
        };

        function activateTab(tabName, updateHash) {
            if (!tabPanels[tabName]) {
                return;
            }

            tabButtons.forEach(function (btn) {
                const isMatch = btn.getAttribute('data-tab') === tabName;
                btn.classList.toggle('is-active', isMatch);
                btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
            });

            Object.keys(tabPanels).forEach(function (key) {
                const panel = tabPanels[key];
                if (!panel) {
                    return;
                }
                panel.classList.toggle('is-active', key === tabName);
            });

            if (updateHash && window.history && typeof window.history.replaceState === 'function') {
                window.history.replaceState(null, '', '#' + tabName);
            }
        }

        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetTab = this.getAttribute('data-tab');
                activateTab(targetTab, true);
            });
        });

        const hasServerTabPriority = @json($hasPasswordErrors || $passwordSuccess);
        const initialHash = window.location.hash ? window.location.hash.replace('#', '') : '';
        if (!hasServerTabPriority && (initialHash === 'pengaturan-akun' || initialHash === 'informasi-diri')) {
            activateTab(initialHash, false);
        }
    })();
</script>
@endsection
