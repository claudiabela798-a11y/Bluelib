<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // REGISTER
    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login');
    }

    // LOGIN
    public function showLogin()
    {
        return view('login');
    }

    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($role === 'petugas') {
                return redirect()->route('petugas.dashboard');
            } else {
                return redirect()->route('homepage');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // DETAIL BUKU
    public function detailBuku($id)
{
    $buku = Book::with([
        'kategori',
        'ulasan.user',
        'ulasan.likes'
    ])->findOrFail($id);

    $user = auth()->user();
    $sudahPinjam = false;
    $sudahUlas = false;

    if ($user) {
        $sudahPinjam = $user->peminjaman()
            ->where('buku_id', $buku->id)
            ->where('status', 'selesai')
            ->exists();

        $sudahUlas = $buku->ulasan()
            ->where('user_id', $user->id)
            ->exists();
    }

    return view('bukudetail', compact(
        'buku',
        'sudahPinjam',
        'sudahUlas'
    ));
}
}