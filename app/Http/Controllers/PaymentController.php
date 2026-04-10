<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Menambahkan tiket (pemesanan awal)
    public function add(Request $request, Flight $flight)
    {
        $request->validate([
            'qty' => 'required|integer|min:1|max:' . $flight->stok,
            'payment_method' => 'required|in:bca,cash',
            'total_price' => 'required|numeric',
        ]);

        $booking = Booking::create([
            'booking_code' => 'TRV-' . strtoupper(uniqid()),
            'user_id' => Auth::id(),
            'flight_id' => $flight->id,
            'qty' => $request->qty,
            'total_price' => $request->total_price,
            'status' => 'pending',
            'payment_status' => 'pending', // Masih pending sampai bayar
            'payment_method' => $request->payment_method,
            'customer_name' => Auth::user()->name,
            'customer_email' => Auth::user()->email,
        ]);
        
        $flight->decrement('stok', $request->qty);
        
        return redirect()->route('user.bookings.detail', $booking->id)
            ->with('success', 'Pemesanan berhasil! Silakan lakukan pembayaran.');
    }
    
    // Konfirmasi pembayaran (upload bukti)
    public function confirmPayment(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        // Upload bukti pembayaran
        $path = $request->file('payment_proof')->store('payment_proofs', 'public');
        
        // Update status menjadi SUCCESS
        $booking->update([
            'payment_status' => 'paid', // SUCCESS
            'status' => 'paid', // Status pemesanan juga jadi paid
            'payment_date' => now(),
            'payment_proof' => $path,
        ]);
        
        return redirect()->route('user.bookings.detail', $booking->id)
            ->with('success', '✅ Pembayaran berhasil dikonfirmasi! Status: SUCCESS');
    }
    
    // Untuk pembayaran TUNAI (langsung success)
    public function cashPayment(Booking $booking)
    {
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'paid',
            'payment_date' => now(),
        ]);
        
        return redirect()->route('user.bookings.detail', $booking->id)
            ->with('success', '✅ Pembayaran TUNAI berhasil! Status: SUCCESS');
    }
}