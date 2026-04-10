@extends('layouts.app')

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
    
    .badge-stok {
        background: linear-gradient(135deg, #5dade2, #3498db);
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
    }
</style>

<div class="container py-4">
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 style="color: #2c3e50;">
                <i class="fas fa-plane"></i> Kelola Jadwal Penerbangan
            </h2>
            <a href="{{ route('admin.flights.create') }}" class="btn btn-add text-white">
                <i class="fas fa-plus"></i> Tambah Jadwal
            </a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif
        
        @if($flights->count() == 0)
            <div class="text-center py-5">
                <i class="fas fa-calendar-times" style="font-size: 60px; color: #bdc3c7;"></i>
                <h4 class="mt-3">Belum ada jadwal penerbangan</h4>
                <p class="text-muted">Klik tombol "Tambah Jadwal" untuk menambahkan penerbangan</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-custom table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pesawat / Maskapai</th>
                            <th>Rute</th>
                            <th>Tanggal & Jam</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($flights as $flight)
                        <tr>
                            <td>{{ $flight->id }}</td>
                            <td>
                                <strong>{{ $flight->nama_pesawat }}</strong><br>
                                <small class="text-muted">{{ $flight->maskapai }}</small>
                            </td>
                            <td>
                                <small>
                                    {{ $flight->rute_asal }}<br>
                                    <i class="fas fa-arrow-down"></i> {{ $flight->rute_tujuan }}
                                </small>
                            </td>
                            <td>
                                <small>
                                    {{ $flight->tanggal_formatted }}<br>
                                    <i class="far fa-clock"></i> {{ $flight->jam_formatted }}
                                </small>
                            </td>
                            <td>Rp {{ number_format($flight->harga, 0, ',', '.') }}</td>
                            <td><span class="badge-stok">{{ $flight->stok }} kursi</span></td>
                            <td>
                                <a href="{{ route('admin.flights.edit', $flight) }}" class="btn btn-warning btn-sm rounded-3">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.flights.destroy', $flight) }}" method="POST" style="display:inline-block;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm rounded-3" onclick="return confirm('Yakin hapus jadwal ini?')">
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
                {{ $flights->links() }}
            </div>
        @endif
    </div>
</div>
@endsection