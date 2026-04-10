<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FlightController extends Controller
{
    // Halaman daftar tiket untuk pembeli (dengan pencarian)
    public function index(Request $request)
    {
        $flights = Flight::filter($request)->orderBy('tanggal_keberangkatan')->paginate(10);
        
        // Data untuk dropdown filter
        $bandaraAsal = Flight::getUniqueAsal();
        $bandaraTujuan = Flight::getUniqueTujuan();
        $maskapaiList = Flight::getUniqueMaskapai();
        
        return view('flights.index', compact('flights', 'bandaraAsal', 'bandaraTujuan', 'maskapaiList'));
    }

    // Halaman detail tiket
    public function show(Flight $flight)
    {
        return view('flights.show', compact('flight'));
    }

    // ========== ADMIN AREA ==========
    // Daftar tiket untuk admin
    public function adminIndex()
    {
        $flights = Flight::orderBy('tanggal_keberangkatan', 'desc')->paginate(10);
        return view('admin.flights.index', compact('flights'));
    }

    // Form tambah tiket
    public function create()
    {
        return view('admin.flights.create');
    }

    // Simpan tiket baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pesawat' => 'required|string|max:255',
            'maskapai' => 'required|string|max:255',
            'rute_asal' => 'required|string|max:255',
            'rute_tujuan' => 'required|string|max:255',
            'tanggal_keberangkatan' => 'required|date|after_or_equal:today',
            'jam_keberangkatan' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'stok' => 'required|integer|min:1',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('flights', 'public');
            $validated['gambar'] = $path;
        }

        Flight::create($validated);

        return redirect()->route('admin.flights.admin')
            ->with('success', 'Tiket berhasil ditambahkan.');
    }

    // Form edit tiket
    public function edit(Flight $flight)
    {
        return view('admin.flights.edit', compact('flight'));
    }

    // Update tiket
    public function update(Request $request, Flight $flight)
    {
        $validated = $request->validate([
            'nama_pesawat' => 'required|string|max:255',
            'maskapai' => 'required|string|max:255',
            'rute_asal' => 'required|string|max:255',
            'rute_tujuan' => 'required|string|max:255',
            'tanggal_keberangkatan' => 'required|date|after_or_equal:today',
            'jam_keberangkatan' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'stok' => 'required|integer|min:1',
        ]);

        if ($request->hasFile('gambar')) {
            if ($flight->gambar) {
                Storage::disk('public')->delete($flight->gambar);
            }
            $path = $request->file('gambar')->store('flights', 'public');
            $validated['gambar'] = $path;
        }

        $flight->update($validated);

        return redirect()->route('admin.flights.admin')
            ->with('success', 'Tiket berhasil diperbarui.');
    }

    // Hapus tiket
    public function destroy(Flight $flight)
    {
        if ($flight->gambar) {
            Storage::disk('public')->delete($flight->gambar);
        }
        $flight->delete();

        return redirect()->route('admin.flights.admin')
            ->with('success', 'Tiket berhasil dihapus.');
    }
}