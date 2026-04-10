<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Riwayat pemesanan user
    public function history()
    {
        $bookings = Booking::with('flight')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('user.bookings.history', compact('bookings'));
    }
    
    // Detail pemesanan
    public function detail(Booking $booking)
    {
        if ($booking->user_id != Auth::id() && Auth::user()->role != 'admin') {
            abort(403);
        }
        
        return view('user.bookings.detail', compact('booking'));
    }
    
    // Halaman pembayaran (upload bukti)
    public function payment(Booking $booking)
    {
        if ($booking->user_id != Auth::id()) {
            abort(403);
        }
        
        return view('user.bookings.payment', compact('booking'));
    }
    
    // Konfirmasi pembayaran (upload bukti)
    public function confirmPayment(Request $request, Booking $booking)
    {
        if ($booking->user_id != Auth::id()) {
            abort(403);
        }
        
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        $path = $request->file('payment_proof')->store('payment_proofs', 'public');
        
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'paid',
            'payment_date' => now(),
            'payment_proof' => $path,
        ]);
        
        return redirect()->route('user.bookings.detail', $booking->id)
            ->with('success', '✅ Pembayaran berhasil dikonfirmasi! Status: SUCCESS');
    }
}