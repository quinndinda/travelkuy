<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Booking;
use App\Models\User;
use App\Models\Destinasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    // Dashboard Admin
    public function dashboard()
    {
        $totalFlights = Flight::count();
        $totalBookings = Booking::count();
        $totalUsers = User::count();
        $totalDestinasi = Destinasi::count();
        
        // Total pendapatan
        $totalRevenue = 0;
        if (Schema::hasColumn('bookings', 'total_price')) {
            $totalRevenue = Booking::where('status', 'completed')->sum('total_price');
        } else {
            $totalRevenue = Booking::where('status', 'completed')->sum(DB::raw('harga * qty'));
        }
        
        // Booking terbaru
        $recentBookings = Booking::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalFlights', 
            'totalBookings', 
            'totalUsers',
            'totalDestinasi',
            'totalRevenue',
            'recentBookings'
        ));
    }

    // ========== MANAJEMEN DESTINASI POPULER ==========
    public function destinasiIndex()
    {
        $destinasi = Destinasi::orderBy('id')->paginate(10);
        return view('admin.destinasi.index', compact('destinasi'));
    }

    public function destinasiCreate()
    {
        return view('admin.destinasi.create');
    }

    public function destinasiStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'rating' => 'required|numeric|min:0|max:5',
            'icon' => 'nullable|string',
        ]);

        Destinasi::create([
            'nama' => $request->nama,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'rating' => $request->rating,
            'icon' => $request->icon ?? 'fa-umbrella-beach',
        ]);

        return redirect()->route('admin.destinasi.index')->with('success', 'Destinasi berhasil ditambahkan!');
    }

    public function destinasiEdit($id)
    {
        $destinasi = Destinasi::findOrFail($id);
        return view('admin.destinasi.edit', compact('destinasi'));
    }

    public function destinasiUpdate(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'rating' => 'required|numeric|min:0|max:5',
            'icon' => 'nullable|string',
        ]);

        $destinasi = Destinasi::findOrFail($id);
        $destinasi->update([
            'nama' => $request->nama,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'rating' => $request->rating,
            'icon' => $request->icon ?? $destinasi->icon,
        ]);

        return redirect()->route('admin.destinasi.index')->with('success', 'Destinasi berhasil diperbarui!');
    }

    public function destinasiDestroy($id)
    {
        $destinasi = Destinasi::findOrFail($id);
        $destinasi->delete();

        return redirect()->route('admin.destinasi.index')->with('success', 'Destinasi berhasil dihapus!');
    }

    // ========== MANAJEMEN BOOKING ==========
    public function bookings()
    {
        $bookings = Booking::with('user', 'flight')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function bookingDetail(Booking $booking)
    {
        $booking->load('user', 'flight');
        return view('admin.bookings.detail', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,completed,cancelled'
        ]);
        
        $booking->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Status pemesanan berhasil diperbarui!');
    }
}