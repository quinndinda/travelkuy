@extends('layouts.app')

@section('title', 'Daftar Akun - Travelkuy')

@section('content')
<style>
    /* Warna biru muda lucu */
    .register-wrapper {
        min-height: calc(100vh - 150px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }
    
    .register-card {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border: none;
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(52, 152, 219, 0.15);
        overflow: hidden;
        transition: transform 0.3s;
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
    }
    
    .register-card:hover {
        transform: translateY(-5px);
    }
    
    .card-header-custom {
        background: linear-gradient(135deg, #a8d8ff, #cce7ff);
        padding: 25px;
        text-align: center;
        border-bottom: 3px solid #5dade2;
    }
    
    .card-header-custom h4 {
        color: #2c3e50;
        font-weight: bold;
        margin: 0;
    }
    
    .form-label {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 8px;
    }
    
    .form-control {
        border: 2px solid #d4eaff;
        border-radius: 12px;
        padding: 12px 15px;
        transition: all 0.3s;
        background: white;
    }
    
    .form-control:focus {
        border-color: #5dade2;
        box-shadow: 0 0 0 3px rgba(93, 173, 226, 0.2);
        outline: none;
    }
    
    .form-control.is-invalid {
        border-color: #dc3545;
    }
    
    .btn-register {
        background: linear-gradient(135deg, #5dade2, #3498db);
        border: none;
        border-radius: 12px;
        padding: 12px;
        font-weight: bold;
        font-size: 1.1rem;
        transition: all 0.3s;
        color: white;
    }
    
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(52, 152, 219, 0.4);
        background: linear-gradient(135deg, #3498db, #2c81ba);
    }
    
    .login-link {
        color: #5dade2;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .login-link:hover {
        color: #3498db;
        text-decoration: underline;
    }
    
    .alert-custom {
        background: linear-gradient(135deg, #fff5f5, #ffe8e8);
        border: none;
        border-left: 4px solid #dc3545;
        border-radius: 12px;
        padding: 12px 15px;
    }
    
    .input-icon {
        position: relative;
    }
    
    .input-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #5dade2;
        font-size: 1.1rem;
        z-index: 1;
    }
    
    .input-icon .form-control {
        padding-left: 45px;
    }
    
    /* Animasi dekorasi */
    .decoration-icon {
        position: fixed;
        opacity: 0.1;
        pointer-events: none;
        z-index: 0;
        animation: float 4s ease-in-out infinite;
    }
    
    .decoration-1 {
        bottom: 20px;
        left: 20px;
        font-size: 100px;
    }
    
    .decoration-2 {
        top: 100px;
        right: 20px;
        font-size: 80px;
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-15px);
        }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .register-wrapper {
            padding: 1rem;
            min-height: calc(100vh - 100px);
        }
        
        .decoration-icon {
            display: none;
        }
        
        .register-card {
            max-width: 100%;
        }
    }
</style>

<div class="register-wrapper">
    <div class="register-card">
        <div class="card-header-custom">
            <i class="fas fa-plane" style="font-size: 40px; color: #3498db;"></i>
            <h4> 👤 Daftar Akun Travelkuy </h4>
        </div>
        
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-custom mb-4">
                    <i class="fas fa-exclamation-triangle" style="color: #dc3545;"></i>
                    <strong>Oops!</strong> Ada beberapa masalah:
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-user"></i> Nama Lengkap
                    </label>
                    <div class="input-icon">
                        <i class="fas fa-user-circle"></i>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}" required placeholder="Masukkan nama lengkap Anda">
                    </div>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" required placeholder="contoh: nama@email.com">
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                               required placeholder="Minimal 8 karakter">
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> Gunakan kombinasi huruf, angka, dan simbol
                    </small>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-check-circle"></i> Konfirmasi Password
                    </label>
                    <div class="input-icon">
                        <i class="fas fa-check-circle"></i>
                        <input type="password" name="password_confirmation" class="form-control" 
                               required placeholder="Ulangi password Anda">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-register w-100">
                    <i class="fas fa-paper-plane"></i> Daftar Sekarang
                </button>
            </form>
            
            <div class="text-center mt-4 pt-3 border-top">
                <p class="mb-0" style="color: #2c3e50;">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="login-link">
                        <i class="fas fa-sign-in-alt"></i> Login sekarang
                    </a>
                </p>
            </div>
            
            <div class="text-center mt-3">
                <small class="text-muted">
                    <i class="fas fa-shield-alt"></i> Data Anda aman bersama kami
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Dekorasi animasi -->
<div class="decoration-icon decoration-1">✈️</div>
<div class="decoration-icon decoration-2">🌟</div>
@endsection