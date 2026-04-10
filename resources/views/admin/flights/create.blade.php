@extends('layouts.app')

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
    
    .btn-save {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
        font-weight: bold;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
    }
</style>

<div class="container py-4">
    <div class="form-container">
        <h2 class="mb-4 text-center" style="color: #2c3e50;">
            <i class="fas fa-plus-circle"></i> Tambah Jadwal Penerbangan
        </h2>
        
        <form action="{{ route('admin.flights.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">✈️ Nama Pesawat <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pesawat" class="form-control" required placeholder="Contoh: Boeing 737-800NG">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">🏢 Maskapai <span class="text-danger">*</span></label>
                    <input type="text" name="maskapai" class="form-control" required placeholder="Contoh: Garuda Indonesia">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">📍 Bandara Asal (Keberangkatan) <span class="text-danger">*</span></label>
                    <input type="text" name="rute_asal" class="form-control" required placeholder="Contoh: Jakarta (CGK) - Soekarno Hatta">
                    <small class="text-muted">Masukkan nama bandara lengkap</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">📍 Bandara Tujuan <span class="text-danger">*</span></label>
                    <input type="text" name="rute_tujuan" class="form-control" required placeholder="Contoh: Bali (DPS) - Ngurah Rai">
                    <small class="text-muted">Masukkan nama bandara lengkap</small>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">📅 Tanggal Keberangkatan <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_keberangkatan" class="form-control" required min="{{ date('Y-m-d') }}">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">⏰ Jam Keberangkatan <span class="text-danger">*</span></label>
                    <input type="time" name="jam_keberangkatan" class="form-control" required>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">💰 Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga" class="form-control" required placeholder="Contoh: 1200000">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">💺 Stok Kursi <span class="text-danger">*</span></label>
                    <input type="number" name="stok" class="form-control" required placeholder="Contoh: 50" min="1">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">🖼️ Gambar (opsional)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">Format: JPG, PNG, JPEG. Maks 2MB</small>
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">📝 Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" class="form-control" rows="3" required placeholder="Fasilitas dan informasi lainnya..."></textarea>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-save text-white">
                    <i class="fas fa-save"></i> Simpan Jadwal
                </button>
                <a href="{{ route('admin.flights.admin') }}" class="btn btn-secondary rounded-3">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection