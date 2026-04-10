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
    
    .current-image {
        border-radius: 15px;
        border: 2px solid #d4eaff;
        padding: 10px;
        background: white;
    }
</style>

<div class="container py-4">
    <div class="form-container">
        <h2 class="mb-4 text-center" style="color: #2c3e50;">
            <i class="fas fa-edit"></i> Edit Tiket: {{ $flight->nama_pesawat }}
        </h2>
        
        <form action="{{ route('admin.flights.update', $flight) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">✈️ Nama Pesawat</label>
                    <input type="text" name="nama_pesawat" class="form-control" value="{{ old('nama_pesawat', $flight->nama_pesawat) }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">🏢 Maskapai</label>
                    <input type="text" name="maskapai" class="form-control" value="{{ old('maskapai', $flight->maskapai) }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">📍 Rute Asal</label>
                    <input type="text" name="rute_asal" class="form-control" value="{{ old('rute_asal', $flight->rute_asal) }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">📍 Rute Tujuan</label>
                    <input type="text" name="rute_tujuan" class="form-control" value="{{ old('rute_tujuan', $flight->rute_tujuan) }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">📅 Tanggal Keberangkatan</label>
                    <input type="date" name="tanggal_keberangkatan" class="form-control" value="{{ old('tanggal_keberangkatan', $flight->tanggal_keberangkatan) }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">⏰ Jam Keberangkatan</label>
                    <input type="time" name="jam_keberangkatan" class="form-control" value="{{ old('jam_keberangkatan', $flight->jam_keberangkatan) }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">💰 Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga', $flight->harga) }}" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">💺 Stok Kursi</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $flight->stok) }}" required>
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">📝 Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi', $flight->deskripsi) }}</textarea>
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">🖼️ Gambar</label>
                    @if($flight->gambar)
                        <div class="current-image mb-2">
                            <img src="{{ asset('storage/'.$flight->gambar) }}" width="150" class="rounded">
                            <p class="text-muted mt-1">Gambar saat ini</p>
                        </div>
                    @else
                        <span class="text-muted">Belum ada gambar</span>
                    @endif
                    <input type="file" name="gambar" class="form-control mt-2" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar. Format: JPG, PNG, JPEG. Maks 2MB</small>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-update text-white">
                    <i class="fas fa-save"></i> Update Tiket
                </button>
                <a href="{{ route('admin.flights.admin') }}" class="btn btn-secondary rounded-3">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection