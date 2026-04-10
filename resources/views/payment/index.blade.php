@extends('layouts.app')

@section('title', 'Payment')

@section('content')
<div class="container">
    <h1>Halaman Payment</h1>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    @php
        $payments = App\Models\Payment::with('flight')->where('user_id', auth()->id())->get();
        $total = $payments->sum(function($item) {
            return $item->flight->harga * $item->qty;
        });
    @endphp
    
    @if($payments->isEmpty())
        <div class="alert alert-info">Payment kosong. <a href="{{ route('flights.index') }}">Pesan tiket</a></div>
    @else
        <table class="table table-bordered">
            <thead>
                <tr><th>Pesawat</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                <tr>
                    <td>{{ $payment->flight->nama_pesawat }}</td>
                    <td>Rp {{ number_format($payment->flight->harga, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('user.payment.update', $payment) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="number" name="qty" value="{{ $payment->qty }}" min="1" style="width:60px;">
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </form>
                    </td>
                    <td>Rp {{ number_format($payment->flight->harga * $payment->qty, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('user.payment.remove', $payment) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><th colspan="3">Total</th><th>Rp {{ number_format($total, 0, ',', '.') }}</th><th></th></tr>
            </tfoot>
        </table>
        
        <form action="{{ route('user.payment.checkout') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Metode Pembayaran:</label>
                <select name="metode_pembayaran" class="form-control" required>
                    <option value="transfer">Transfer Bank</option>
                    <option value="tunai">Tunai</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Checkout</button>
        </form>
    @endif
</div>
@endsection