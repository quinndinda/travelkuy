@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">🛒 Keranjang Belanja</h1>
            <p class="text-muted">Tinjau tiket sebelum checkout.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($carts->count() > 0)
        <div class="table-responsive mb-4 shadow-sm rounded">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tiket</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carts as $cart)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $cart->flight->nama_pesawat }}</div>
                                <small class="text-muted">{{ Str::limit($cart->flight->deskripsi, 80) }}</small>
                            </td>
                            <td>Rp {{ number_format($cart->flight->harga, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.update', $cart) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <div class="input-group" style="width: 120px;">
                                        <input type="number" name="qty" value="{{ $cart->qty }}" min="1" max="{{ $cart->flight->stok }}" class="form-control form-control-sm">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">OK</button>
                                    </div>
                                </form>
                            </td>
                            <td>Rp {{ number_format($cart->flight->harga * $cart->qty, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $cart) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus item ini dari keranjang?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row">
            <div class="col-lg-6 mb-3">
                <a href="{{ route('flights.index') }}" class="btn btn-outline-primary w-100">← Lanjut Belanja</a>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Ringkasan Pembayaran</h5>
                        <p class="fs-4 text-success">Rp {{ number_format($total, 0, ',', '.') }}</p>
                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="metode" class="form-label">Metode Pembayaran</label>
                                <select name="metode_pembayaran" id="metode" class="form-select @error('metode_pembayaran') is-invalid @enderror" required>
                                    <option value="">-- Pilih Metode --</option>
                                    <option value="transfer" {{ old('metode_pembayaran') == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                    <option value="tunai" {{ old('metode_pembayaran') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                                    <option value="qris" {{ old('metode_pembayaran') == 'qris' ? 'selected' : '' }}>QRIS</option>
                                </select>
                                @error('metode_pembayaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Proses Pesanan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <h4>Keranjang Anda Kosong</h4>
            <p>Tambah tiket ke keranjang terlebih dahulu untuk memproses pesanan.</p>
            <a href="{{ route('flights.index') }}" class="btn btn-primary btn-lg">✈️ Cari Tiket</a>
        </div>
    @endif
</div>
@endsection
