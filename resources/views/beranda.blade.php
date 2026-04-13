@extends('layouts.app')

@section('title', 'DiProperti - Temukan Properti Impian Anda')

@push('styles')
<style>
/* ===== HERO ===== */
.hero {
    min-height: 85vh; /* slightly shorter than 100vh */
    background: linear-gradient(135deg, #eef2ff 0%, #c7d2fe 100%);
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 0 2rem;
    overflow: hidden;
    text-align: center;
}

.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('https://images.unsplash.com/photo-1542361345-89e58247f2d5?q=80&w=2070&auto=format&fit=crop') no-repeat center bottom / cover;
    opacity: 0.1;
    mix-blend-mode: multiply;
}

.hero-inner {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: 0 auto;
    padding-top: 4rem;
    padding-bottom: 8rem; /* space for absolute search bar */
}

/* cutout images left and right */
.hero-img-left, .hero-img-right {
    position: absolute;
    bottom: 0;
    z-index: 1;
    height: 60%;
    max-height: 400px;
    object-fit: contain;
    pointer-events: none;
}
.hero-img-left { left: 5%; }
.hero-img-right { right: 5%; }

.hero-title {
    font-family: 'DM Sans', sans-serif;
    font-size: clamp(2.5rem, 5vw, 3.5rem);
    font-weight: 700;
    color: var(--blue-900);
    line-height: 1.15;
    margin-bottom: 0.8rem;
    letter-spacing: -0.03em;
}

.hero-subtitle {
    font-family: 'DM Sans', sans-serif;
    font-size: 1.1rem;
    color: var(--blue-800);
    opacity: 0.8;
    margin-bottom: 2rem;
}

/* ===== SEARCH BAR ===== */
.search-container {
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translate(-50%, 50%);
    z-index: 10;
    width: 100%;
    max-width: 900px;
    padding: 0 1rem;
}

.search-tabs {
    display: inline-flex;
    background: white;
    border-radius: 30px 30px 0 0;
    padding: 0.5rem 1rem 0 1rem;
    margin-left: 2rem; /* offset from left */
    position: relative;
    z-index: 1;
}

.search-tab {
    padding: 0.8rem 1.8rem;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    border: none;
    background: transparent;
    color: var(--gray-500);
    transition: all 0.25s;
    font-family: 'DM Sans', sans-serif;
    border-radius: 30px 30px 0 0;
}

.search-tab.active {
    color: white;
    background: var(--blue-900);
}

.search-bar-box {
    background: white;
    border-radius: 24px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    padding: 1rem;
    display: flex;
    gap: 1rem;
    align-items: center;
    position: relative;
    z-index: 2;
}

.search-field {
    flex: 1;
    display: flex;
    flex-direction: column;
    padding: 0.5rem 1rem;
    border-right: 1px solid var(--gray-200);
}

.search-field:last-of-type {
    border-right: none;
}

.search-field label {
    font-size: 0.8rem;
    font-weight: 500;
    color: var(--gray-500);
    margin-bottom: 0.2rem;
    font-family: 'DM Sans', sans-serif;
}

.search-field select, .search-field input {
    border: none;
    outline: none;
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    font-weight: 500;
    color: var(--gray-900);
    width: 100%;
    background: transparent;
    padding: 0;
}

.search-field input::placeholder {
    color: var(--gray-400);
    font-weight: 400;
}

.btn-search {
    background: var(--blue-900);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 1rem 2rem;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: all 0.2s;
    white-space: nowrap;
}

.btn-search:hover {
    background: #1e293b;
}

/* ===== BANNER ===== */
.promo-banner {
    max-width: 1100px;
    margin: 8rem auto 4rem; /* margin top for search bar overlap */
    padding: 0 1rem;
    border-radius: 20px;
    overflow: hidden;
}

.promo-banner img {
    width: 100%;
    border-radius: 16px;
    display: block;
    object-fit: cover;
    max-height: 200px;
}

/* ===== TYPE ICONS LIST ===== */
.type-icons-list {
    display: flex;
    justify-content: center;
    gap: 3rem;
    max-width: 1000px;
    margin: 0 auto 5rem;
    flex-wrap: wrap;
}

.type-icon-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: var(--gray-900);
    gap: 0.8rem;
    transition: all 0.3s;
}

.type-icon-item:hover {
    transform: translateY(-5px);
    color: var(--blue-600);
}

.type-icon-item .icon-box {
    width: 50px; height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
}

.type-icon-item .icon-label {
    font-size: 0.85rem;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
}

@media (max-width: 768px) {
    .search-container { position: static; transform: none; margin-top: -3rem; }
    .search-bar-box { flex-direction: column; align-items: stretch; }
    .search-field { border-right: none; border-bottom: 1px solid var(--gray-200); padding: 0.8rem 0; }
    .promo-banner { margin-top: 3rem; }
    .type-icons-list { gap: 1.5rem; justify-content: space-around; }
    .hero-img-left, .hero-img-right { display: none; }
}
</style>
@endpush

@section('content')

<!-- HERO -->
<!-- HERO -->
<section class="hero">
    <!-- Menggunakan placeholder freepik family untuk hero left/right -->
    <img src="https://cdni.iconscout.com/illustration/premium/thumb/happy-family-4815185-4017366.png" class="hero-img-left" data-aos="fade-right" data-aos-delay="200" alt="Family">
    <img src="https://cdni.iconscout.com/illustration/premium/thumb/real-estate-agent-holding-house-model-4439002-3726888.png" class="hero-img-right" data-aos="fade-left" data-aos-delay="200" alt="Agent">

    <div class="hero-inner" data-aos="fade-up">
        <h1 class="hero-title">#JadiSahabatProperti</h1>
        <p class="hero-subtitle">Semua yang Anda butuhkan untuk properti ada di DiProperti</p>

        <form action="{{ route('properties.index') }}" method="GET" class="search-container">
            <div class="search-tabs">
                <button type="button" class="search-tab active" onclick="setStatus('')">Semua</button>
                <button type="button" class="search-tab" onclick="setStatus('dijual')">Dijual</button>
                <button type="button" class="search-tab" onclick="setStatus('disewa')">Disewa</button>
            </div>
            <input type="hidden" name="status" id="statusInput" value="">
            
            <div class="search-bar-box">
                <div class="search-field" style="max-width: 200px;">
                    <label>Kategori</label>
                    <select name="type">
                        <option value="">Pilih Kategori</option>
                        <option value="rumah">Rumah</option>
                        <option value="apartemen">Apartemen</option>
                        <option value="tanah">Tanah</option>
                        <option value="ruko">Ruko</option>
                        <option value="villa">Villa</option>
                        <option value="kost">Kost</option>
                    </select>
                </div>
                <div class="search-field">
                    <label>Cari</label>
                    <input type="text" name="search" placeholder="Lokasi, area atau nama properti" value="{{ request('search') }}">
                </div>
                <button type="submit" class="btn-search">Cari Properti</button>
            </div>
        </form>
    </div>
</section>

<!-- PROMO BANNER -->
<section class="promo-banner" data-aos="fade-up">
    <!-- Gambar placeholder yang menyerupai banner biru gelap seperti desain -->
    <a href="{{ route('admin.properties.create') }}">
        <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=2000&auto=format&fit=crop" style="filter: brightness(0.7) hue-rotate(200deg);" alt="Pasang Iklan Gratis">
        <div style="position: absolute; left: 5rem; top: 50%; transform: translateY(-50%); color: white;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" style="margin-bottom:0.5rem;"><path d="M3 9.5L12 4l9 5.5v10.5H3V9.5z" stroke="white" stroke-width="2" stroke-linejoin="round"/><path d="M9 20V12h6v8" stroke="white" stroke-width="2" stroke-linejoin="round"/></svg>
            <h2 style="font-family:'DM Sans', sans-serif; font-size: 2.2rem; margin-bottom: 0.2rem;">Listing Gratis</h2>
            <h2 style="font-family:'DM Sans', sans-serif; font-size: 2.2rem; margin-bottom: 0.8rem;">di DiProperti!</h2>
            <p style="font-family:'DM Sans', sans-serif; font-size: 0.95rem;">Hanya dua langkah, iklan langsung aktif</p>
            <div style="margin-top: 1rem; display:inline-block; background:white; color:var(--blue-900); padding: 0.6rem 1.5rem; border-radius:8px; font-weight:600; font-family:'DM Sans', sans-serif;">Mulai Sekarang</div>
        </div>
    </a>
</section>

<!-- TYPE ICONS LIST -->
<section class="type-icons-list" data-aos="fade-up">
    <a href="{{ route('properties.index', ['status'=>'baru']) }}" class="type-icon-item">
        <div class="icon-box"><i class="fas fa-home"></i></div>
        <div class="icon-label">Proyek Baru</div>
    </a>
    <a href="{{ route('properties.index', ['type'=>'rumah', 'status'=>'dijual']) }}" class="type-icon-item">
        <div class="icon-box"><i class="fas fa-couch"></i></div>
        <div class="icon-label">Beli Rumah</div>
    </a>
    <a href="{{ route('properties.index', ['type'=>'apartemen', 'status'=>'dijual']) }}" class="type-icon-item">
        <div class="icon-box"><i class="fas fa-building"></i></div>
        <div class="icon-label">Beli Apartemen</div>
    </a>
    <a href="{{ route('properties.index', ['type'=>'ruko', 'status'=>'dijual']) }}" class="type-icon-item">
        <div class="icon-box"><i class="fas fa-store"></i></div>
        <div class="icon-label">Beli Ruko</div>
    </a>
    <a href="{{ route('properties.index', ['type'=>'tanah', 'status'=>'dijual']) }}" class="type-icon-item">
        <div class="icon-box"><i class="fas fa-leaf"></i></div>
        <div class="icon-label">Beli Tanah</div>
    </a>
    <a href="{{ route('properties.index', ['type'=>'rumah', 'status'=>'disewa']) }}" class="type-icon-item">
        <div class="icon-box"><i class="fas fa-home"></i></div>
        <div class="icon-label">Sewa Rumah</div>
    </a>
    <a href="{{ route('properties.index', ['type'=>'apartemen', 'status'=>'disewa']) }}" class="type-icon-item">
        <div class="icon-box"><i class="fas fa-building"></i></div>
        <div class="icon-label">Sewa Apartemen</div>
    </a>
    <a href="{{ route('properties.index', ['type'=>'ruko', 'status'=>'disewa']) }}" class="type-icon-item">
        <div class="icon-box"><i class="fas fa-store"></i></div>
        <div class="icon-label">Sewa Ruko</div>
    </a>
</section>

<!-- BEST PROPERTIES -->
<section style="position:relative; margin-top:2rem; padding-bottom:4rem;">
    <!-- Dark Purple Background Top Half -->
    <div style="background-color:var(--blue-900); border-radius:40px 40px 0 0; padding:4rem 2rem 14rem; margin:0 auto; max-width:1440px;">
        <div class="container" style="max-width:1200px;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:2rem;">
                <div>
                    <h2 style="font-family:'DM Sans', sans-serif; font-size:2.2rem; font-weight:700; color:white; margin-bottom:0.5rem;">Pilihan Properti Terbaik</h2>
                    <p style="font-family:'DM Sans', sans-serif; font-size:1.05rem; color:var(--blue-100);">Temukan beragam pilihan rumah, apartemen, dan properti komersial di Area Jember.</p>
                </div>
                <!-- Nav Buttons Desktop -->
                <div style="display:flex; gap:0.6rem;">
                    <button style="width:45px;height:45px;border-radius:50%;border:none;background:rgba(255,255,255,1);color:var(--blue-900);cursor:pointer;font-size:1.1rem;box-shadow:0 4px 12px rgba(0,0,0,0.1);"><i class="fas fa-chevron-left"></i></button>
                    <button style="width:45px;height:45px;border-radius:50%;border:none;background:rgba(255,255,255,1);color:var(--blue-900);cursor:pointer;font-size:1.1rem;box-shadow:0 4px 12px rgba(0,0,0,0.1);"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            
            <div style="display:flex; gap:0.8rem; flex-wrap:wrap; margin-bottom:2rem;">
                <button style="padding:0.6rem 1.6rem; background:white; color:var(--blue-900); border:none; border-radius:50px; font-size:0.95rem; font-weight:600; cursor:pointer;">Semua Lokasi</button>
                <button style="padding:0.6rem 1.6rem; background:transparent; border:1px solid rgba(255,255,255,0.4); color:white; border-radius:50px; font-size:0.95rem; font-weight:500; cursor:pointer;">Jember Kota</button>
                <button style="padding:0.6rem 1.6rem; background:transparent; border:1px solid rgba(255,255,255,0.4); color:white; border-radius:50px; font-size:0.95rem; font-weight:500; cursor:pointer;">Sumbersari</button>
                <button style="padding:0.6rem 1.6rem; background:transparent; border:1px solid rgba(255,255,255,0.4); color:white; border-radius:50px; font-size:0.95rem; font-weight:500; cursor:pointer;">Kaliwates</button>
                <button style="padding:0.6rem 1.6rem; background:transparent; border:1px solid rgba(255,255,255,0.4); color:white; border-radius:50px; font-size:0.95rem; font-weight:500; cursor:pointer;">Patrang</button>
                <button style="padding:0.6rem 1.6rem; background:transparent; border:1px solid rgba(255,255,255,0.4); color:white; border-radius:50px; font-size:0.95rem; font-weight:500; cursor:pointer;">Ajung</button>
            </div>
        </div>
    </div>
    
    <!-- Property Cards Container overlaps the dark background -->
    <div class="container" style="max-width:1200px; margin-top:-10rem; position:relative; z-index:10; padding:0 2rem;">
        @if($latestProperties->count() > 0)
        <!-- Grid 3 (mirip di screenshot hoome.id menampilkan 3 kartu ukuran besar) -->
        <div class="grid-3" style="gap:1.5rem;">
            @foreach($latestProperties->take(3) as $i => $property)
            <div data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                @include('partials.property-card', ['property' => $property])
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align:center;padding:3rem;color:var(--gray-400);background:white;border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,0.05);">
            <i class="fas fa-building" style="font-size:2.5rem;margin-bottom:1rem;display:block;"></i>
            <p style="font-family:'DM Sans',serif;">Belum ada properti. Tambahkan melalui panel admin.</p>
        </div>
        @endif
    </div>
</section>

<!-- MENGAPA CARI PROPERTI DI DIPROPERTI -->
<section style="padding:6rem 2rem; background:white;">
    <div class="container" style="max-width:1200px; text-align:center;">
        <h2 style="font-family:'DM Sans', sans-serif; font-size:2.2rem; font-weight:700; color:var(--gray-900); margin-bottom:1rem;">Mengapa Cari Properti di DiProperti?</h2>
        <p style="font-family:'DM Sans', sans-serif; color:var(--gray-500); max-width:650px; margin:0 auto 4rem; font-size:1.05rem; line-height:1.6;">Kami memberikan pengalaman terbaik dalam mencari rumah impian atau properti untuk bisnis Anda di seluruh wilayah Jember dan sekitarnya.</p>
        
        <div class="grid-4" style="gap:2rem;">
            <div data-aos="fade-up" data-aos-delay="100" style="padding:2.5rem 2rem; background:var(--gray-50); border-radius:24px; transition:all 0.3s; cursor:default; border:1px solid var(--gray-100);" onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.05)';" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';">
                <div style="width:70px; height:70px; background:var(--blue-100); color:var(--blue-600); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.8rem; margin:0 auto 1.5rem;">
                    <i class="fas fa-search-location"></i>
                </div>
                <h3 style="font-family:'DM Sans', sans-serif; font-size:1.2rem; font-weight:700; margin-bottom:0.8rem; color:var(--gray-900);">Pencarian Presisi</h3>
                <p style="font-family:'DM Sans', sans-serif; font-size:0.95rem; color:var(--gray-500); line-height:1.6;">Filter lengkap untuk menemukan properti yang sesuai dengan kebutuhan dan budget Anda di area Jember.</p>
            </div>
            
            <div data-aos="fade-up" data-aos-delay="200" style="padding:2.5rem 2rem; background:var(--gray-50); border-radius:24px; transition:all 0.3s; cursor:default; border:1px solid var(--gray-100);" onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.05)';" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';">
                <div style="width:70px; height:70px; background:var(--blue-100); color:var(--blue-600); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.8rem; margin:0 auto 1.5rem;">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3 style="font-family:'DM Sans', sans-serif; font-size:1.2rem; font-weight:700; margin-bottom:0.8rem; color:var(--gray-900);">Transaksi Aman</h3>
                <p style="font-family:'DM Sans', sans-serif; font-size:0.95rem; color:var(--gray-500); line-height:1.6;">Kepercayaan menjadi prioritas kami dengan menghubungkan Anda langsung ke agen-agen terpercaya.</p>
            </div>

            <div data-aos="fade-up" data-aos-delay="300" style="padding:2.5rem 2rem; background:var(--gray-50); border-radius:24px; transition:all 0.3s; cursor:default; border:1px solid var(--gray-100);" onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.05)';" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';">
                <div style="width:70px; height:70px; background:var(--blue-100); color:var(--blue-600); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.8rem; margin:0 auto 1.5rem;">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3 style="font-family:'DM Sans', sans-serif; font-size:1.2rem; font-weight:700; margin-bottom:0.8rem; color:var(--gray-900);">Iklan Terarah</h3>
                <p style="font-family:'DM Sans', sans-serif; font-size:0.95rem; color:var(--gray-500); line-height:1.6;">Properti yang Anda iklankan di DiProperti akan dilihat oleh target pasar yang tepat di sekitar Anda.</p>
            </div>

            <div data-aos="fade-up" data-aos-delay="400" style="padding:2.5rem 2rem; background:var(--gray-50); border-radius:24px; transition:all 0.3s; cursor:default; border:1px solid var(--gray-100);" onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.05)';" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';">
                <div style="width:70px; height:70px; background:var(--blue-100); color:var(--blue-600); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.8rem; margin:0 auto 1.5rem;">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 style="font-family:'DM Sans', sans-serif; font-size:1.2rem; font-weight:700; margin-bottom:0.8rem; color:var(--gray-900);">Dukungan 24/7</h3>
                <p style="font-family:'DM Sans', sans-serif; font-size:0.95rem; color:var(--gray-500); line-height:1.6;">Tim kami siap membantu Anda kapan saja untuk menemukan informasi properti yang dibutuhkan.</p>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
function setStatus(val) {
    document.getElementById('statusInput').value = val;
    document.querySelectorAll('.search-tab').forEach((t, i) => {
        const vals = ['', 'dijual', 'disewa'];
        t.classList.toggle('active', vals[i] === val);
    });
}
</script>
@endpush
