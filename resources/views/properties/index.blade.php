@extends('layouts.app')

@section('title', 'Daftar Properti - DiProperti')

@push('styles')
<style>
.page-header {
    background: linear-gradient(135deg, var(--blue-900) 0%, var(--blue-700) 100%);
    padding: 7rem 2rem 4rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.page-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 80% 80% at 50% 50%, rgba(59,130,246,0.15) 0%, transparent 70%);
}
.page-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 4vw, 3rem);
    color: white;
    position: relative;
    z-index: 1;
}
.page-header p {
    color: rgba(255,255,255,0.65);
    font-family: 'Times New Roman', serif;
    position: relative; z-index: 1;
    margin-top: 0.5rem;
}

.listing-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 2.5rem;
    max-width: 1280px;
    margin: 0 auto;
    padding: 3rem 2rem;
}

/* SIDEBAR */
.sidebar {
    position: sticky;
    top: 90px;
    height: fit-content;
}

.filter-card {
    background: white;
    border-radius: 18px;
    padding: 1.5rem;
    border: 1px solid var(--gray-100);
    box-shadow: 0 2px 20px rgba(15,34,72,0.06);
    margin-bottom: 1.2rem;
}

.filter-title {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 600;
    color: var(--blue-900);
    margin-bottom: 1.2rem;
    padding-bottom: 0.8rem;
    border-bottom: 2px solid var(--blue-50);
}

.filter-group { margin-bottom: 1.2rem; }
.filter-group label {
    display: block;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--gray-500);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 0.5rem;
    font-family: 'Times New Roman', serif;
}

.filter-group input,
.filter-group select {
    width: 100%;
    padding: 0.7rem 0.9rem;
    border: 1.5px solid var(--gray-200);
    border-radius: 10px;
    font-size: 0.875rem;
    color: var(--gray-900);
    outline: none;
    transition: border-color 0.2s;
    background: white;
    font-family: 'Times New Roman', serif;
}

.filter-group input:focus, .filter-group select:focus {
    border-color: var(--blue-400);
    box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
}

.filter-checkboxes { display: flex; flex-direction: column; gap: 0.6rem; }
.filter-checkbox {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    cursor: pointer;
    font-size: 0.875rem;
    color: var(--gray-700);
    font-family: 'Times New Roman', serif;
}
.filter-checkbox input { width: 16px; height: 16px; accent-color: var(--blue-600); }

/* LISTING AREA */
.listing-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.8rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.result-count {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--gray-900);
}

.result-count span { color: var(--blue-600); }

.sort-select {
    padding: 0.55rem 1rem;
    border: 1.5px solid var(--gray-200);
    border-radius: 10px;
    font-size: 0.875rem;
    color: var(--gray-700);
    outline: none;
    cursor: pointer;
    font-family: 'Times New Roman', serif;
}

.active-filters {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}

.filter-tag {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    background: var(--blue-50);
    color: var(--blue-700);
    padding: 0.3rem 0.8rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    font-family: 'Times New Roman', serif;
}

.filter-tag a {
    color: var(--blue-400);
    text-decoration: none;
    font-size: 0.9rem;
    line-height: 1;
}

/* PAGINATION */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 3rem;
    gap: 0.4rem;
}

.pagination-wrapper a,
.pagination-wrapper span {
    padding: 0.6rem 1rem;
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 600;
    text-decoration: none;
    font-family: 'Times New Roman', serif;
    transition: all 0.2s;
}

.pagination-wrapper .page-link {
    background: white;
    color: var(--gray-700);
    border: 1px solid var(--gray-200);
}

.pagination-wrapper .page-link:hover {
    background: var(--blue-50);
    border-color: var(--blue-300);
    color: var(--blue-700);
}

.pagination-wrapper .active {
    background: var(--blue-600);
    color: white;
    border: 1px solid var(--blue-600);
}

@media (max-width: 900px) {
    .listing-layout { grid-template-columns: 1fr; }
    .sidebar { position: static; }
}
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="section-label" style="margin-bottom:1rem;"><i class="fas fa-building"></i> Daftar Properti</div>
    <h1>Temukan Properti Anda</h1>
    <p>Semua properti dijual dan disewa tersedia di sini</p>
</div>

<div class="listing-layout">
    <!-- SIDEBAR FILTER -->
    <aside class="sidebar" data-aos="fade-right">
        <form action="{{ route('properties.index') }}" method="GET" id="filterForm">
            <div class="filter-card">
                <div class="filter-title"><i class="fas fa-filter" style="color:var(--blue-500);margin-right:0.5rem;"></i>Filter Pencarian</div>

                <div class="filter-group">
                    <label>Kata Kunci</label>
                    <input type="text" name="search" placeholder="Judul, alamat..." value="{{ request('search') }}">
                </div>

                <div class="filter-group">
                    <label>Status</label>
                    <select name="status" onchange="this.form.submit()">
                        <option value="">Semua</option>
                        <option value="dijual" {{ request('status') === 'dijual' ? 'selected' : '' }}>Dijual</option>
                        <option value="disewa" {{ request('status') === 'disewa' ? 'selected' : '' }}>Disewa</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Tipe Properti</label>
                    <div class="filter-checkboxes">
                        @foreach(['rumah' => 'Rumah', 'apartemen' => 'Apartemen', 'tanah' => 'Tanah', 'ruko' => 'Ruko', 'villa' => 'Villa', 'kost' => 'Kost'] as $val => $label)
                        <label class="filter-checkbox">
                            <input type="radio" name="type" value="{{ $val }}" {{ request('type') === $val ? 'checked' : '' }} onchange="this.form.submit()">
                            {{ $label }}
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="filter-group">
                    <label>Kota</label>
                    <select name="city" onchange="this.form.submit()">
                        <option value="">Semua Kota</option>
                        @foreach($cities as $city)
                        <option value="{{ $city }}" {{ request('city') === $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Harga Minimum (Rp)</label>
                    <input type="number" name="min_price" placeholder="0" value="{{ request('min_price') }}">
                </div>

                <div class="filter-group">
                    <label>Harga Maksimum (Rp)</label>
                    <input type="number" name="max_price" placeholder="Tidak terbatas" value="{{ request('max_price') }}">
                </div>

                <div class="filter-group">
                    <label>Min. Kamar Tidur</label>
                    <select name="bedrooms">
                        <option value="">Semua</option>
                        @foreach([1,2,3,4,5] as $b)
                        <option value="{{ $b }}" {{ request('bedrooms') == $b ? 'selected' : '' }}>{{ $b }}+ Kamar</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;border-radius:10px;justify-content:center;margin-top:0.5rem;">
                    <i class="fas fa-search"></i> Terapkan Filter
                </button>

                @if(request()->anyFilled(['search','status','type','city','min_price','max_price','bedrooms']))
                <a href="{{ route('properties.index') }}" class="btn btn-outline" style="width:100%;border-radius:10px;justify-content:center;margin-top:0.8rem;">
                    <i class="fas fa-times"></i> Reset Filter
                </a>
                @endif
            </div>
        </form>
    </aside>

    <!-- MAIN LISTING -->
    <div data-aos="fade-left">
        <div class="listing-header">
            <div class="result-count">
                <span>{{ $properties->total() }}</span> Properti Ditemukan
            </div>
            <form method="GET" action="{{ route('properties.index') }}">
                @foreach(request()->except('sort') as $key => $value)
                    @if($value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
                @endforeach
                <select name="sort" class="sort-select" onchange="this.form.submit()">
                    <option value="latest" {{ request('sort','latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                </select>
            </form>
        </div>

        <!-- Active Filters Tags -->
        @if(request()->anyFilled(['search','status','type','city','min_price','max_price','bedrooms']))
        <div class="active-filters">
            @if(request('search'))
            <div class="filter-tag">Kata kunci: {{ request('search') }} <a href="{{ request()->fullUrlWithoutQuery('search') }}">×</a></div>
            @endif
            @if(request('status'))
            <div class="filter-tag">{{ ucfirst(request('status')) }} <a href="{{ request()->fullUrlWithoutQuery('status') }}">×</a></div>
            @endif
            @if(request('type'))
            <div class="filter-tag">{{ ucfirst(request('type')) }} <a href="{{ request()->fullUrlWithoutQuery('type') }}">×</a></div>
            @endif
            @if(request('city'))
            <div class="filter-tag">{{ request('city') }} <a href="{{ request()->fullUrlWithoutQuery('city') }}">×</a></div>
            @endif
        </div>
        @endif

        @if($properties->count() > 0)
        <div class="grid-3">
            @foreach($properties as $i => $property)
            <div data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                @include('partials.property-card', ['property' => $property])
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($properties->hasPages())
        <div class="pagination-wrapper">
            @if($properties->onFirstPage())
                <span style="opacity:0.4;padding:0.6rem 1rem;font-family:'Times New Roman',serif;">‹</span>
            @else
                <a href="{{ $properties->previousPageUrl() }}" class="page-link">‹</a>
            @endif

            @foreach($properties->getUrlRange(1, $properties->lastPage()) as $page => $url)
                @if($page == $properties->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                @endif
            @endforeach

            @if($properties->hasMorePages())
                <a href="{{ $properties->nextPageUrl() }}" class="page-link">›</a>
            @else
                <span style="opacity:0.4;padding:0.6rem 1rem;font-family:'Times New Roman',serif;">›</span>
            @endif
        </div>
        @endif

        @else
        <div style="text-align:center;padding:5rem 2rem;background:white;border-radius:20px;border:2px dashed var(--gray-200);">
            <div style="font-size:3.5rem;margin-bottom:1.2rem;">🏠</div>
            <h3 style="font-family:'Playfair Display',serif;color:var(--gray-700);margin-bottom:0.8rem;">Tidak Ada Properti Ditemukan</h3>
            <p style="color:var(--gray-400);margin-bottom:1.5rem;font-family:'Times New Roman',serif;">Coba ubah filter pencarian Anda.</p>
            <a href="{{ route('properties.index') }}" class="btn btn-primary">Reset Filter</a>
        </div>
        @endif
    </div>
</div>
@endsection
