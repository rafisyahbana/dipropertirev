@extends('layouts.app')

@section('title', 'Login Administrator - DiProperti')

@push('styles')
<style>
.login-wrap {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--gray-50) 0%, #e2e8f0 100%);
    padding: 2rem;
}
.login-card {
    background: white;
    width: 100%;
    max-width: 420px;
    border-radius: 20px;
    padding: 3rem 2.5rem;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
}
.login-logo {
    text-align: center;
    margin-bottom: 2rem;
}
.login-logo .icon {
    width: 54px; height: 54px;
    background: var(--blue-600);
    color: white;
    font-size: 1.5rem;
    display: inline-flex;
    align-items: center; justify-content: center;
    border-radius: 14px;
    margin-bottom: 1rem;
}
.login-logo h1 {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    color: var(--blue-900);
    font-weight: 700;
}
.login-logo p {
    font-size: 0.85rem;
    color: var(--gray-500);
    font-family: 'Times New Roman', serif;
    margin-top: 0.3rem;
}
.form-group { margin-bottom: 1.5rem; }
.form-group label {
    display: block; font-size: 0.8rem; font-weight: 700;
    color: var(--gray-700); margin-bottom: 0.5rem;
    font-family: 'DM Sans', sans-serif;
}
.form-control {
    width: 100%; padding: 0.85rem 1rem;
    border: 1.5px solid var(--gray-200); border-radius: 10px;
    font-size: 0.95rem; font-family: 'Times New Roman', serif;
    transition: all 0.2s; outline: none;
}
.form-control:focus {
    border-color: var(--blue-400);
    box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
}
.btn-login {
    width: 100%; padding: 0.9rem;
    background: var(--blue-600); color: white;
    border: none; border-radius: 10px;
    font-weight: 600; font-size: 1rem; cursor: pointer;
    transition: background 0.2s; box-shadow: 0 4px 15px rgba(37,99,235,0.2);
    font-family: 'DM Sans', sans-serif;
}
.btn-login:hover { background: var(--blue-700); }
.error-msg {
    color: #ef4444; font-size: 0.8rem; font-family: 'Times New Roman', serif;
    margin-top: 0.3rem;
}
</style>
@endpush

@section('content')
<div class="login-wrap">
    <div class="login-card" data-aos="zoom-in">
        <div class="login-logo">
            <div class="icon"><i class="fas fa-lock"></i></div>
            <h1>Akses Admin</h1>
            <p>Silakan masuk untuk mengelola properti</p>
        </div>

        @if(session('error'))
            <div style="background:#fee2e2;color:#dc2626;padding:0.8rem;border-radius:8px;font-size:0.85rem;margin-bottom:1.5rem;text-align:center;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label>Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="admin@diproperti.com" required autofocus>
                @error('email') <div class="error-msg">{{ $message }}</div> @enderror
            </div>
            
            <div class="form-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:2rem;">
                <input type="checkbox" name="remember" id="rem" style="accent-color:var(--blue-600);">
                <label for="rem" style="font-size:0.85rem;cursor:pointer;color:var(--gray-600);">Ingat saya</label>
            </div>

            <button type="submit" class="btn-login">Masuk <i class="fas fa-sign-in-alt" style="margin-left:0.3rem;"></i></button>
        </form>
        
        <div style="text-align:center;margin-top:1.5rem;">
            <p style="font-size:0.85rem;color:var(--gray-600);font-family:'Times New Roman',serif;margin-bottom:1rem;">
                Belum punya akun? <a href="{{ route('register') }}" style="color:var(--blue-600);font-weight:600;text-decoration:none;">Daftar di sini</a>
            </p>
            <a href="{{ route('home') }}" style="color:var(--gray-500);font-size:0.85rem;text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
