@extends('layouts.app')

@section('title', 'Tambah Destinasi')

@section('content')
<style>
    /* Wrapper untuk memusatkan card */
    .create-wrapper {
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }
    
    .form-container {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(52, 152, 219, 0.15);
        padding: 45px;
        width: 100%;
        max-width: 1300px;
        margin: 0 auto;
        transition: transform 0.3s;
    }
    
    .form-container:hover {
        transform: translateY(-5px);
    }
    
    .form-label {
        color: #2c3e50;
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 8px;
    }
    
    .form-control, .form-select {
        border: 2px solid #d4eaff;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 1rem;
        transition: all 0.3s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #5dade2;
        box-shadow: 0 0 0 3px rgba(93, 173, 226, 0.2);
        outline: none;
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        border: none;
        border-radius: 12px;
        padding: 14px 40px;
        font-weight: bold;
        font-size: 1rem;
        transition: all 0.3s;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
    }
    
    .btn-cancel {
        background: linear-gradient(135deg, #95a5a6, #7f8c8d);
        border: none;
        border-radius: 12px;
        padding: 14px 40px;
        font-weight: bold;
        font-size: 1rem;
        transition: all 0.3s;
        color: white;
        margin-left: 15px;
    }
    
    .btn-cancel:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(127, 140, 141, 0.4);
    }
    
    /* Header styling */
    .form-header {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 2px solid #d4eaff;
    }
    
    .form-header i {
        font-size: 60px;
        color: #3498db;
        margin-bottom: 10px;
    }
    
    .form-header h2 {
        color: #2c3e50;
        font-weight: bold;
        margin: 0;
        font-size: 2rem;
    }
    
    .form-header p {
        color: #5dade2;
        margin-top: 8px;
        font-size: 0.95rem;
    }
    
    /* Layout 2 kolom untuk field tertentu */
    .two-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .two-columns {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
    
    @media (max-width: 768px) {
        .create-wrapper {
            padding: 1rem;
            min-height: calc(100vh - 150px);
        }
        
        .form-container {
            padding: 25px;
            max-width: 100%;
        }
        
        .form-header h2 {
            font-size: 1.5rem;
        }
        
        .form-header i {
            font-size: 45px;
        }
        
        .btn-save, .btn-cancel {
            padding: 10px 25px;
        }
    }
</style>

<div class="create-wrapper">
    <div class="form-container">
        <div class="form-header">
            <i class="fas fa-plus-circle"></i>
            <h2>Tambah Destinasi Populer</h2>
            <p>Isi form berikut untuk menambahkan destinasi baru</p>
        </div>
        
        <form action="{{ route('admin.destinasi.store') }}" method="POST">
            @csrf
            
            <div class="two-columns">
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-map-marker-alt"></i> Nama Destinasi <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="nama" class="form-control" required placeholder="Contoh: Bali">
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-location-dot"></i> Lokasi <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="lokasi" class="form-control" required placeholder="Contoh: Denpasar, Bali">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">
                    <i class="fas fa-align-left"></i> Deskripsi <span class="text-danger">*</span>
                </label>
                <textarea name="deskripsi" class="form-control" rows="4" required placeholder="Deskripsi destinasi..."></textarea>
            </div>
            
            <div class="two-columns">
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-money-bill-wave"></i> Harga (Rp) <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="harga" class="form-control" required placeholder="Contoh: 850000">
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fas fa-star"></i> Rating (1-5) <span class="text-danger">*</span>
                    </label>
                    <input type="number" step="0.1" name="rating" class="form-control" required placeholder="Contoh: 4.8">
                </div>
            </div>
            
            <div class="text-center mt-4 pt-2">
                <button type="submit" class="btn btn-save text-white">
                    <i class="fas fa-save"></i> Simpan Destinasi
                </button>
                <a href="{{ route('admin.destinasi.index') }}" class="btn btn-cancel">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection