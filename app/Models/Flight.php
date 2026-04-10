<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Flight extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pesawat',
        'maskapai',
        'rute_asal',
        'rute_tujuan',
        'tanggal_keberangkatan',
        'jam_keberangkatan',
        'gambar',
        'harga',
        'deskripsi',
        'stok'
    ];

    // Accessor untuk format tanggal Indonesia
    public function getTanggalFormattedAttribute()
    {
        if (!$this->tanggal_keberangkatan) return '-';
        return Carbon::parse($this->tanggal_keberangkatan)->translatedFormat('l, d F Y');
    }

    // Accessor untuk format jam
    public function getJamFormattedAttribute()
    {
        if (!$this->jam_keberangkatan) return '-';
        return Carbon::parse($this->jam_keberangkatan)->format('H:i');
    }

    // Accessor untuk rute lengkap
    public function getRuteLengkapAttribute()
    {
        return $this->rute_asal . ' → ' . $this->rute_tujuan;
    }

    // Scope untuk filter pencarian
    public function scopeFilter($query, $request)
    {
        if ($request->filled('rute_asal')) {
            $query->where('rute_asal', 'like', '%' . $request->rute_asal . '%');
        }

        if ($request->filled('rute_tujuan')) {
            $query->where('rute_tujuan', 'like', '%' . $request->rute_tujuan . '%');
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_keberangkatan', $request->tanggal);
        }

        if ($request->filled('maskapai')) {
            $query->where('maskapai', $request->maskapai);
        }

        return $query;
    }

    // Ambil daftar unik bandara asal
    public static function getUniqueAsal()
    {
        return self::select('rute_asal')->distinct()->orderBy('rute_asal')->pluck('rute_asal');
    }

    // Ambil daftar unik bandara tujuan
    public static function getUniqueTujuan()
    {
        return self::select('rute_tujuan')->distinct()->orderBy('rute_tujuan')->pluck('rute_tujuan');
    }

    // Ambil daftar unik maskapai
    public static function getUniqueMaskapai()
    {
        return self::select('maskapai')->distinct()->orderBy('maskapai')->pluck('maskapai');
    }
}