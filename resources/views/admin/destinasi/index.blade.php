@extends('layouts.app')

@section('title', 'Kelola Destinasi')

@section('content')
<style>
    .table-container {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(52, 152, 219, 0.15);
        padding: 25px;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
    }
    
    .table-custom {
        border-radius: 20px;
        overflow: hidden;
    }
    
    .table-custom thead {
        background: linear-gradient(135deg, #a8d8ff, #cce7ff);
    }
    
    .badge-rating {
        background: linear-gradient(135deg, #ffd700, #ffed4a);
        color: #856404;
        padding: 5px 10px;
        border-radius: 20px;
    }
</style>

<div class="container py-4">
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 style="color: #2c3e50;">
                <i class="fas fa-map-marked-alt"></i> Kelola Destinasi Populer
            </h2>
            <a href="{{ route('admin.destinasi.create') }}" class="btn btn-add text-white">
                <i class="fas fa-plus"></i> Tambah Destinasi
            </a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif
        
        @if($destinasi->count() == 0)
            <div class="text-center py-5">
                <i class="fas fa-map-marked-alt" style="font-size: 60px; color: #bdc3c7;"></i>
                <h4 class="mt-3">Belum ada data destinasi</h4>
                <p class="text-muted">Klik tombol "Tambah Destinasi" untuk menambahkan destinasi populer</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-custom table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ikon</th>
                            <th>Nama Destinasi</th>
                            <th>Lokasi</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Rating</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($destinasi as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td class="fw-bold">{{ $item->nama }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ Str::limit($item->deskripsi, 40) }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td><span class="badge-rating">⭐ {{ $item->rating }}</span></td>
                            <td>
                                <a href="{{ route('admin.destinasi.edit', $item->id) }}" class="btn btn-warning btn-sm rounded-3">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.destinasi.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm rounded-3" onclick="return confirm('Yakin hapus destinasi {{ $item->nama }}?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $destinasi->links() }}
            </div>
        @endif
    </div>
</div>
@endsection