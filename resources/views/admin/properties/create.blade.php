@extends('layouts.app')
@section('title', 'Tambah Properti - Admin')

@push('styles')
<style>
.admin-form-wrap { padding-top: 90px; min-height: 100vh; background: var(--gray-50); }
.form-header {
    background: white;
    border-bottom: 1px solid var(--gray-100);
    padding: 1.5rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.form-content { max-width: 960px; margin: 0 auto; padding: 2.5rem 2rem; }
.form-card {
    background: white;
    border-radius: 18px;
    padding: 2rem;
    border: 1px solid var(--gray-100);
    box-shadow: 0 2px 20px rgba(15,34,72,0.06);
    margin-bottom: 1.5rem;
}
.form-card-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--blue-900);
    margin-bottom: 1.5rem;
    padding-bottom: 0.8rem;
    border-bottom: 2px solid var(--blue-50);
    display: flex;
    align-items: center;
    gap: 0.6rem;
}
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; }
.form-full { grid-column: 1 / -1; }
.form-group { display: flex; flex-direction: column; gap: 0.5rem; }
.form-group label {
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--gray-600);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    font-family: 'Times New Roman', serif;
}
.form-group input,
.form-group select,
.form-group textarea {
    padding: 0.8rem 1rem;
    border: 1.5px solid var(--gray-200);
    border-radius: 10px;
    font-size: 0.9rem;
    color: var(--gray-900);
    outline: none;
    transition: all 0.2s;
    font-family: 'Times New Roman', serif;
    background: white;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: var(--blue-400);
    box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
}
.form-group textarea { resize: vertical; min-height: 140px; }
.form-group .error { font-size: 0.78rem; color: #dc2626; font-family: 'Times New Roman', serif; }
.toggle-group {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 0.8rem 1rem;
    background: var(--gray-50);
    border-radius: 10px;
    border: 1.5px solid var(--gray-200);
    cursor: pointer;
}
.toggle-group input[type="checkbox"] {
    width: 18px; height: 18px;
    accent-color: var(--blue-600);
    cursor: pointer;
}
.toggle-group label {
    cursor: pointer;
    font-size: 0.9rem;
    color: var(--gray-700);
    font-family: 'Times New Roman', serif;
}
.upload-area {
    border: 2px dashed var(--gray-200);
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    background: var(--gray-50);
}
.upload-area:hover, .upload-area.dragover {
    border-color: var(--blue-400);
    background: var(--blue-50);
}
.upload-icon { font-size: 2rem; color: var(--blue-300); margin-bottom: 0.5rem; }
.preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 0.8rem;
    margin-top: 1rem;
}
.preview-item {
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    height: 90px;
}
.preview-item img { width: 100%; height: 100%; object-fit: cover; }
.preview-item .remove-btn {
    position: absolute;
    top: 4px; right: 4px;
    background: rgba(220,38,38,0.85);
    color: white;
    border: none;
    border-radius: 50%;
    width: 22px; height: 22px;
    font-size: 0.7rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}
@media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-full { grid-column: 1; }
}
</style>
@endpush

@section('content')
<div class="admin-form-wrap">
    <div class="form-header">
        <div>
            <h1 style="font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--blue-900);">Tambah Properti Baru</h1>
            <p style="color:var(--gray-400);font-size:0.82rem;font-family:'Times New Roman',serif;">Isi semua informasi properti dengan lengkap</p>
        </div>
        <a href="{{ route('admin.properties.index') }}" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="form-content">
        <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data" id="propertyForm">
            @csrf

            <!-- INFORMASI DASAR -->
            <div class="form-card" data-aos="fade-up">
                <div class="form-card-title"><i class="fas fa-info-circle" style="color:var(--blue-500);"></i>Informasi Dasar</div>
                <div class="form-grid">
                    <div class="form-group form-full">
                        <label>Judul Properti *</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Rumah Mewah 4 Kamar di Kemang, Jakarta Selatan" required>
                        @error('title')<span class="error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label>Tipe Properti *</label>
                        <select name="type" required>
                            <option value="">-- Pilih Tipe --</option>
                            @foreach(['rumah'=>'Rumah','apartemen'=>'Apartemen','tanah'=>'Tanah','ruko'=>'Ruko','villa'=>'Villa','kost'=>'Kost'] as $val => $label)
                            <option value="{{ $val }}" {{ old('type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="dijual" {{ old('status') === 'dijual' ? 'selected' : '' }}>Dijual</option>
                            <option value="disewa" {{ old('status') === 'disewa' ? 'selected' : '' }}>Disewa</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp) *</label>
                        <input type="number" name="price" value="{{ old('price') }}" placeholder="850000000" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Periode Harga (untuk sewa)</label>
                        <input type="text" name="price_period" value="{{ old('price_period') }}" placeholder="bulan / tahun">
                    </div>
                    <div class="form-group form-full">
                        <label>Deskripsi *</label>
                        <textarea name="description" placeholder="Deskripsikan properti secara detail..." required>{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- LOKASI -->
            <div class="form-card" data-aos="fade-up" data-aos-delay="100">
                <div class="form-card-title"><i class="fas fa-map-marker-alt" style="color:var(--blue-500);"></i>Lokasi</div>
                <div class="form-grid">
                    <div class="form-group form-full">
                        <label>Alamat Lengkap *</label>
                        <input type="text" name="address" value="{{ old('address') }}" placeholder="Jl. Kemang Raya No. 12" required>
                    </div>
                    <div class="form-group">
                        <label>Kota *</label>
                        <input type="text" name="city" value="{{ old('city') }}" placeholder="Jakarta Selatan" required>
                    </div>
                    <div class="form-group">
                        <label>Provinsi *</label>
                        <input type="text" name="province" value="{{ old('province') }}" placeholder="DKI Jakarta" required>
                    </div>
                    <div class="form-group">
                        <label>Kecamatan</label>
                        <input type="text" name="district" value="{{ old('district') }}" placeholder="Kemang">
                    </div>
                </div>
            </div>

            <!-- SPESIFIKASI -->
            <div class="form-card" data-aos="fade-up" data-aos-delay="150">
                <div class="form-card-title"><i class="fas fa-ruler-combined" style="color:var(--blue-500);"></i>Spesifikasi</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Kamar Tidur</label>
                        <input type="number" name="bedrooms" value="{{ old('bedrooms') }}" placeholder="4" min="0">
                    </div>
                    <div class="form-group">
                        <label>Kamar Mandi</label>
                        <input type="number" name="bathrooms" value="{{ old('bathrooms') }}" placeholder="3" min="0">
                    </div>
                    <div class="form-group">
                        <label>Jumlah Lantai</label>
                        <input type="number" name="floors" value="{{ old('floors') }}" placeholder="2" min="1">
                    </div>
                    <div class="form-group">
                        <label>Luas Bangunan (m²)</label>
                        <input type="number" name="building_area" value="{{ old('building_area') }}" placeholder="150" min="0" step="0.5">
                    </div>
                    <div class="form-group">
                        <label>Luas Tanah (m²)</label>
                        <input type="number" name="land_area" value="{{ old('land_area') }}" placeholder="200" min="0" step="0.5">
                    </div>
                    <div class="form-group">
                        <label>Sertifikat</label>
                        <select name="certificate">
                            <option value="">-- Pilih Sertifikat --</option>
                            @foreach(['SHM','HGB','SHGB','Girik','Strata Title','PPJB','Lainnya'] as $cert)
                            <option value="{{ $cert }}" {{ old('certificate') === $cert ? 'selected' : '' }}>{{ $cert }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kondisi</label>
                        <select name="condition">
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Baru" {{ old('condition') === 'Baru' ? 'selected' : '' }}>Baru</option>
                            <option value="Bekas" {{ old('condition') === 'Bekas' ? 'selected' : '' }}>Bekas / Second</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Menghadap</label>
                        <select name="facing">
                            <option value="">-- Pilih --</option>
                            @foreach(['Timur','Barat','Utara','Selatan','Tenggara','Barat Laut'] as $f)
                            <option value="{{ $f }}" {{ old('facing') === $f ? 'selected' : '' }}>{{ $f }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Garasi / Carport</label>
                        <input type="text" name="garage" value="{{ old('garage') }}" placeholder="2 mobil">
                    </div>
                    <div class="form-group">
                        <div class="toggle-group">
                            <input type="checkbox" name="is_furnished" id="is_furnished" value="1" {{ old('is_furnished') ? 'checked' : '' }}>
                            <label for="is_furnished">Furnished (sudah berperabot)</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KONTAK -->
            <div class="form-card" data-aos="fade-up" data-aos-delay="200">
                <div class="form-card-title"><i class="fab fa-whatsapp" style="color:#25d366;"></i>Kontak Pemilik</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Pemilik</label>
                        <input type="text" name="contact_name" value="{{ old('contact_name') }}" placeholder="Budi Santoso">
                    </div>
                    <div class="form-group">
                        <label>Nomor WhatsApp *</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="08123456789" required>
                        <small style="color:var(--gray-400);font-size:0.75rem;font-family:'Times New Roman',serif;">Calon pembeli akan diarahkan ke nomor ini</small>
                    </div>
                </div>
            </div>

            <!-- FOTO -->
            <div class="form-card" data-aos="fade-up" data-aos-delay="250">
                <div class="form-card-title"><i class="fas fa-images" style="color:var(--blue-500);"></i>Foto Properti</div>
                <div class="upload-area" id="uploadArea" onclick="document.getElementById('imgInput').click()">
                    <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                    <div style="font-weight:600;color:var(--gray-700);font-family:'Times New Roman',serif;">Klik atau seret foto ke sini</div>
                    <div style="font-size:0.8rem;color:var(--gray-400);margin-top:0.3rem;font-family:'Times New Roman',serif;">JPG, PNG, WEBP. Maks 5MB per foto. Foto pertama akan menjadi foto utama.</div>
                </div>
                <input type="file" name="images[]" id="imgInput" multiple accept="image/*" style="display:none;" onchange="previewImages(this)">
                <div class="preview-grid" id="previewGrid"></div>
            </div>

            <!-- PENGATURAN -->
            <div class="form-card" data-aos="fade-up" data-aos-delay="300">
                <div class="form-card-title"><i class="fas fa-cog" style="color:var(--blue-500);"></i>Pengaturan</div>
                <div class="form-grid">
                    <div class="form-group">
                        <div class="toggle-group">
                            <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                            <label for="is_featured">⭐ Tampilkan sebagai Properti Unggulan</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="toggle-group">
                            <input type="checkbox" name="is_active" id="is_active" value="1" checked>
                            <label for="is_active">✅ Aktif (tampilkan di website)</label>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:1rem;justify-content:flex-end;margin-top:0.5rem;">
                <a href="{{ route('admin.properties.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Properti
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImages(input) {
    const grid = document.getElementById('previewGrid');
    grid.innerHTML = '';
    const files = Array.from(input.files);
    files.forEach((file, i) => {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.className = 'preview-item';
            div.innerHTML = `<img src="${e.target.result}" alt="Preview">` +
                (i === 0 ? '<div style="position:absolute;bottom:0;left:0;right:0;background:rgba(37,99,235,0.85);color:white;text-align:center;font-size:0.65rem;padding:2px;font-family:Times New Roman,serif;">Foto Utama</div>' : '');
            grid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

// Drag and drop
const area = document.getElementById('uploadArea');
['dragover','dragleave','drop'].forEach(evt => {
    area.addEventListener(evt, e => {
        e.preventDefault();
        if (evt === 'dragover') area.classList.add('dragover');
        else area.classList.remove('dragover');
        if (evt === 'drop') {
            const input = document.getElementById('imgInput');
            input.files = e.dataTransfer.files;
            previewImages(input);
        }
    });
});
</script>
@endpush
