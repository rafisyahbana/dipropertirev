@extends('layouts.app')
@section('title', 'Edit Properti - Admin')

@push('styles')
<style>
.admin-form-wrap { padding-top: 90px; min-height: 100vh; background: var(--gray-50); }
.form-header { background: white; border-bottom: 1px solid var(--gray-100); padding: 1.5rem 2rem; display: flex; justify-content: space-between; align-items: center; }
.form-content { max-width: 960px; margin: 0 auto; padding: 2.5rem 2rem; }
.form-card { background: white; border-radius: 18px; padding: 2rem; border: 1px solid var(--gray-100); box-shadow: 0 2px 20px rgba(15,34,72,0.06); margin-bottom: 1.5rem; }
.form-card-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 600; color: var(--blue-900); margin-bottom: 1.5rem; padding-bottom: 0.8rem; border-bottom: 2px solid var(--blue-50); display: flex; align-items: center; gap: 0.6rem; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; }
.form-full { grid-column: 1 / -1; }
.form-group { display: flex; flex-direction: column; gap: 0.5rem; }
.form-group label { font-size: 0.8rem; font-weight: 700; color: var(--gray-600); text-transform: uppercase; letter-spacing: 0.06em; font-family: 'Times New Roman', serif; }
.form-group input, .form-group select, .form-group textarea { padding: 0.8rem 1rem; border: 1.5px solid var(--gray-200); border-radius: 10px; font-size: 0.9rem; color: var(--gray-900); outline: none; transition: all 0.2s; font-family: 'Times New Roman', serif; background: white; }
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: var(--blue-400); box-shadow: 0 0 0 3px rgba(37,99,235,0.08); }
.form-group textarea { resize: vertical; min-height: 140px; }
.toggle-group { display: flex; align-items: center; gap: 0.8rem; padding: 0.8rem 1rem; background: var(--gray-50); border-radius: 10px; border: 1.5px solid var(--gray-200); cursor: pointer; }
.toggle-group input[type="checkbox"] { width: 18px; height: 18px; accent-color: var(--blue-600); cursor: pointer; }
.toggle-group label { cursor: pointer; font-size: 0.9rem; color: var(--gray-700); font-family: 'Times New Roman', serif; }
.existing-images { display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 0.8rem; margin-bottom: 1rem; }
.existing-img { position: relative; border-radius: 10px; overflow: hidden; height: 85px; }
.existing-img img { width: 100%; height: 100%; object-fit: cover; }
.existing-img .main-tag { position: absolute; bottom: 0; left: 0; right: 0; background: rgba(37,99,235,0.85); color: white; text-align: center; font-size: 0.65rem; padding: 2px; font-family: 'Times New Roman', serif; }
</style>
@endpush

@section('content')
<div class="admin-form-wrap">
    <div class="form-header">
        <div>
            <h1 style="font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--blue-900);">Edit Properti</h1>
            <p style="color:var(--gray-400);font-size:0.82rem;font-family:'Times New Roman',serif;">{{ $property->title }}</p>
        </div>
        <a href="{{ route('admin.properties.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="form-content">
        <form action="{{ route('admin.properties.update', $property) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-card">
                <div class="form-card-title"><i class="fas fa-info-circle" style="color:var(--blue-500);"></i>Informasi Dasar</div>
                <div class="form-grid">
                    <div class="form-group form-full">
                        <label>Judul Properti *</label>
                        <input type="text" name="title" value="{{ old('title', $property->title) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Tipe *</label>
                        <select name="type" required>
                            @foreach(['rumah'=>'Rumah','apartemen'=>'Apartemen','tanah'=>'Tanah','ruko'=>'Ruko','villa'=>'Villa','kost'=>'Kost'] as $val => $label)
                            <option value="{{ $val }}" {{ old('type', $property->type) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="dijual" {{ old('status', $property->status) === 'dijual' ? 'selected' : '' }}>Dijual</option>
                            <option value="disewa" {{ old('status', $property->status) === 'disewa' ? 'selected' : '' }}>Disewa</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp) *</label>
                        <input type="number" name="price" value="{{ old('price', $property->price) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Periode Harga</label>
                        <input type="text" name="price_period" value="{{ old('price_period', $property->price_period) }}" placeholder="bulan / tahun">
                    </div>
                    <div class="form-group form-full">
                        <label>Deskripsi *</label>
                        <textarea name="description" required>{{ old('description', $property->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-title"><i class="fas fa-map-marker-alt" style="color:var(--blue-500);"></i>Lokasi</div>
                <div class="form-grid">
                    <div class="form-group form-full">
                        <label>Alamat *</label>
                        <input type="text" name="address" value="{{ old('address', $property->address) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Kota *</label>
                        <input type="text" name="city" value="{{ old('city', $property->city) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Provinsi *</label>
                        <input type="text" name="province" value="{{ old('province', $property->province) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Kecamatan</label>
                        <input type="text" name="district" value="{{ old('district', $property->district) }}">
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-title"><i class="fas fa-ruler-combined" style="color:var(--blue-500);"></i>Spesifikasi</div>
                <div class="form-grid">
                    <div class="form-group"><label>Kamar Tidur</label><input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" min="0"></div>
                    <div class="form-group"><label>Kamar Mandi</label><input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" min="0"></div>
                    <div class="form-group"><label>Lantai</label><input type="number" name="floors" value="{{ old('floors', $property->floors) }}" min="1"></div>
                    <div class="form-group"><label>Luas Bangunan (m²)</label><input type="number" name="building_area" value="{{ old('building_area', $property->building_area) }}" step="0.5"></div>
                    <div class="form-group"><label>Luas Tanah (m²)</label><input type="number" name="land_area" value="{{ old('land_area', $property->land_area) }}" step="0.5"></div>
                    <div class="form-group">
                        <label>Sertifikat</label>
                        <select name="certificate">
                            <option value="">-- Pilih --</option>
                            @foreach(['SHM','HGB','SHGB','Girik','Strata Title','PPJB','Lainnya'] as $cert)
                            <option value="{{ $cert }}" {{ old('certificate', $property->certificate) === $cert ? 'selected' : '' }}>{{ $cert }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group"><label>Garasi</label><input type="text" name="garage" value="{{ old('garage', $property->garage) }}"></div>
                    <div class="form-group">
                        <div class="toggle-group">
                            <input type="checkbox" name="is_furnished" id="is_furnished" value="1" {{ $property->is_furnished ? 'checked' : '' }}>
                            <label for="is_furnished">Furnished</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-title"><i class="fab fa-whatsapp" style="color:#25d366;"></i>Kontak Pemilik</div>
                <div class="form-grid">
                    <div class="form-group"><label>Nama Pemilik</label><input type="text" name="contact_name" value="{{ old('contact_name', $property->contact_name) }}"></div>
                    <div class="form-group"><label>Nomor WhatsApp</label><input type="text" name="whatsapp" value="{{ old('whatsapp', $property->whatsapp) }}"></div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-title"><i class="fas fa-images" style="color:var(--blue-500);"></i>Foto Properti</div>
                @if($property->images && count($property->images) > 0)
                <div style="margin-bottom:1rem;">
                    <div style="font-size:0.8rem;font-weight:700;color:var(--gray-500);margin-bottom:0.8rem;text-transform:uppercase;letter-spacing:0.06em;font-family:'Times New Roman',serif;">Foto Saat Ini</div>
                    <div class="existing-images">
                        @foreach($property->images as $i => $img)
                        <div class="existing-img">
                            <img src="{{ asset('storage/properties/'.$img) }}" alt="Foto {{ $i+1 }}"
                                 onerror="this.src='https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=200&q=60'">
                            @if($i === 0)<div class="main-tag">Foto Utama</div>@endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                <div style="border: 2px dashed var(--gray-200); border-radius: 12px; padding: 1.5rem; text-align: center; cursor: pointer; background: var(--gray-50);" onclick="document.getElementById('imgInput').click()">
                    <div style="font-size:1.5rem;color:var(--blue-300);margin-bottom:0.3rem;"><i class="fas fa-plus-circle"></i></div>
                    <div style="font-weight:600;color:var(--gray-600);font-size:0.9rem;font-family:'Times New Roman',serif;">Tambah Foto Baru</div>
                    <div style="font-size:0.75rem;color:var(--gray-400);font-family:'Times New Roman',serif;">Foto baru akan ditambahkan ke koleksi</div>
                </div>
                <input type="file" name="images[]" id="imgInput" multiple accept="image/*" style="display:none;" onchange="previewNew(this)">
                <div id="newPreview" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:0.8rem;margin-top:1rem;"></div>
            </div>

            <div class="form-card">
                <div class="form-card-title"><i class="fas fa-cog" style="color:var(--blue-500);"></i>Pengaturan</div>
                <div class="form-grid">
                    <div class="form-group">
                        <div class="toggle-group">
                            <input type="checkbox" name="is_featured" id="edit_featured" value="1" {{ $property->is_featured ? 'checked' : '' }}>
                            <label for="edit_featured">⭐ Properti Unggulan</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="toggle-group">
                            <input type="checkbox" name="is_active" id="edit_active" value="1" {{ $property->is_active ? 'checked' : '' }}>
                            <label for="edit_active">✅ Aktif</label>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:1rem;justify-content:flex-end;">
                <a href="{{ route('admin.properties.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui Properti</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewNew(input) {
    const grid = document.getElementById('newPreview');
    grid.innerHTML = '';
    Array.from(input.files).forEach(file => {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.style.cssText = 'position:relative;border-radius:10px;overflow:hidden;height:85px;';
            div.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;" alt="New">`;
            grid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endpush
