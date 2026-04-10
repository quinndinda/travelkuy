@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<style>
    .profile-container {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(52, 152, 219, 0.15);
        padding: 30px;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .profile-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #d4eaff;
    }
    
    .profile-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #a8d8ff, #cce7ff);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }
    
    .profile-icon i {
        font-size: 50px;
        color: #3498db;
    }
    
    .info-card {
        background: linear-gradient(135deg, #e3f2fd, #d4eaff);
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .info-label {
        font-weight: 600;
        color: #2c3e50;
        width: 120px;
        display: inline-block;
    }
    
    .btn-edit {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        border: none;
        border-radius: 12px;
        padding: 10px 25px;
        font-weight: bold;
    }
    
    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
    }
    
    .form-control {
        border: 2px solid #d4eaff;
        border-radius: 12px;
        padding: 10px 15px;
    }
    
    .form-control:focus {
        border-color: #5dade2;
        box-shadow: 0 0 0 3px rgba(93, 173, 226, 0.2);
    }
</style>

<div class="container py-4">
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <h2 style="color: #2c3e50;">Profil Saya</h2>
            <p class="text-muted">Kelola informasi akun Anda</p>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
        @endif
        
        @if(isset($isEditing) && $isEditing)
            <!-- Form Edit Profil -->
            <form action="{{ route('user.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="info-card">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">No. Telepon (Opsional)</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}" placeholder="Contoh: 081234567890">
                    </div>
                </div>
                
                <div class="info-card">
                    <h5 class="mb-3"><i class="fas fa-lock"></i> Ganti Password</h5>
                    <div class="mb-3">
                        <label class="form-label">Password Baru (kosongkan jika tidak ingin mengganti)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary rounded-3">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('user.profile') }}" class="btn btn-secondary rounded-3">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        @else
            <!-- Tampilan Profil -->
            <div class="info-card">
                <p><span class="info-label"><i class="fas fa-user"></i> Nama:</span> {{ $user->name }}</p>
                <p><span class="info-label"><i class="fas fa-envelope"></i> Email:</span> {{ $user->email }}</p>
                <p><span class="info-label"><i class="fas fa-phone"></i> Telepon:</span> {{ $user->phone ?? 'Belum diisi' }}</p>
                <p><span class="info-label"><i class="fas fa-calendar"></i> Bergabung:</span> {{ $user->created_at->format('d F Y') }}</p>
                <p><span class="info-label"><i class="fas fa-tag"></i> Role:</span> 
                    @if($user->role == 'admin')
                        <span class="badge bg-primary">Administrator</span>
                    @else
                        <span class="badge bg-info">Member</span>
                    @endif
                </p>
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('user.profile.edit') }}" class="btn btn-edit text-white">
                    <i class="fas fa-edit"></i> Edit Profil
                </a>
            </div>
        @endif
    </div>
</div>
@endsection