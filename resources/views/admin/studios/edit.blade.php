@extends('layouts.admin')

@section('title', 'Ubah Studio — Studio Musik Positif')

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
        padding: 24px 28px;
        margin-bottom: 24px;
    }

    .card-title-serif {
        font-size: 19px;
        font-weight: 400;
        color: #1C3562;
        margin-bottom: 6px;
    }

    /* Grid Form 2 Kolom (Foto di Kiri 280px, Detail di Kanan) */
    .studio-form-grid {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 28px;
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
        gap: 16px;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 18px;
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

    .textarea-control {
        resize: vertical;
        min-height: 80px;
    }

    .rate-note-box {
        font-size: 11.5px;
        color: #475974;
        margin-top: 4px;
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
    }
</style>
@endsection

@section('content')
<!-- Tombol Kembali -->
<a href="{{ route('admin.studios.index') }}" class="btn-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M19 12H5M12 19l-7-7 7-7"/>
    </svg>
    Kembali ke daftar studio
</a>

<!-- Header Halaman -->
<div class="studios-header">
    <div class="studios-eyebrow">Admin / desktop / kelola studio / ubah</div>
    <h1 class="studios-h1 font-serif">Ubah studio &middot; {{ $studio->name }}</h1>
    <p class="studios-sub">Perbarui spesifikasi studio, tarif per jam, kapasitas, atau status ketersediaannya.</p>
</div>

<!-- Kartu Formulir Ubah Studio -->
<div class="studio-card">
    <h2 class="card-title-serif font-serif">Form ubah studio</h2>
    <p style="font-size: 12.5px; color: #475974; margin-bottom: 22px;">
        Perubahan tarif hanya berlaku untuk reservasi baru di masa mendatang dan tidak mempengaruhi reservasi lama.
    </p>

    <form method="POST" action="{{ route('admin.studios.update', $studio->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="studio-form-grid">
            <!-- Kolom Kiri: Foto Studio -->
            <div class="photo-col">
                <div class="photo-preview-box" id="photoPreviewBox">
                    @if ($studio->image)
                        <img src="{{ asset($studio->image) }}" alt="{{ $studio->name }}" class="photo-preview-img" id="photoPreviewImg">
                        <div class="photo-placeholder" id="photoPlaceholder" style="display: none;">
                            <svg width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                            <span>Belum ada foto studio</span>
                        </div>
                    @else
                        <div class="photo-placeholder" id="photoPlaceholder">
                            <svg width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                            <span>Belum ada foto studio</span>
                        </div>
                        <img src="" alt="" class="photo-preview-img" id="photoPreviewImg" style="display: none;">
                    @endif
                </div>

                <input type="file" name="image" id="studioImageInput" accept="image/jpeg,image/png,image/jpg" style="display: none;" onchange="previewStudioPhoto(this)">

                <button type="button" class="btn-upload-trigger" onclick="document.getElementById('studioImageInput').click()">
                    Unggah / ganti foto
                </button>
                <div class="photo-hint">JPG atau PNG &middot; maksimal 5 MB</div>
                @error('image')
                    <span style="color: #B91C1C; font-size: 11.5px; text-align: center; margin-top: 4px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kolom Kanan: Detail Input -->
            <div class="fields-col">
                <!-- Baris 1: Nama Studio & Tarif per Jam -->
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="studioName" class="form-label">Nama studio</label>
                        <input type="text" id="studioName" name="name" value="{{ old('name', $studio->name) }}" class="form-control" required placeholder="Contoh: Studio A">
                        @error('name')
                            <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="studioPrice" class="form-label">Tarif per jam (Rp)</label>
                        <input type="text" id="studioPrice" name="price_per_hour" value="{{ old('price_per_hour', (int)$studio->price_per_hour) }}" class="form-control" required placeholder="Contoh: 70000">
                        @error('price_per_hour')
                            <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Baris 2: Kapasitas, Luas, Status -->
                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="studioCapacity" class="form-label">Kapasitas</label>
                        <input type="text" id="studioCapacity" name="capacity" value="{{ old('capacity', $studio->capacity) }}" class="form-control" required placeholder="4–6 orang">
                        @error('capacity')
                            <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="studioArea" class="form-label">Luas ruangan</label>
                        <input type="text" id="studioArea" name="area" value="{{ old('area', $studio->area ?? '24 m²') }}" class="form-control" placeholder="24 m²">
                        @error('area')
                            <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="studioStatus" class="form-label">Status ketersediaan</label>
                        <select id="studioStatus" name="status" class="form-control" required>
                            <option value="aktif" {{ old('status', $studio->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $studio->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Baris 3: Peralatan & Fasilitas -->
                <div class="form-group">
                    <label for="studioFacilities" class="form-label">Peralatan &amp; fasilitas</label>
                    <textarea id="studioFacilities" name="facilities" rows="3" class="form-control textarea-control" placeholder="AC, 2 mic, 3 speaker, 1 gitar listrik, 1 gitar bass, 1 keyboard, 1 drum">{{ old('facilities', $studio->facilities ?? $studio->description) }}</textarea>
                    @error('facilities')
                        <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Baris 4: Jam Operasional -->
                <div class="form-group">
                    <label for="studioHours" class="form-label">Jam operasional</label>
                    <input type="text" id="studioHours" name="operational_hours" value="{{ old('operational_hours', $studio->operational_hours ?? 'Setiap hari · 09.00–23.59') }}" class="form-control" placeholder="Setiap hari · 09.00–23.59">
                    @error('operational_hours')
                        <span style="color: #B91C1C; font-size: 11.5px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="rate-note-box">
                    Perubahan tarif hanya berlaku untuk reservasi baru, bukan reservasi yang sudah dikonfirmasi.
                </div>

                <!-- Baris Tombol -->
                <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 12px;">
                    <button type="submit" class="btn-submit-primary">
                        Simpan perubahan
                    </button>
                    <a href="{{ route('admin.studios.index') }}" class="btn-cancel-outline">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('page_js')
<script>
    function previewStudioPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('photoPreviewImg');
                const placeholder = document.getElementById('photoPlaceholder');
                if (img) {
                    img.src = e.target.result;
                    img.style.display = 'block';
                }
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
