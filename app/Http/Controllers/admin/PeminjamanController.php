<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman; 
use App\Models\Denda;     
use App\Models\Book;
use Carbon\Carbon;
use App\Models\Notifikasi;

class PeminjamanController extends Controller
{
    /**
     * Tampilkan semua peminjaman
     */
    public function index()
    {
        $data = Peminjaman::with(['user','buku'])->get();

        foreach ($data as $peminjaman) {
            $peminjaman->hari_terlambat = $this->hitungHariTerlambat($peminjaman);
            $peminjaman->total_denda = $this->hitungDenda($peminjaman);
        }

        return view('admin.peminjaman.index', compact('data'));
    }

    /**
     * Hitung hari terlambat (LOGIKA TERPUSAT)
     */
    private function hitungHariTerlambat($peminjaman)
    {
        if (!$peminjaman->tanggal_kembali) {
            return 0;
        }
        
        $tanggalKembali = Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();
        $hariIni = now()->startOfDay();
        
        if ($hariIni->gt($tanggalKembali)) {
            return $hariIni->diffInDays($tanggalKembali);
        }
        
        return 0;
    }

    /**
     * Hitung denda (LOGIKA TERPUSAT)
     */
    private function hitungDenda($peminjaman)
    {
        $hariTerlambat = $this->hitungHariTerlambat($peminjaman);
        return $hariTerlambat * 5000;
    }

    /**
     * Detail peminjaman
     */
    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku', 'denda'])->findOrFail($id);
        
        $hariTerlambat = $this->hitungHariTerlambat($peminjaman);
        $denda = $this->hitungDenda($peminjaman);
        
        return view('admin.peminjaman.detail', compact('peminjaman', 'denda', 'hariTerlambat'));
    }

    /**
     * Setujui peminjaman
     */
    public function setujui($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $book = Book::findOrFail($peminjaman->buku_id);
        
        if ($book->stok <= 0) {
            return redirect()->route('admin.peminjaman.index')
                ->with('error', 'Stok buku habis, tidak bisa disetujui!');
        }

        $peminjaman->status = 'dipinjam';
        $peminjaman->tanggal_pinjam = now();
        $book->stok -= 1;
        $book->save();
        $peminjaman->save();

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman berhasil disetujui, stok berkurang 1');
    }

    /**
     * Tolak/Batalkan peminjaman
     */
    public function tolak(Request $request, $id)
    {
        $request->validate(['alasan' => 'required|string']);
        
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status = 'dibatalkan';
        $peminjaman->alasan_ditolak = $request->alasan;
        $peminjaman->save();

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman dibatalkan.');
    }

    /**
     * Setujui pengembalian
     */
    public function setujuiPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status = 'dikembalikan';
        $peminjaman->save();

        // Jika ada denda belum lunas -> arahkan ke tabel denda (admin tidak punya aksi lunas di sini)
        $denda = Denda::where('peminjaman_id', $peminjaman->id)->first();
        if ($denda && ($denda->denda ?? 0) > 0 && ($denda->status ?? '') !== 'Lunas') {
            return redirect()->route('admin.denda.index')
                ->with('success', 'Pengembalian diproses. Terdapat denda yang belum lunas. Silakan cek tabel Denda.');
        }

        // Jika tidak ada denda atau sudah lunas -> tetap di daftar peminjaman agar admin bisa klik "Selesai" untuk finalisasi
        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Pengembalian disetujui. Klik "Selesai" untuk konfirmasi akhir jika diperlukan.');
    }

    /**
     * Finalize pengembalian - Redirect ke denda jika ada denda
     */
    public function finalizePengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $book = Book::findOrFail($peminjaman->buku_id);
        // Cek denda dulu
        $denda = Denda::where('peminjaman_id', $peminjaman->id)->first();

        if ($denda && $denda->status == 'Belum Lunas') {
            // Redirect ke tabel denda (hanya untuk lihat, admin ga bisa lunasin)
            return redirect()->route('admin.denda.index')
                ->with('success', 'Pengembalian diproses. Ada denda yang perlu dilunasi petugas.');
        }

        // Jika lunas/tidak ada denda, finalize pengembalian
        $book->stok += 1;
        $book->save();

        $peminjaman->status = 'selesai';
        $peminjaman->save();

        return redirect()->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian dikonfirmasi, stok bertambah 1. Status selesai.');
    }

    /**
 * Tandai terlambat - BISA UNTUK TESTING (bisa ubah kapan aja)
 */
public function tandaiTerlambat($id)
{
    $peminjaman = Peminjaman::with(['user','buku'])->findOrFail($id);

    if (!$peminjaman->tanggal_kembali) {
        return redirect()->back()->with('error', 'Tanggal kembali tidak ditemukan.');
    }

    $tanggalKembali = Carbon::parse($peminjaman->tanggal_kembali);
    
    // 🔥 HITUNG DENDA (bisa 0 jika belum lewat)
    if (now()->gt($tanggalKembali)) {
        // Sudah lewat
        $hariTerlambat = $tanggalKembali->diffInDays(now());
    } else {
        // Belum lewat
        $hariTerlambat = 0;
    }
    
    $totalDenda = $hariTerlambat * 5000;

    // Update status
    $peminjaman->update(['status' => 'terlambat']);

    // Simpan denda
    Denda::updateOrCreate(
        ['peminjaman_id' => $peminjaman->id],
        [
            'nama_peminjam'   => $peminjaman->user->username ?? '-',
            'judul_buku'      => $peminjaman->buku->judul ?? '-',
            'tanggal_pinjam'  => $peminjaman->tanggal_pinjam,
            'tanggal_kembali' => $peminjaman->tanggal_kembali,
            'hari_terlambat'  => $hariTerlambat,
            'denda'           => $totalDenda,
            'status'          => 'Belum Lunas',
        ]
    );

    // Kirim notifikasi
    Notifikasi::create([
        'user_id' => $peminjaman->user->id,
        'judul' => 'Peringatan Denda',
        'isi' => "Buku \"{$peminjaman->buku->judul}\" terlambat {$hariTerlambat} hari. Denda: Rp " . number_format($totalDenda, 0, ',', '.') . ". Segera kembalikan buku dan lunasi denda.",
        'status' => 'belum_dibaca'
    ]);

    return redirect()->back()->with(
        'success',
        'Peminjaman ditandai terlambat. Denda: Rp ' . number_format($totalDenda, 0, ',', '.') . '. Notifikasi dikirim ke user.'
    );
}

    /**
 * Kirim peringatan - ADMIN BISA KIRIM NOTIFIKASI
 */
public function kirimPeringatan($id)
{
    $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);
    $user = $peminjaman->user;

    Notifikasi::create([
        'user_id' => $user->id,
        'judul' => 'Peringatan Denda',
        'isi' => 'Buku "' . $peminjaman->buku->judul . '" terlambat dikembalikan. Segera selesaikan denda Anda.',
        'status' => 'belum_dibaca'
    ]);

    return redirect()->back()->with('success', 'Peringatan berhasil dikirim ke ' . $user->username);
}
}