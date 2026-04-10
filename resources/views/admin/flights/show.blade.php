@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h3>Detail Penerbangan</h3>
        </div>
        <div class="card-body">
            <h4>{{ $flight->nama_pesawat }}</h4>
            <p>Maskapai: {{ $flight->maskapai }}</p>
            <p>Rute: {{ $flight->rute_asal }} → {{ $flight->rute_tujuan }}</p>
            <p>Tanggal: {{ date('d F Y', strtotime($flight->tanggal_keberangkatan)) }}</p>
            <p>Jam: {{ $flight->jam_keberangkatan }}</p>
            <p>Harga: Rp {{ number_format($flight->harga, 0, ',', '.') }}</p>
            <p>Stok: {{ $flight->stok }} kursi</p>
            
            <form action="{{ route('user.payment.add', $flight) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <label>Jumlah Tiket:</label>
                        <input type="number" name="qty" min="1" max="{{ $flight->stok }}" value="1" class="form-control">
                    </div>
                    <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-primary">Tambah ke Payment</button>
                        <a href="{{ route('flights.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection