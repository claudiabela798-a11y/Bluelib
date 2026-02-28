<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Koleksi;
use Illuminate\Support\Facades\Auth;

class KoleksiController extends Controller
{
    // Tampilkan halaman koleksi user
    public function index()
    {
        // Ambil koleksi dengan relasi buku, pastikan hanya yang valid (buku tidak null)
        $koleksi = Koleksi::with('buku')
            ->where('user_id', Auth::id())
            ->whereHas('buku') // Tambahan: Pastikan buku ada (hindari relasi null)
            ->get();

        return view('koleksisaya', compact('koleksi'));
    }

    // Simpan buku ke koleksi
    public function store($bukuId)
    {
        $userId = Auth::id();

        // Cek apakah sudah ada
        if (Koleksi::where('user_id', $userId)->where('buku_id', $bukuId)->exists()) {
            return back()->with('info', 'Buku sudah ada di koleksi');
        }

        // Buat koleksi baru
        Koleksi::create([
            'user_id' => $userId,
            'buku_id' => $bukuId,
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan ke koleksi');
    }

    // Hapus buku dari koleksi
    public function destroy($id)
    {
        $koleksi = Koleksi::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $koleksi->delete();

        return back()->with('success', 'Buku berhasil dihapus dari koleksi');
    }

    // Method debug (opsional; hapus jika tidak perlu)
    public function koleksiSaya()
    {
        $koleksi = Koleksi::with('buku')->where('user_id', auth()->id())->get();
        dd($koleksi->toArray()); // Untuk debug data
    }
}