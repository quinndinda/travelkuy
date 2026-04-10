<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProfileController extends Controller
{
    // Tampilkan profil
    public function show()
    {
        $user = Auth::user();
        return view('user.profile.show', compact('user'));
    }
    
    // Form edit profil
    public function edit()
    {
        $user = Auth::user();
        $isEditing = true;
        return view('user.profile.show', compact('user', 'isEditing'));
    }
    
    // Update profil
    public function update(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Validasi
            $rules = [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
            ];
            
            if ($request->filled('password')) {
                $rules['password'] = 'required|min:8|confirmed';
            }
            
            $request->validate($rules);
            
            // Update data menggunakan Query Builder (lebih aman)
            $updateData = [
                'name' => $request->name,
                'email' => $request->email,
            ];
            
            // Cek apakah kolom phone ada
            if (Schema::hasColumn('users', 'phone')) {
                $updateData['phone'] = $request->phone;
            }
            
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }
            
            // Update menggunakan DB
            DB::table('users')
                ->where('id', $user->id)
                ->update($updateData);
            
            return redirect()->route('user.profile')
                ->with('success', '✅ Profil berhasil diperbarui!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }
}