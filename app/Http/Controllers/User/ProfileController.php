<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Calculate total unpaid denda for this user
        // only include denda records that haven't been marked Lunas
        $totalDenda = \App\Models\Denda::whereHas('peminjaman', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->where('status', 'Belum Lunas')
        ->sum('denda');

        return view('profile', [
            'user' => $user,
            'dipinjam' => $user->peminjaman()->where('status', 'dipinjam')->count(),
            'denda' => $totalDenda,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,  // Tambahin unique check
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,       // Tambahin unique check
            'password' => 'nullable|string|min:8',  // Tambahin validasi password (opsional, min 8 char)
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Update data akun
        $user->username = $request->username;
        $user->email = $request->email;

        // Update password kalau diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Kalau ada foto baru
        if ($request->hasFile('photo')) {
            // Hapus foto lama kalau ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Simpan foto baru (nama random otomatis)
            $path = $request->file('photo')->store('profile', 'public');  // Kamu pake 'profile', bukan 'photos'—tetep pake ini

            $user->photo = $path;
        }

        $user->save();

        // 🔥 PENTING: Refresh session biar navbar langsung update
        Auth::setUser($user->fresh());

        return redirect()->route('profil')  // Ganti ke 'profile' sesuai route kamu, atau 'profil' kalau route name-nya itu
            ->with('success', 'Profil berhasil diperbarui');
    }
}