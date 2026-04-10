@extends('layouts.app')

@section('title', 'Edit Destinasi')

@section('content')
<style>
    .form-container {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(52, 152, 219, 0.15);
        padding: 30px;
    }
    
    .form-label {
        color: #2c3e50;
        font-weight: 600;
    }
    
    .form-control, .form-select {
        border: 2px solid #d4eaff;
        border-radius: 12px;
        padding: 10px 15px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #5dade2;
        box-shadow: 0 0 0 3px rgba(93, 173, 226, 0.2);
    }
    
    .btn-update {
        background: linear-gradient(135deg, #3498db, #2980b9);
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
        font-weight: bold;
    }
    
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(52, 152, 219, 0.4);
    }
</style>

<div class="container py-4">
    <div class="form-container">
        <h2 class="mb-4 text-center" style="color: #2c3e50;">
            <i class="fas fa-edit"></i> Edit Destinasi: {{ $destinasi->nama }}
        </h2>
        
        <form action="{{ route('admin.destinasi.update', $destinasi->id) }}" method="POST">
            @csrf @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Destinasi <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $destinasi->nama) }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $destinasi->lokasi) }}" required>
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi', $destinasi->deskripsi) }}</textarea>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga', $destinasi->harga) }}" required>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">Rating (1-5) <span class="text-danger">*</span></label>
                    <input type="number" step="0.1" name="rating" class="form-control" value="{{ old('rating', $destinasi->rating) }}" required>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">Ikon Font Awesome <span class="text-danger">*</span></label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon', $destinasi->icon) }}" required>
                    <small class="text-muted">Contoh: fa-umbrella-beach, fa-mountain, fa-fish, dll</small>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-update text-white">
                    <i class="fas fa-save"></i> Update Destinasi
                </button>
                <a href="{{ route('admin.destinasi.index') }}" class="btn btn-secondary rounded-3">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection