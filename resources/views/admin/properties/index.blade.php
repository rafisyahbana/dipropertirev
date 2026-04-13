@extends('layouts.app')
@section('title', 'Admin - Daftar Properti')

@push('styles')
<style>
.admin-wrap { padding-top: 90px; min-height: 100vh; background: var(--gray-50); }
.admin-header {
    background: white;
    border-bottom: 1px solid var(--gray-100);
    padding: 1.5rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.admin-content { max-width: 1280px; margin: 0 auto; padding: 2rem; }
.admin-table {
    width: 100%;
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 20px rgba(15,34,72,0.06);
    border: 1px solid var(--gray-100);
}
.admin-table table { width: 100%; border-collapse: collapse; }
.admin-table thead { background: var(--blue-900); }
.admin-table thead th {
    padding: 1rem 1.2rem;
    text-align: left;
    color: white;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    font-family: 'Times New Roman', serif;
}
.admin-table tbody tr {
    border-bottom: 1px solid var(--gray-100);
    transition: background 0.2s;
}
.admin-table tbody tr:hover { background: var(--gray-50); }
.admin-table tbody tr:last-child { border-bottom: none; }
.admin-table td {
    padding: 1rem 1.2rem;
    font-size: 0.875rem;
    color: var(--gray-700);
    vertical-align: middle;
    font-family: 'Times New Roman', serif;
}
.table-img {
    width: 60px; height: 44px;
    border-radius: 8px;
    object-fit: cover;
}
.table-title { font-weight: 600; color: var(--gray-900); font-family: 'Times New Roman', serif; }
.table-badge {
    padding: 0.25rem 0.7rem;
    border-radius: 50px;
    font-size: 0.72rem;
    font-weight: 700;
}
.action-btns { display: flex; gap: 0.4rem; }
.action-btn {
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    font-size: 0.78rem;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    font-family: 'Times New Roman', serif;
}
.btn-edit { background: var(--blue-50); color: var(--blue-700); }
.btn-edit:hover { background: var(--blue-100); }
.btn-del { background: #fef2f2; color: #dc2626; }
.btn-del:hover { background: #fee2e2; }
.btn-feat { background: #fffbeb; color: #92400e; }
.btn-feat:hover { background: #fef3c7; }

/* Custom Modal Styles */
.custom-modal-overlay {
    position: fixed; top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px);
    z-index: 9999; display: none; align-items: center; justify-content: center;
    opacity: 0; transition: opacity 0.3s ease;
}
.custom-modal-overlay.show { display: flex; opacity: 1; }
.custom-modal {
    background: white; border-radius: 12px; width: 90%; max-width: 650px;
    max-height: 90vh; display: flex; flex-direction: column;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    transform: translateY(20px); transition: transform 0.3s ease;
    overflow: hidden;
}
.custom-modal form {
    display: flex; flex-direction: column; height: 100%; min-height: 0;
}
.custom-modal-overlay.show .custom-modal { transform: translateY(0); }
.custom-modal-header {
    padding: 1.25rem 1.5rem; border-bottom: 1px solid #f1f5f9;
    display: flex; justify-content: space-between; align-items: center;
    flex-shrink: 0;
}
.custom-modal-title { font-size: 1.15rem; font-weight: 700; color: #1e293b; font-family: 'DM Sans', sans-serif; }
.custom-modal-close { background: none; border: none; font-size: 1.2rem; color: #94a3b8; cursor: pointer; transition: color 0.2s; }
.custom-modal-close:hover { color: #475569; }
.custom-modal-body { padding: 1.5rem; overflow-y: auto; flex-grow: 1; }
.custom-modal-body::-webkit-scrollbar { width: 6px; }
.custom-modal-body::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
.custom-modal-footer {
    padding: 1.25rem 1.5rem; border-top: 1px solid #f1f5f9;
    display: flex; justify-content: flex-end; gap: 0.75rem; background: #fafafa;
    flex-shrink: 0;
}
.cm-form-group { margin-bottom: 1.2rem; text-align: left; }
.cm-form-group label { display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem; font-family: 'DM Sans', sans-serif;}
.cm-form-group label span { color: #ef4444; }
.cm-input { width: 100%; padding: 0.65rem 1rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; color: #0f172a; outline: none; transition: border-color 0.2s; font-family: 'Times New Roman', serif;}
.cm-input:focus { border-color: #205c3c; box-shadow: 0 0 0 3px rgba(32, 92, 60, 0.1); }
.cm-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.cm-btn-cancel { padding: 0.65rem 1.25rem; background: white; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 0.9rem; transition: background 0.2s; font-family: 'DM Sans', sans-serif;}
.cm-btn-cancel:hover { background: #f8fafc; }
.cm-btn-save { padding: 0.65rem 1.25rem; background: #205c3c; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 0.9rem; transition: background 0.2s; box-shadow: 0 2px 10px rgba(32, 92, 60, 0.2); font-family: 'DM Sans', sans-serif;}
.cm-btn-save:hover { background: #16462d; }
.cm-checkbox-group { display: flex; align-items: center; gap: 0.5rem; margin-top: 1rem; margin-bottom: 1rem;}
.cm-checkbox-group input { width: 16px; height: 16px; accent-color: #205c3c; cursor: pointer; }
.cm-checkbox-group label { font-size: 0.9rem; color: #475569; cursor: pointer; padding: 0; margin: 0; font-family: 'DM Sans', sans-serif;}
</style>
@endpush

@section('content')
<div class="admin-wrap">
    <div class="admin-header">
        <div>
            <h1 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--blue-900);">Panel Admin</h1>
            <p style="color:var(--gray-400);font-size:0.85rem;font-family:'Times New Roman',serif;">Kelola semua properti di sini</p>
        </div>
        <button type="button" onclick="openCustomModal('create-modal')" class="btn btn-primary" style="cursor:pointer;border:none;font-family:'Times New Roman',serif;">
            <i class="fas fa-plus"></i> Tambah Properti
        </button>
    </div>

    <div class="admin-content">
        <!-- Stats -->
        <div class="grid-4" style="margin-bottom:2rem;">
            <div style="background:white;border-radius:14px;padding:1.5rem;border:1px solid var(--gray-100);text-align:center;box-shadow:0 2px 15px rgba(15,34,72,0.05);">
                <div style="font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--blue-700);">{{ $properties->total() }}</div>
                <div style="font-size:0.8rem;color:var(--gray-400);font-family:'Times New Roman',serif;">Total Properti</div>
            </div>
            <div style="background:white;border-radius:14px;padding:1.5rem;border:1px solid var(--gray-100);text-align:center;box-shadow:0 2px 15px rgba(15,34,72,0.05);">
                <div style="font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:#059669;">{{ $properties->where('status','dijual')->count() }}</div>
                <div style="font-size:0.8rem;color:var(--gray-400);font-family:'Times New Roman',serif;">Dijual</div>
            </div>
            <div style="background:white;border-radius:14px;padding:1.5rem;border:1px solid var(--gray-100);text-align:center;box-shadow:0 2px 15px rgba(15,34,72,0.05);">
                <div style="font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--blue-500);">{{ $properties->where('status','disewa')->count() }}</div>
                <div style="font-size:0.8rem;color:var(--gray-400);font-family:'Times New Roman',serif;">Disewa</div>
            </div>
            <div style="background:white;border-radius:14px;padding:1.5rem;border:1px solid var(--gray-100);text-align:center;box-shadow:0 2px 15px rgba(15,34,72,0.05);">
                <div style="font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--gold);">{{ $properties->where('is_featured',true)->count() }}</div>
                <div style="font-size:0.8rem;color:var(--gray-400);font-family:'Times New Roman',serif;">Unggulan</div>
            </div>
        </div>

        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Harga</th>
                        <th>Area Lokasi</th>
                        <th>Unggulan</th>
                        <th>Dilihat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                    <tr>
                        <td>
                            <img src="{{ $property->main_image_url }}" class="table-img"
                                 onerror="this.src='https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=100&q=60'"
                                 alt="{{ $property->title }}">
                        </td>
                        <td>
                            <div class="table-title">{{ Str::limit($property->title, 40) }}</div>
                            <div style="font-size:0.75rem;color:var(--gray-400);margin-top:0.2rem;">{{ $property->address }}</div>
                        </td>
                        <td><span class="table-badge" style="background:var(--blue-50);color:var(--blue-700);">{{ ucfirst($property->type) }}</span></td>
                        <td>
                            <span class="table-badge {{ $property->status === 'dijual' ? 'badge-sale' : 'badge-rent' }}"
                                  style="{{ $property->status === 'dijual' ? 'background:#dbeafe;color:#1e40af' : 'background:#d1fae5;color:#065f46' }}">
                                {{ $property->status === 'dijual' ? 'Dijual' : 'Disewa' }}
                            </span>
                        </td>
                        <td style="font-weight:600;color:var(--blue-700);">{{ $property->formatted_price }}</td>
                        <td>{{ $property->city }}</td>
                        <td>
                            <form action="{{ route('admin.properties.toggle-featured', $property) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="action-btn btn-feat">
                                    {{ $property->is_featured ? '⭐ Ya' : '☆ Tidak' }}
                                </button>
                            </form>
                        </td>
                        <td>{{ $property->views }}</td>
                        <td>
                            <div class="action-btns">
                                <button type="button" onclick="openCustomModal('detail-modal-{{ $property->id }}')" class="action-btn" style="background:var(--gray-100);color:var(--gray-600);border:1px solid #e2e8f0;">👁</button>
                                <button type="button" onclick="openCustomModal('edit-modal-{{ $property->id }}')" class="action-btn btn-edit">Edit</button>
                                <form action="{{ route('admin.properties.destroy', $property) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus properti ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn btn-del">Hapus</button>
                                </form>
                            </div>

                            <!-- DETAIL MODAL -->
                            <div id="detail-modal-{{ $property->id }}" class="custom-modal-overlay">
                                <div class="custom-modal">
                                    <div class="custom-modal-header">
                                        <div class="custom-modal-title">Detail Properti</div>
                                        <button type="button" onclick="closeCustomModal('detail-modal-{{ $property->id }}')" class="custom-modal-close">&times;</button>
                                    </div>
                                    <div class="custom-modal-body">
                                        <div style="text-align:center; margin-bottom:1.5rem;">
                                            <img src="{{ $property->main_image_url }}" style="max-height:200px; border-radius:8px; display:inline-block;" alt="{{ $property->title }}">
                                        </div>
                                        <div class="cm-grid-2">
                                            <div class="cm-form-group"><label>Judul Properti</label><div class="cm-input" style="background:#f8fafc;">{{ $property->title }}</div></div>
                                            <div class="cm-form-group"><label>Tipe</label><div class="cm-input" style="background:#f8fafc; text-transform:capitalize;">{{ $property->type }} - {{ $property->status }}</div></div>
                                            <div class="cm-form-group"><label>Harga</label><div class="cm-input" style="background:#f8fafc;">{{ $property->formatted_price }} {{ $property->price_period ? '/ '.$property->price_period : '' }}</div></div>
                                            <div class="cm-form-group"><label>Area Lokasi</label><div class="cm-input" style="background:#f8fafc;">{{ $property->city }}, {{ $property->province }}</div></div>
                                        </div>
                                        <div class="cm-form-group">
                                            <label>Alamat Lengkap</label>
                                            <div class="cm-input" style="background:#f8fafc; min-height:60px;">{{ $property->address }}</div>
                                        </div>
                                        <div class="cm-grid-2">
                                            <div class="cm-form-group"><label>Spesifikasi Kamar</label><div class="cm-input" style="background:#f8fafc;">Beds: {{ $property->bedrooms ?? '-' }} | Baths: {{ $property->bathrooms ?? '-' }}</div></div>
                                            <div class="cm-form-group"><label>Luas</label><div class="cm-input" style="background:#f8fafc;">B: {{ $property->building_area ?? '-' }}m² | T: {{ $property->land_area ?? '-' }}m²</div></div>
                                        </div>
                                        <div class="cm-form-group">
                                            <label>Deskripsi</label>
                                            <div class="cm-input" style="background:#f8fafc; min-height:80px; white-space:pre-wrap;">{{ $property->description }}</div>
                                        </div>
                                    </div>
                                    <div class="custom-modal-footer">
                                        <button type="button" onclick="closeCustomModal('detail-modal-{{ $property->id }}')" class="cm-btn-cancel" style="margin-right:0;">Tutup</button>
                                    </div>
                                </div>
                            </div>

                            <!-- EDIT MODAL -->
                            <div id="edit-modal-{{ $property->id }}" class="custom-modal-overlay">
                                <div class="custom-modal">
                                    <form action="{{ route('admin.properties.update', $property) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="custom-modal-header">
                                            <div class="custom-modal-title">Edit Properti</div>
                                            <button type="button" onclick="closeCustomModal('edit-modal-{{ $property->id }}')" class="custom-modal-close">&times;</button>
                                        </div>
                                        <div class="custom-modal-body">
                                            <div class="cm-grid-2">
                                                <div class="cm-form-group" style="grid-column: 1 / -1;">
                                                    <label>Judul Properti <span>*</span></label>
                                                    <input type="text" name="title" value="{{ $property->title }}" class="cm-input" required>
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>Tipe <span>*</span></label>
                                                    <select name="type" class="cm-input" required>
                                                        @foreach(['rumah'=>'Rumah','apartemen'=>'Apartemen','tanah'=>'Tanah','ruko'=>'Ruko','villa'=>'Villa','kost'=>'Kost'] as $val => $label)
                                                        <option value="{{ $val }}" {{ $property->type === $val ? 'selected' : '' }}>{{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>Status <span>*</span></label>
                                                    <select name="status" class="cm-input" required>
                                                        <option value="dijual" {{ $property->status === 'dijual' ? 'selected' : '' }}>Dijual</option>
                                                        <option value="disewa" {{ $property->status === 'disewa' ? 'selected' : '' }}>Disewa</option>
                                                    </select>
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>Harga (Rp) <span>*</span></label>
                                                    <input type="number" name="price" value="{{ $property->price }}" class="cm-input" required>
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>Alamat <span>*</span></label>
                                                    <input type="text" name="address" value="{{ $property->address }}" class="cm-input" required>
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>Area (contoh: Area Kampus) <span>*</span></label>
                                                    <input type="text" name="city" value="{{ $property->city }}" class="cm-input" required>
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>Provinsi <span>*</span></label>
                                                    <input type="text" name="province" value="{{ $property->province }}" class="cm-input" required>
                                                </div>
                                                <div class="cm-form-group" style="grid-column: 1 / -1;">
                                                    <label>Deskripsi <span>*</span></label>
                                                    <textarea name="description" class="cm-input" style="min-height:90px;" required>{{ $property->description }}</textarea>
                                                </div>
                                            </div>
                                            
                                            <h4 style="margin:1rem 0 0.5rem 0; font-family:'DM Sans', sans-serif; font-size:0.95rem; color:#1e293b;">Opsi Tambahan</h4>
                                            <div class="cm-grid-2">
                                                <div class="cm-form-group">
                                                    <label>Kamar Tidur</label>
                                                    <input type="number" name="bedrooms" value="{{ $property->bedrooms }}" class="cm-input" min="0">
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>Kamar Mandi</label>
                                                    <input type="number" name="bathrooms" value="{{ $property->bathrooms }}" class="cm-input" min="0">
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>Luas Bangunan (m²)</label>
                                                    <input type="number" name="building_area" value="{{ $property->building_area }}" class="cm-input" step="0.5">
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>Luas Tanah (m²)</label>
                                                    <input type="number" name="land_area" value="{{ $property->land_area }}" class="cm-input" step="0.5">
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>Nama Kontak</label>
                                                    <input type="text" name="contact_name" value="{{ $property->contact_name }}" class="cm-input">
                                                </div>
                                                <div class="cm-form-group">
                                                    <label>WhatsApp</label>
                                                    <input type="text" name="whatsapp" value="{{ $property->whatsapp }}" class="cm-input">
                                                </div>
                                                <div class="cm-form-group" style="grid-column: 1 / -1;">
                                                    <label>Foto Properti (kosongkan jika tidak diubah)</label>
                                                    <input type="file" name="images[]" multiple accept="image/*" class="cm-input">
                                                </div>
                                            </div>

                                            <div class="cm-checkbox-group" style="margin-top:0;">
                                                <input type="checkbox" name="is_featured" id="feat-{{$property->id}}" value="1" {{ $property->is_featured ? 'checked' : '' }}>
                                                <label for="feat-{{$property->id}}">Properti Unggulan</label>
                                            </div>
                                            <div class="cm-checkbox-group">
                                                <input type="checkbox" name="is_active" id="act-{{$property->id}}" value="1" {{ $property->is_active ? 'checked' : '' }}>
                                                <label for="act-{{$property->id}}">Properti Aktif</label>
                                            </div>
                                            <input type="hidden" name="is_furnished" value="{{ $property->is_furnished ? '1' : '0' }}">
                                        </div>
                                        <div class="custom-modal-footer">
                                            <button type="button" onclick="closeCustomModal('edit-modal-{{ $property->id }}')" class="cm-btn-cancel">Batal</button>
                                            <button type="submit" class="cm-btn-save">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" style="text-align:center;padding:3rem;color:var(--gray-400);font-family:'Times New Roman',serif;">Belum ada properti. <a href="{{ route('admin.properties.create') }}" style="color:var(--blue-600);">Tambahkan sekarang</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($properties->hasPages())
        <div class="pagination-wrapper" style="margin-top:2rem;">
            {{ $properties->links() }}
        </div>
        @endif
    </div>
</div>

<!-- CREATE MODAL -->
<div id="create-modal" class="custom-modal-overlay">
    <div class="custom-modal">
        <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="custom-modal-header">
                <div class="custom-modal-title">Tambah Properti Baru</div>
                <button type="button" onclick="closeCustomModal('create-modal')" class="custom-modal-close">&times;</button>
            </div>
            <div class="custom-modal-body">
                <div class="cm-grid-2">
                    <div class="cm-form-group" style="grid-column: 1 / -1;">
                        <label>Judul Properti <span>*</span></label>
                        <input type="text" name="title" class="cm-input" required>
                    </div>
                    <div class="cm-form-group">
                        <label>Tipe <span>*</span></label>
                        <select name="type" class="cm-input" required>
                            <option value="">-- Pilih Tipe --</option>
                            @foreach(['rumah'=>'Rumah','apartemen'=>'Apartemen','tanah'=>'Tanah','ruko'=>'Ruko','villa'=>'Villa','kost'=>'Kost'] as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cm-form-group">
                        <label>Status <span>*</span></label>
                        <select name="status" class="cm-input" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="dijual">Dijual</option>
                            <option value="disewa">Disewa</option>
                        </select>
                    </div>
                    <div class="cm-form-group">
                        <label>Harga (Rp) <span>*</span></label>
                        <input type="number" name="price" class="cm-input" required>
                    </div>
                    <div class="cm-form-group">
                        <label>Alamat <span>*</span></label>
                        <input type="text" name="address" class="cm-input" required>
                    </div>
                    <div class="cm-form-group">
                        <label>Area (contoh: Area Kampus) <span>*</span></label>
                        <input type="text" name="city" class="cm-input" required>
                    </div>
                    <div class="cm-form-group">
                        <label>Provinsi <span>*</span></label>
                        <input type="text" name="province" class="cm-input" required>
                    </div>
                    <div class="cm-form-group" style="grid-column: 1 / -1;">
                        <label>Deskripsi <span>*</span></label>
                        <textarea name="description" class="cm-input" style="min-height:90px;" required></textarea>
                    </div>
                </div>
                
                <h4 style="margin:1rem 0 0.5rem 0; font-family:'DM Sans', sans-serif; font-size:0.95rem; color:#1e293b;">Opsi Tambahan</h4>
                <div class="cm-grid-2">
                    <div class="cm-form-group">
                        <label>Kamar Tidur</label>
                        <input type="number" name="bedrooms" class="cm-input" min="0">
                    </div>
                    <div class="cm-form-group">
                        <label>Kamar Mandi</label>
                        <input type="number" name="bathrooms" class="cm-input" min="0">
                    </div>
                    <div class="cm-form-group">
                        <label>Luas Bangunan (m²)</label>
                        <input type="number" name="building_area" class="cm-input" step="0.5">
                    </div>
                    <div class="cm-form-group">
                        <label>Luas Tanah (m²)</label>
                        <input type="number" name="land_area" class="cm-input" step="0.5">
                    </div>
                    <div class="cm-form-group">
                        <label>Nama Kontak</label>
                        <input type="text" name="contact_name" class="cm-input">
                    </div>
                    <div class="cm-form-group">
                        <label>WhatsApp</label>
                        <input type="text" name="whatsapp" class="cm-input">
                    </div>
                    <div class="cm-form-group" style="grid-column: 1 / -1;">
                        <label>Foto Properti (opsional)</label>
                        <input type="file" name="images[]" multiple accept="image/*" class="cm-input">
                    </div>
                </div>

                <div class="cm-checkbox-group" style="margin-top:0;">
                    <input type="checkbox" name="is_featured" id="feat-create" value="1">
                    <label for="feat-create">Properti Unggulan</label>
                </div>
                <div class="cm-checkbox-group">
                    <input type="checkbox" name="is_active" id="act-create" value="1" checked>
                    <label for="act-create">Properti Aktif</label>
                </div>
                <input type="hidden" name="is_furnished" value="0">
            </div>
            <div class="custom-modal-footer">
                <button type="button" onclick="closeCustomModal('create-modal')" class="cm-btn-cancel">Batal</button>
                <button type="submit" class="cm-btn-save">Simpan Properti</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openCustomModal(id) {
    const el = document.getElementById(id);
    if(el) {
        el.style.display = 'flex';
        void el.offsetWidth; // Trigger reflow for animation
        el.classList.add('show');
        document.body.style.overflow = 'hidden'; // Prevent background scroll
    }
}
function closeCustomModal(id) {
    const el = document.getElementById(id);
    if(el) {
        el.classList.remove('show');
        setTimeout(() => {
            el.style.display = 'none';
            document.body.style.overflow = '';
        }, 300); // Matches CSS transition duration
    }
}
</script>
@endpush
