<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Denda;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->has('q') && !empty($request->q)) {
            $query->where('judul', 'like', '%' . $request->q . '%')
                  ->orWhere('penulis', 'like', '%' . $request->q . '%');
        } else {
            $query->latest()->take(5);
        }

        $books = $query->get();

        $info = [
            'total_buku' => Book::count(),
            'jam_buka'   => '08.00 - 16.00',
            'hari_buka'  => 'Senin - Jumat',
        ];

        // AMBIL TOTAL DENDA USER YANG BELUM BAYAR
        $denda = Denda::whereHas('peminjaman', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'Belum Lunas')->sum('denda');

        // ✅ AMBIL NOTIFIKASI DULU (collection)
        $notifikasis = Notifikasi::where('user_id', auth()->id())
                    ->where('status', 'belum_dibaca')
                    ->where('judul', 'Peringatan Denda')
                    ->latest()
                    ->get();

        // 🔥 KEMUDIAN UPDATE STATUS (integer)
        Notifikasi::where('user_id', auth()->id())
            ->where('status', 'belum_dibaca')
            ->where('judul', 'Peringatan Denda')
            ->update(['status' => 'sudah_dibaca']);

        return view('homepage', compact('books', 'info', 'denda', 'notifikasis'));
    }
}