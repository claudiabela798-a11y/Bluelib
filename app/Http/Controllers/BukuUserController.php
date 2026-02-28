<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;       // ← ini sesuai nama file model kamu
use App\Models\Peminjaman;
use App\Models\Koleksi;
use App\Models\Ulasan;

class BukuUserController extends Controller
{
    // 🔹 LIST BUKU
   public function index()
{
    $kategoriSelected = request('kategori') ?? 'all';
    $q = request('q');

    $books = Book::query();

    // Filter kategori jika bukan 'all'
    if($kategoriSelected != 'all') {
        $books->whereHas('kategori', function($k) use ($kategoriSelected) {
            $k->where('nama', $kategoriSelected);
        });
    }

    // Filter pencarian judul/penulis
    if($q) {
        $books->where(function($query) use ($q) {
            $query->where('judul', 'like', "%{$q}%")
                  ->orWhere('penulis', 'like', "%{$q}%");
        });
    }

    $books = $books->latest()->get();

    return view('koleksi', compact('books'));
}

    // 🔹 DETAIL BUKU
  public function show($id)
{
    $buku = Book::with('kategori', 'ulasan.user')->findOrFail($id);

    // Untuk tombol "Pinjam" (aktif)
$sudahPinjam = Peminjaman::where('user_id', auth()->id())
    ->where('buku_id', $id)
    ->whereIn('status', ['dipinjam', 'menunggu pengembalian', 'terlambat'])
    ->exists();

// 🔥 UNTUK TOMBOL "ULASAN" (sudah selesai)
$sudahSelesai = Peminjaman::where('user_id', auth()->id())
    ->where('buku_id', $id)
    ->where('status', 'selesai')
    ->exists();

$sudahKoleksi = Koleksi::where('user_id', auth()->id())
    ->where('buku_id', $id)
    ->exists();

$sudahUlas = Ulasan::where('user_id', auth()->id())
    ->where('buku_id', $id)
    ->exists();

// 🔥 CEK USER SEDANG MEMINJAM BUKU INI
$sedangDipinjam = Peminjaman::where('user_id', auth()->id())
    ->where('buku_id', $id)
    ->whereIn('status', ['menunggu', 'dipinjam', 'menunggu pengembalian', 'terlambat'])
    ->exists();

return view('bukudetail', compact(
    'buku',
    'sudahPinjam',
    'sudahSelesai',
    'sudahKoleksi',
    'sudahUlas',
    'sedangDipinjam'  // ← TAMBAHKAN INI!
));
}

    // ❤️ SIMPAN KE KOLEKSI (DATABASE)
    public function simpanKoleksi($id)
    {
        $user = Auth::user();

        $cek = Koleksi::where('user_id', $user->id)
            ->where('buku_id', $id)
            ->exists();

        if (!$cek) {
            Koleksi::create([
                'user_id' => $user->id,
                'buku_id' => $id,
            ]);
        }

        return back()->with('success', 'Buku berhasil ditambahkan ke koleksi!');
    }

    // 📖 KOLEKSI SAYA
    public function koleksiSaya()
    {
        $books = Book::whereIn(
            'id',
            Koleksi::where('user_id', Auth::id())->pluck('buku_id')
        )->get();

        return view('koleksisaya', compact('books'));
    }
}
