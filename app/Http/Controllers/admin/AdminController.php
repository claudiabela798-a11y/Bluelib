<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Book;
use App\Models\Peminjaman;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUser = User::where('role', 'user')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalBuku = Book::count();
        $pinjamBulanIni = Peminjaman::whereMonth('tanggal_pinjam', now()->month)->count();

        $aktivitas = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUser',
            'totalPetugas',
            'totalBuku',
            'pinjamBulanIni',
            'aktivitas'
        ));
    }
}
