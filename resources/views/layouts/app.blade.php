<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DiProperti - Temukan Properti Impian Anda')</title>
    <meta name="description" content="@yield('description', 'Platform properti terpercaya. Temukan rumah, apartemen, tanah, dan ruko dijual atau disewa.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --blue-900: #3b0764; /* deep purple */
            --blue-800: #4c1d95;
            --blue-700: #5b21b6;
            --blue-600: #6d28d9;
            --blue-500: #8b5cf6;
            --blue-400: #a78bfa;
            --blue-300: #c4b5fd;
            --blue-100: #ede9fe;
            --blue-50:  #f5f3ff;
            --white:    #ffffff;
            --gray-50:  #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-700: #334155;
            --gray-900: #0f172a;
            --gold:     #c9a227;
            --gold-light:#f0c040;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            font-family: 'Times New Roman', 'DM Sans', serif;
            color: var(--gray-900);
            background: var(--white);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', 'Times New Roman', serif;
        }

        /* ========== NAVBAR ========== */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            padding: 0 2rem;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
            border-bottom: 1px solid transparent;
            transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
        }

        .navbar.scrolled {
            background: rgba(255,255,255,0.98);
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
        }

        .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--blue-600), var(--blue-400));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--blue-800);
            letter-spacing: -0.5px;
        }

        .brand-name span { color: var(--blue-500); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--gray-700);
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.2s;
            font-family: 'Times New Roman', serif;
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--blue-600);
            background: var(--blue-50);
        }

        .btn-nav-cta {
            background: linear-gradient(135deg, var(--blue-600), var(--blue-500));
            color: white !important;
            padding: 0.55rem 1.4rem !important;
            border-radius: 50px !important;
            font-weight: 600 !important;
            box-shadow: 0 4px 15px rgba(37,99,235,0.3);
            transition: all 0.3s !important;
        }

        .nav-links-center {
            position: absolute; left: 50%; transform: translateX(-50%);
        }

        .btn-pasang-iklan {
            background: #111827 !important; /* dark slate/black */
            color: white !important;
            padding: 0.5rem 1.2rem !important;
            border-radius: 50px !important;
            font-weight: 500 !important;
            font-size: 0.85rem !important;
            text-decoration: none;
            transition: all 0.3s !important;
            font-family: 'DM Sans', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-pasang-iklan:hover {
            background: #1f2937 !important;
            transform: translateY(-1px);
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 5px;
        }

        .hamburger span {
            display: block;
            width: 24px; height: 2px;
            background: var(--gray-700);
            border-radius: 2px;
            transition: all 0.3s;
        }

        /* ========== BUTTONS ========== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.75rem;
            border-radius: 50px;
            font-family: 'Times New Roman', serif;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            text-decoration: none;
            border: none;
            outline: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--blue-600), var(--blue-500));
            color: white;
            box-shadow: 0 4px 20px rgba(37,99,235,0.35);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(37,99,235,0.45);
            background: linear-gradient(135deg, var(--blue-700), var(--blue-600));
        }

        .btn-outline {
            background: transparent;
            color: var(--blue-600);
            border: 2px solid var(--blue-500);
        }

        .btn-outline:hover {
            background: var(--blue-600);
            color: white;
            transform: translateY(-2px);
        }

        .btn-white {
            background: white;
            color: var(--blue-700);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(0,0,0,0.15);
        }

        .btn-wa {
            background: linear-gradient(135deg, #25d366, #128c7e);
            color: white;
            box-shadow: 0 4px 20px rgba(37,211,102,0.4);
        }

        .btn-wa:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(37,211,102,0.5);
        }

        /* ========== SECTION ========== */
        .section {
            padding: 6rem 2rem;
        }

        .section-sm { padding: 4rem 2rem; }

        .container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--blue-600);
            background: var(--blue-50);
            padding: 0.4rem 1rem;
            border-radius: 50px;
            border: 1px solid var(--blue-100);
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 700;
            color: var(--blue-900);
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.05rem;
            color: var(--gray-500);
            max-width: 600px;
            line-height: 1.7;
        }

        /* ========== PROPERTY CARD ========== */
        .property-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 2px 20px rgba(15,34,72,0.06);
            border: 1px solid var(--gray-100);
            transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
            position: relative;
        }

        .property-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(15,34,72,0.12);
            border-color: var(--blue-200);
        }

        .card-image-wrapper {
            position: relative;
            height: 220px;
            overflow: hidden;
            background: var(--gray-100);
        }

        .card-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4,0,0.2,1);
        }

        .property-card:hover .card-image-wrapper img {
            transform: scale(1.06);
        }

        .card-badge {
            position: absolute;
            top: 14px; left: 14px;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .badge-sale {
            background: var(--blue-600);
            color: white;
        }

        .badge-rent {
            background: #059669;
            color: white;
        }

        .badge-featured {
            position: absolute;
            top: 14px; right: 14px;
            background: var(--gold);
            color: white;
            padding: 0.3rem 0.7rem;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .card-body {
            padding: 1.4rem;
        }

        .card-type {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--blue-500);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.4rem;
        }

        .card-title {
            font-family: 'Playfair Display', 'Times New Roman', serif;
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-location {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--gray-500);
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }

        .card-location i { color: var(--blue-400); font-size: 0.8rem; }

        .card-price {
            font-family: 'Playfair Display', 'Times New Roman', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--blue-700);
            margin-bottom: 1rem;
        }

        .card-specs {
            display: flex;
            gap: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--gray-100);
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.8rem;
            color: var(--gray-500);
        }

        .spec-item i { color: var(--blue-400); }

        .card-footer {
            padding: 1rem 1.4rem;
            border-top: 1px solid var(--gray-100);
            display: flex;
            gap: 0.7rem;
        }

        .btn-card {
            flex: 1;
            padding: 0.6rem;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            transition: all 0.25s;
            font-family: 'Times New Roman', serif;
        }

        .btn-card-detail {
            background: var(--blue-50);
            color: var(--blue-700);
            border: 1px solid var(--blue-100);
        }

        .btn-card-detail:hover {
            background: var(--blue-100);
        }

        .btn-card-wa {
            background: #25d366;
            color: white;
        }

        .btn-card-wa:hover {
            background: #128c7e;
        }

        /* ========== GRID ========== */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.8rem;
        }

        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }

        /* ========== BADGE TAGS ========== */
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.8rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .tag-blue { background: var(--blue-50); color: var(--blue-700); }
        .tag-green { background: #f0fdf4; color: #15803d; }
        .tag-gold { background: #fffbeb; color: #92400e; }

        /* ========== FOOTER ========== */
        .footer {
            background: var(--blue-900);
            color: white;
            padding: 5rem 2rem 2rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-brand { max-width: 280px; }
        .footer-brand .brand-name { color: white; font-size: 1.5rem; margin-bottom: 1rem; display: block; }
        .footer-brand p { color: rgba(255,255,255,0.6); font-size: 0.9rem; line-height: 1.7; }

        .footer-heading {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            margin-bottom: 1.2rem;
        }

        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 0.7rem; }
        .footer-links a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
        }
        .footer-links a:hover { color: var(--blue-300); }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: rgba(255,255,255,0.4);
            font-size: 0.85rem;
        }

        .social-links {
            display: flex;
            gap: 0.8rem;
        }

        .social-links a {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: var(--blue-500);
            transform: translateY(-2px);
        }

        /* ========== LOADING OVERLAY ========== */
        #page-loader {
            position: fixed;
            inset: 0;
            background: white;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 1.5rem;
            transition: opacity 0.5s, visibility 0.5s;
        }

        #page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-logo {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--blue-800);
        }

        .loader-bar {
            width: 200px;
            height: 3px;
            background: var(--gray-100);
            border-radius: 3px;
            overflow: hidden;
        }

        .loader-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--blue-500), var(--blue-300));
            border-radius: 3px;
            animation: loading 1.2s ease-in-out forwards;
        }

        @keyframes loading {
            0%   { width: 0; }
            100% { width: 100%; }
        }

        /* ========== BACK TO TOP ========== */
        .back-to-top {
            position: fixed;
            bottom: 2rem; right: 2rem;
            width: 44px; height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--blue-600), var(--blue-500));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(37,99,235,0.4);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s;
            z-index: 900;
            border: none;
            font-size: 1rem;
        }

        .back-to-top.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .back-to-top:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 28px rgba(37,99,235,0.5);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 768px) {
            .grid-3 { grid-template-columns: 1fr; }
            .grid-2 { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .hamburger { display: flex; }
            .footer-grid { grid-template-columns: 1fr; gap: 2rem; }
            .footer-bottom { flex-direction: column; gap: 1rem; text-align: center; }
            .section { padding: 4rem 1.2rem; }
        }

        @media (max-width: 480px) {
            .grid-4 { grid-template-columns: 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Page Loader -->
    <div id="page-loader">
        <div class="loader-logo">Di<span style="color:var(--blue-500)">Properti</span></div>
        <div class="loader-bar"><div class="loader-bar-fill"></div></div>
    </div>

    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <!-- Kiri: Logo -->
        <a href="{{ route('home') }}" class="navbar-brand">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-right:0.2rem;">
                <path d="M3 9.5L12 4l9 5.5v10.5H3V9.5z" stroke="var(--blue-800)" stroke-width="2" stroke-linejoin="round"/>
                <path d="M9 20V12h6v8" stroke="var(--blue-800)" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <span class="brand-name" style="color:var(--blue-900); font-family:'DM Sans', sans-serif; font-size:1.3rem; letter-spacing:-0.03em;">diproperti</span>
        </a>

        <!-- Tengah: Links -->
        <ul class="nav-links nav-links-center">
            <li><a href="{{ route('properties.index', ['status'=>'dijual']) }}" style="font-weight:600;color:var(--blue-900);font-family:'DM Sans',sans-serif;">Dijual</a></li>
            <li><a href="{{ route('properties.index', ['status'=>'disewa']) }}" style="font-weight:600;color:var(--blue-900);font-family:'DM Sans',sans-serif;">Disewa</a></li>
            <li><span style="color:#cbd5e1; margin:0 0.2rem;">|</span></li>
            <li><a href="{{ route('properties.index') }}" style="font-weight:600;color:var(--blue-900);font-family:'DM Sans',sans-serif;">Proyek Baru</a></li>
            <li><a href="{{ route('faq') }}" style="font-weight:600;color:var(--blue-900);font-family:'DM Sans',sans-serif;">Panduan</a></li>
            <li><a href="#kontak" style="font-weight:600;color:var(--blue-900);font-family:'DM Sans',sans-serif;">Forum Properti</a></li>
        </ul>

        <!-- Kanan: Actions -->
        <div style="display:flex; align-items:center; gap:1.2rem;">
            <a href="{{ route('admin.properties.create') }}" class="btn-pasang-iklan">
                <i class="fas fa-plus"></i> Pasang Iklan Gratis
            </a>
            @auth
                <a href="{{ route('admin.properties.index') }}" style="font-weight:600;color:var(--blue-900);font-family:'DM Sans',sans-serif;text-decoration:none;">Dasbor Admin</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:transparent;border:none;color:#ef4444;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;">Keluar</button>
                </form>
            @else
                <a href="{{ route('register') }}" style="font-weight:600;color:var(--blue-900);font-family:'DM Sans',sans-serif;text-decoration:none;border:1px solid #cbd5e1;padding:0.4rem 1.2rem;border-radius:50px;">Daftar</a>
                <a href="{{ route('login') }}" style="font-weight:600;color:var(--blue-900);font-family:'DM Sans',sans-serif;text-decoration:none;">Masuk</a>
            @endauth
        </div>

        <div class="hamburger" id="hamburger" onclick="toggleMenu()">
            <span></span><span></span><span></span>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" style="display:none; position:fixed; top:72px; left:0; right:0; background:white; z-index:999; padding:1.5rem; box-shadow:0 10px 40px rgba(0,0,0,0.1); border-top:1px solid var(--gray-100);">
        <ul style="list-style:none; display:flex; flex-direction:column; gap:0.5rem;">
            <li><a href="{{ route('home') }}" style="display:block; padding:0.7rem 1rem; color:var(--gray-700); text-decoration:none; border-radius:8px; font-family:'Times New Roman',serif;">Beranda</a></li>
            <li><a href="{{ route('properties.index') }}" style="display:block; padding:0.7rem 1rem; color:var(--gray-700); text-decoration:none; border-radius:8px; font-family:'Times New Roman',serif;">Properti</a></li>
            <li><a href="{{ route('faq') }}" style="display:block; padding:0.7rem 1rem; color:var(--gray-700); text-decoration:none; border-radius:8px; font-family:'Times New Roman',serif;">FAQ</a></li>
            @auth
            <li><a href="{{ route('admin.properties.index') }}" style="display:block; padding:0.7rem 1rem; background:var(--blue-600); color:white; text-decoration:none; border-radius:8px; text-align:center; font-family:'Times New Roman',serif; margin-top:0.5rem;">Dasbor Admin</a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="width:100%; display:block; padding:0.7rem 1rem; background:#ef4444; color:white; border:none; border-radius:8px; text-align:center; font-family:'Times New Roman',serif; margin-top:0.5rem; cursor:pointer;">Keluar / Logout</button>
                </form>
            </li>
            @else
            <li><a href="{{ route('login') }}" style="display:block; padding:0.7rem 1rem; background:var(--blue-600); color:white; text-decoration:none; border-radius:8px; text-align:center; font-family:'Times New Roman',serif; margin-top:0.5rem;">Panel Admin</a></li>
            @endauth
        </ul>
    </div>

    <!-- Main Content -->
    <main>@yield('content')</main>

    <!-- Footer -->
    <footer class="footer" id="kontak">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <span class="brand-name">Di<span style="color:var(--blue-400)">Properti</span></span>
                    <p>Platform properti terpercaya untuk menemukan rumah, apartemen, tanah, dan ruko terbaik di seluruh Indonesia. Hubungi pemilik langsung via WhatsApp.</p>
                    <div class="social-links" style="margin-top:1.5rem;">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="footer-heading">Properti</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('properties.index', ['status'=>'dijual']) }}">Dijual</a></li>
                        <li><a href="{{ route('properties.index', ['status'=>'disewa']) }}">Disewa</a></li>
                        <li><a href="{{ route('properties.index', ['type'=>'rumah']) }}">Rumah</a></li>
                        <li><a href="{{ route('properties.index', ['type'=>'apartemen']) }}">Apartemen</a></li>
                        <li><a href="{{ route('properties.index', ['type'=>'tanah']) }}">Tanah</a></li>
                        <li><a href="{{ route('properties.index', ['type'=>'ruko']) }}">Ruko</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-heading">Area Populer Jember</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('properties.index', ['city'=>'Area Kampus UNEJ']) }}">Area Kampus UNEJ</a></li>
                        <li><a href="{{ route('properties.index', ['city'=>'Area Alun-Alun']) }}">Area Alun-Alun</a></li>
                        <li><a href="{{ route('properties.index', ['city'=>'Area Lippo Mall']) }}">Area Lippo Mall</a></li>
                        <li><a href="{{ route('properties.index', ['city'=>'Area Kampus POLIJE']) }}">Area Kampus POLIJE</a></li>
                        <li><a href="{{ route('properties.index', ['city'=>'Area Stasiun']) }}">Area Stasiun</a></li>
                        <li><a href="{{ route('properties.index', ['city'=>'Area Masjid Cheng Ho']) }}">Area Masjid Cheng Ho</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-heading">Info</h4>
                    <ul class="footer-links">
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Pasang Iklan</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                    <div style="margin-top:1.5rem;">
                        <p style="color:rgba(255,255,255,0.6); font-size:0.85rem; margin-bottom:0.5rem;">Hubungi Kami</p>
                        <a href="https://wa.me/628123456789" style="color:var(--blue-300); text-decoration:none; font-size:0.9rem;"><i class="fab fa-whatsapp"></i> +62 812 3456 789</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} DiProperti. Hak Cipta Dilindungi.</span>
                <span>Dibuat dengan <i class="fas fa-heart" style="color:#ef4444;"></i> untuk Indonesia</span>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Page loader
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('page-loader').classList.add('hidden');
            }, 1200);
        });

        // Navbar scroll
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            const btn = document.getElementById('backToTop');
            nav.classList.toggle('scrolled', window.scrollY > 20);
            btn.classList.toggle('visible', window.scrollY > 400);
        });

        // Mobile menu
        function toggleMenu() {
            const m = document.getElementById('mobile-menu');
            m.style.display = m.style.display === 'none' ? 'block' : 'none';
        }

        // AOS Init
        AOS.init({ duration: 700, once: true, offset: 60 });

        // Flash messages
        @if(session('success'))
        showToast('{{ session('success') }}', 'success');
        @endif
        @if(session('error'))
        showToast('{{ session('error') }}', 'error');
        @endif

        function showToast(msg, type) {
            const t = document.createElement('div');
            t.style.cssText = `position:fixed;top:90px;right:1.5rem;z-index:9000;background:${type==='success'?'#059669':'#dc2626'};color:white;padding:1rem 1.5rem;border-radius:12px;font-family:'Times New Roman',serif;font-size:0.9rem;box-shadow:0 8px 30px rgba(0,0,0,0.15);transform:translateX(120%);transition:transform 0.4s cubic-bezier(0.4,0,0.2,1);max-width:300px;`;
            t.innerHTML = `<i class="fas fa-${type==='success'?'check-circle':'times-circle'}" style="margin-right:0.5rem;"></i>${msg}`;
            document.body.appendChild(t);
            requestAnimationFrame(() => { t.style.transform = 'translateX(0)'; });
            setTimeout(() => { t.style.transform = 'translateX(120%)'; setTimeout(() => t.remove(), 400); }, 4000);
        }
    </script>
    @stack('scripts')
</body>
</html>
