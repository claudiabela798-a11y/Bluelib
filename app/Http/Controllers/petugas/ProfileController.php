<?php

namespace App\Http\Controllers\Petugas;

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

        return view('petugas.profile', [
            'user' => $user,
            'dipinjam' => $user->peminjaman()->where('status', 'dipinjam')->count(),
            'denda' => $user->denda ?? 0,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi rules
        $rules = [
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ];

        // Password hanya wajib jika user mengisinya
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8';
        }

        $request->validate($rules);

        // Update username dan email
        $user->update([
            'username' => $request->username,
            'email'    => $request->email,
        ]);
        
        // Update password jika ada
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        // Update photo jika ada file baru
        if ($request->hasFile('photo')) {
            try {
                // Log photo info
                \Log::info('Uploading photo for user ' . $user->id);
                
                $file = $request->file('photo');
                \Log::info('File name: ' . $file->getClientOriginalName());
                \Log::info('File size: ' . $file->getSize());
                
                // Hapus foto lama jika ada
                if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                    \Log::info('Deleting old photo: ' . $user->photo);
                    Storage::disk('public')->delete($user->photo);
                }
                
                // Upload foto baru
                $path = $file->store('profile', 'public');
                \Log::info('New photo path: ' . $path);
                
                // Update user
                $user->photo = $path;
                $user->save();
                
                \Log::info('Photo saved to database: ' . $user->photo);
            } catch (\Exception $e) {
                \Log::error('Photo upload error: ' . $e->getMessage());
                return redirect()->route('petugas.profile')
                    ->with('error', 'Gagal upload foto: ' . $e->getMessage());
            }
        }

        // Refresh auth user dari database
        $user = $user->fresh();
        Auth::setUser($user);

        // Redirect back to the correct profile area (petugas or admin)
        $prefix = request()->segment(1) ?? 'petugas';
        return redirect()->route($prefix . '.profile')->with('success', 'Profil berhasil diperbarui');
    }
}