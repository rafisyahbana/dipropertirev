@extends('layouts.app')

@section('title', $property->title . ' - DiProperti')
@section('description', Str::limit($property->description, 160))

@push('styles')
<style>
.detail-header {
    background: linear-gradient(135deg, var(--blue-900), var(--blue-700));
    padding: 7rem 2rem 2rem;
}
.breadcrumb {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255,255,255,0.65);
    font-size: 0.85rem;
    max-width: 1280px;
    margin: 0 auto 1.5rem;
    font-family: 'Times New Roman', serif;
}
.breadcrumb a { color: rgba(255,255,255,0.65); text-decoration: none; }
.breadcrumb a:hover { color: white; }
.breadcrumb span { color: rgba(255,255,255,0.4); }

.detail-layout {
    max-width: 1280px;
    margin: 0 auto;
    padding: 3rem 2rem;
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 2.5rem;
}

/* IMAGE GALLERY */
.gallery-main {
    border-radius: 18px;
    overflow: hidden;
    height: 420px;
    background: var(--gray-100);
    position: relative;
    cursor: zoom-in;
}
.gallery-main img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.gallery-main:hover img { transform: scale(1.02); }

.gallery-thumbs {
    display: flex;
    gap: 0.8rem;
    margin-top: 0.8rem;
    overflow-x: auto;
    padding-bottom: 0.3rem;
}
.gallery-thumb {
    width: 90px;
    height: 68px;
    border-radius: 10px;
    overflow: hidden;
    flex-shrink: 0;
    cursor: pointer;
    border: 2.5px solid transparent;
    transition: border-color 0.2s;
}
.gallery-thumb.active { border-color: var(--blue-500); }
.gallery-thumb img { width: 100%; height: 100%; object-fit: cover; }

/* DETAIL INFO */
.detail-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.5rem, 3vw, 2rem);
    font-weight: 700;
    color: var(--blue-900);
    margin-bottom: 0.8rem;
    line-height: 1.3;
}
.detail-price {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--blue-700);
    margin-bottom: 1.5rem;
}

.detail-badges {
    display: flex;
    gap: 0.6rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}

.detail-specs {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin: 2rem 0;
}
.spec-card {
    background: var(--gray-50);
    border: 1px solid var(--gray-100);
    border-radius: 14px;
    padding: 1.2rem;
    text-align: center;
}
.spec-card-icon { font-size: 1.3rem; color: var(--blue-500); margin-bottom: 0.5rem; }
.spec-card-val {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--gray-900);
}
.spec-card-label {
    font-size: 0.75rem;
    color: var(--gray-400);
    margin-top: 0.2rem;
    font-family: 'Times New Roman', serif;
}

.detail-section {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid var(--gray-100);
}
.detail-section-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.15rem;
    font-weight: 600;
    color: var(--blue-900);
    margin-bottom: 1.2rem;
}
.description-text {
    font-size: 0.95rem;
    color: var(--gray-700);
    line-height: 1.85;
    font-family: 'Times New Roman', serif;
    white-space: pre-line;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.8rem;
}
.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.7rem;
    background: var(--gray-50);
    border-radius: 10px;
    font-size: 0.875rem;
}
.info-row .label { color: var(--gray-500); font-family: 'Times New Roman', serif; }
.info-row .value { font-weight: 600; color: var(--gray-900); font-family: 'Times New Roman', serif; }

/* SIDEBAR */
.contact-card {
    background: white;
    border-radius: 18px;
    padding: 1.8rem;
    border: 1px solid var(--gray-100);
    box-shadow: 0 4px 30px rgba(15,34,72,0.08);
    position: sticky;
    top: 90px;
}
.contact-price-label {
    font-size: 0.78rem;
    color: var(--gray-400);
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 0.3rem;
    font-family: 'Times New Roman', serif;
}
.contact-price {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--blue-700);
    margin-bottom: 0.3rem;
}
.contact-name-section {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 1rem;
    background: var(--gray-50);
    border-radius: 12px;
    margin: 1.2rem 0;
}
.contact-avatar {
    width: 44px; height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--blue-600), var(--blue-400));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.contact-info small {
    display: block;
    font-size: 0.73rem;
    color: var(--gray-400);
    font-family: 'Times New Roman', serif;
}
.contact-info strong {
    font-family: 'Times New Roman', serif;
    font-size: 0.9rem;
    color: var(--gray-900);
}

.contact-divider {
    height: 1px;
    background: var(--gray-100);
    margin: 1.2rem 0;
}

.wa-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #25d366, #128c7e);
    color: white;
    text-decoration: none;
    border-radius: 14px;
    font-weight: 700;
    font-size: 1rem;
    font-family: 'Times New Roman', serif;
    box-shadow: 0 4px 20px rgba(37,211,102,0.35);
    transition: all 0.3s;
}
.wa-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(37,211,102,0.5);
}
.wa-button i { font-size: 1.2rem; }

.wa-note {
    text-align: center;
    font-size: 0.75rem;
    color: var(--gray-400);
    margin-top: 0.8rem;
    font-family: 'Times New Roman', serif;
}

.share-buttons {
    display: flex;
    gap: 0.6rem;
    margin-top: 1rem;
}
.share-btn {
    flex: 1;
    padding: 0.6rem;
    border: 1px solid var(--gray-200);
    border-radius: 10px;
    font-size: 0.8rem;
    color: var(--gray-600);
    background: white;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    transition: all 0.2s;
    font-family: 'Times New Roman', serif;
}
.share-btn:hover { background: var(--gray-50); }

/* RELATED */
.related-section {
    max-width: 1280px;
    margin: 0 auto;
    padding: 2rem 2rem 5rem;
}

/* Lightbox */
.lightbox {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.92);
    z-index: 9998;
    align-items: center;
    justify-content: center;
}
.lightbox.open { display: flex; }
.lightbox img { max-width: 90vw; max-height: 90vh; border-radius: 8px; }
.lightbox-close {
    position: fixed;
    top: 1.5rem; right: 1.5rem;
    width: 44px; height: 44px;
    background: rgba(255,255,255,0.15);
    border: none;
    border-radius: 50%;
    color: white;
    font-size: 1.3rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

@media (max-width: 900px) {
    .detail-layout { grid-template-columns: 1fr; }
    .detail-specs { grid-template-columns: repeat(2, 1fr); }
    .info-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

<!-- Breadcrumb -->
<div class="detail-header">
    <div class="breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span>›</span>
        <a href="{{ route('properties.index') }}">Properti</a>
        <span>›</span>
        <span style="color:rgba(255,255,255,0.9);">{{ $property->title }}</span>
    </div>
</div>

<div class="detail-layout">
    <!-- LEFT CONTENT -->
    <div>
        <!-- Gallery -->
        <div data-aos="fade-up">
            <div class="gallery-main" id="galleryMain" onclick="openLightbox(currentImg)">
                <img id="mainImg"
                     src="{{ $property->main_image_url }}"
                     alt="{{ $property->title }}"
                     onerror="this.src='https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&q=80'">
            </div>

            @php $allImages = $property->images ?? []; @endphp
            @if(count($allImages) > 1)
            <div class="gallery-thumbs">
                @foreach($allImages as $i => $img)
                <div class="gallery-thumb {{ $i === 0 ? 'active' : '' }}"
                     onclick="switchImg('{{ asset('storage/properties/'.$img) }}', this)">
                    <img src="{{ asset('storage/properties/'.$img) }}" alt="Foto {{ $i+1 }}"
                         onerror="this.src='https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=200&q=60'">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Title & Badges -->
        <div style="margin-top:2rem;" data-aos="fade-up" data-aos-delay="100">
            <div class="detail-badges">
                <span class="tag {{ $property->status === 'dijual' ? 'tag-blue' : 'tag-green' }}">
                    <i class="fas fa-tag"></i> {{ $property->status === 'dijual' ? 'Dijual' : 'Disewa' }}
                </span>
                <span class="tag tag-blue"><i class="fas fa-home"></i> {{ ucfirst($property->type) }}</span>
                @if($property->is_featured)
                <span class="tag tag-gold"><i class="fas fa-crown"></i> Unggulan</span>
                @endif
                @if($property->certificate)
                <span class="tag" style="background:var(--gray-100);color:var(--gray-700);">
                    <i class="fas fa-certificate"></i> {{ $property->certificate }}
                </span>
                @endif
            </div>

            <h1 class="detail-title">{{ $property->title }}</h1>

            <div style="display:flex;align-items:center;gap:0.5rem;color:var(--gray-500);margin-bottom:1.5rem;font-family:'Times New Roman',serif;">
                <i class="fas fa-map-marker-alt" style="color:var(--blue-400);"></i>
                {{ $property->address }}{{ $property->city ? ', '.$property->city : '' }}{{ $property->province ? ', '.$property->province : '' }}
            </div>

            <div class="detail-price">
                {{ $property->formatted_price }}
                @if($property->price_period)
                <span style="font-size:1rem;font-weight:400;color:var(--gray-400);">/{{ $property->price_period }}</span>
                @endif
            </div>
        </div>

        <!-- Specs -->
        @if($property->bedrooms || $property->bathrooms || $property->building_area || $property->land_area)
        <div class="detail-specs" data-aos="fade-up" data-aos-delay="150">
            @if($property->bedrooms)
            <div class="spec-card">
                <div class="spec-card-icon"><i class="fas fa-bed"></i></div>
                <div class="spec-card-val">{{ $property->bedrooms }}</div>
                <div class="spec-card-label">Kamar Tidur</div>
            </div>
            @endif
            @if($property->bathrooms)
            <div class="spec-card">
                <div class="spec-card-icon"><i class="fas fa-bath"></i></div>
                <div class="spec-card-val">{{ $property->bathrooms }}</div>
                <div class="spec-card-label">Kamar Mandi</div>
            </div>
            @endif
            @if($property->building_area)
            <div class="spec-card">
                <div class="spec-card-icon"><i class="fas fa-vector-square"></i></div>
                <div class="spec-card-val">{{ number_format($property->building_area, 0) }} m²</div>
                <div class="spec-card-label">Luas Bangunan</div>
            </div>
            @endif
            @if($property->land_area)
            <div class="spec-card">
                <div class="spec-card-icon"><i class="fas fa-expand-arrows-alt"></i></div>
                <div class="spec-card-val">{{ number_format($property->land_area, 0) }} m²</div>
                <div class="spec-card-label">Luas Tanah</div>
            </div>
            @endif
        </div>
        @endif

        <!-- Description -->
        <div class="detail-section" data-aos="fade-up">
            <h2 class="detail-section-title">Deskripsi Properti</h2>
            <p class="description-text">{{ $property->description }}</p>
        </div>

        <!-- Property Details Table -->
        <div class="detail-section" data-aos="fade-up">
            <h2 class="detail-section-title">Detail Properti</h2>
            <div class="info-grid">
                @if($property->type)
                <div class="info-row"><span class="label">Tipe</span><span class="value">{{ ucfirst($property->type) }}</span></div>
                @endif
                @if($property->condition)
                <div class="info-row"><span class="label">Kondisi</span><span class="value">{{ $property->condition }}</span></div>
                @endif
                @if($property->floors)
                <div class="info-row"><span class="label">Lantai</span><span class="value">{{ $property->floors }}</span></div>
                @endif
                @if($property->facing)
                <div class="info-row"><span class="label">Menghadap</span><span class="value">{{ $property->facing }}</span></div>
                @endif
                @if($property->certificate)
                <div class="info-row"><span class="label">Sertifikat</span><span class="value">{{ $property->certificate }}</span></div>
                @endif
                <div class="info-row"><span class="label">Furnitur</span><span class="value">{{ $property->is_furnished ? 'Furnished' : 'Unfurnished' }}</span></div>
                @if($property->garage)
                <div class="info-row"><span class="label">Garasi</span><span class="value">{{ $property->garage }}</span></div>
                @endif
                <div class="info-row"><span class="label">Dilihat</span><span class="value">{{ $property->views }} kali</span></div>
                <div class="info-row"><span class="label">Diposting</span><span class="value">{{ $property->created_at->diffForHumans() }}</span></div>
            </div>
        </div>
    </div>

    <!-- RIGHT SIDEBAR -->
    <div data-aos="fade-left">
        <div class="contact-card">
            <div class="contact-price-label">Harga</div>
            <div class="contact-price">{{ $property->formatted_price }}</div>
            @if($property->price_period)
            <div style="font-size:0.82rem;color:var(--gray-400);margin-bottom:0.5rem;font-family:'Times New Roman',serif;">per {{ $property->price_period }}</div>
            @endif

            @if($property->contact_name || $property->whatsapp)
            <div class="contact-name-section">
                <div class="contact-avatar">
                    {{ strtoupper(substr($property->contact_name ?? 'P', 0, 1)) }}
                </div>
                <div class="contact-info">
                    <small>Pemilik Properti</small>
                    <strong>{{ $property->contact_name ?? 'Pemilik' }}</strong>
                </div>
            </div>
            @endif

            @if($property->whatsapp)
            <a href="{{ $property->whatsapp_link }}" target="_blank" class="wa-button">
                <i class="fab fa-whatsapp"></i>
                Hubungi via WhatsApp
            </a>
            <p class="wa-note">Langsung terhubung dengan pemilik, tanpa perantara</p>
            @endif

            <div class="contact-divider"></div>

            <div style="font-size:0.8rem;color:var(--gray-500);font-family:'Times New Roman',serif;margin-bottom:0.8rem;">Bagikan:</div>
            <div class="share-buttons">
                <a href="https://wa.me/?text={{ urlencode($property->title.' - '.url()->current()) }}"
                   target="_blank" class="share-btn">
                    <i class="fab fa-whatsapp"></i> WA
                </a>
                <button onclick="copyLink()" class="share-btn" id="copyBtn">
                    <i class="fas fa-link"></i> Salin
                </button>
            </div>

            <div class="contact-divider"></div>

            <div style="display:flex;align-items:center;gap:0.5rem;font-size:0.8rem;color:var(--gray-400);font-family:'Times New Roman',serif;">
                <i class="fas fa-eye" style="color:var(--blue-300);"></i>
                {{ $property->views }} orang telah melihat properti ini
            </div>
        </div>

        <!-- Location Card -->
        <div style="background:white;border-radius:18px;padding:1.5rem;border:1px solid var(--gray-100);box-shadow:0 2px 20px rgba(15,34,72,0.06);margin-top:1.2rem;">
            <h3 style="font-family:'Playfair Display',serif;font-size:0.95rem;color:var(--blue-900);margin-bottom:1rem;">
                <i class="fas fa-map-marker-alt" style="color:var(--blue-500);margin-right:0.4rem;"></i>Lokasi
            </h3>
            <p style="font-size:0.875rem;color:var(--gray-600);line-height:1.6;font-family:'Times New Roman',serif;">
                {{ $property->address }}<br>
                @if($property->district){{ $property->district }}, @endif
                {{ $property->city }}{{ $property->province ? ', '.$property->province : '' }}
            </p>
            <a href="https://maps.google.com/?q={{ urlencode($property->address.', '.$property->city) }}"
               target="_blank"
               style="display:flex;align-items:center;gap:0.4rem;margin-top:0.8rem;color:var(--blue-500);font-size:0.82rem;text-decoration:none;font-family:'Times New Roman',serif;">
                <i class="fas fa-external-link-alt"></i> Lihat di Google Maps
            </a>
        </div>
    </div>
</div>

<!-- Related Properties -->
@if($related->count() > 0)
<div class="related-section">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--blue-900);margin-bottom:2rem;" data-aos="fade-up">
        Properti Serupa
    </h2>
    <div class="grid-4">
        @foreach($related as $i => $rel)
        <div data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
            @include('partials.property-card', ['property' => $rel])
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- Lightbox -->
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()"><i class="fas fa-times"></i></button>
    <img id="lightboxImg" src="" alt="Foto Properti">
</div>

@endsection

@push('scripts')
<script>
let currentImg = '{{ $property->main_image_url }}';

function switchImg(src, el) {
    document.getElementById('mainImg').src = src;
    currentImg = src;
    document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}

function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow = '';
}

function copyLink() {
    navigator.clipboard.writeText(window.location.href);
    const btn = document.getElementById('copyBtn');
    btn.innerHTML = '<i class="fas fa-check"></i> Disalin!';
    setTimeout(() => { btn.innerHTML = '<i class="fas fa-link"></i> Salin'; }, 2000);
}
</script>
@endpush
