<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function list()
    {
        return view('admin.users.list', [
            'users' => User::where('role', 'user')->get(),
            'petugas' => User::where('role', 'petugas')->get(),
        ]);
    }

    // 🆕 HALAMAN CREATE PETUGAS
    public function createPetugas()
    {
        return view('admin.users.create-petugas');
    }

    // SIMPAN PETUGAS
    public function storePetugas(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
        ]);

        return redirect()->route('admin.users.list')
            ->with('success', 'Petugas berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri');
        }

        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus');
    }
}
