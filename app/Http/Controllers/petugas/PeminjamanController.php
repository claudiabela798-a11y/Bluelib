<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Book;
use App\Models\Denda;
use Carbon\Carbon;
use App\Models\Notifikasi;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = Peminjaman::with(['user', 'buku'])->get();

        foreach ($data as $peminjaman) {
            $peminjaman->hari_terlambat = $this->hitungHariTerlambat($peminjaman);
            $peminjaman->total_denda = $this->hitungDenda($peminjaman);
        }

        return view('petugas.peminjaman.index', compact('data'));
    }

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

    private function hitungDenda($peminjaman)
    {
        $hariTerlambat = $this->hitungHariTerlambat($peminjaman);
        return $hariTerlambat * 5000;
    }

    public function setujui($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $book = Book::findOrFail($pinjam->buku_id);
        
        if ($book->stok <= 0) {
            return redirect()->route('petugas.peminjaman.index')
                ->with('error', 'Stok buku habis!');
        }

        $pinjam->status = 'dipinjam';
        $pinjam->tanggal_pinjam = Carbon::now();
        $book->stok -= 1;

        $book->save();
        $pinjam->save();

        return redirect()->route('petugas.peminjaman.index')
            ->with('success', 'Peminjaman disetujui');
    }

    public function tolak(Request $request, $id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->status = 'dibatalkan';
        $pinjam->alasan_ditolak = $request->alasan ?? 'Tidak ada alasan';
        $pinjam->save();

        return redirect()->route('petugas.peminjaman.index')
            ->with('success', 'Peminjaman dibatalkan');
    }

    public function tandaiTerlambat($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);
        
        $tanggalKembali = Carbon::parse($peminjaman->tanggal_kembali)->timezone('Asia/Jakarta')->startOfDay();
        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();

        if ($hariIni->gt($tanggalKembali)) {
            $hariTerlambat = $hariIni->diffInDays($tanggalKembali);
        } else {
            $hariTerlambat = 0;
        }

        $totalDenda = $hariTerlambat * 5000;

        $peminjaman->update(['status' => 'terlambat']);

        // Use updateOrCreate to avoid duplicate Denda rows and ensure non-negative values
        Denda::updateOrCreate(
            ['peminjaman_id' => $peminjaman->id],
            [
                'nama_peminjam' => $peminjaman->user->username ?? '-',
                'judul_buku' => $peminjaman->buku->judul ?? '-',
                'tanggal_pinjam' => $peminjaman->tanggal_pinjam,
                'tanggal_kembali' => $peminjaman->tanggal_kembali,
                'hari_terlambat' => max(0, $hariTerlambat),
                'denda' => max(0, $totalDenda),
                'status' => 'Belum Lunas',
            ]
        );

        if ($peminjaman->user) {
            Notifikasi::create([
                'user_id' => $peminjaman->user->id,
                'judul' => 'Peringatan Denda',
                'isi' => "Buku \"{$peminjaman->buku->judul}\" terlambat {$hariTerlambat} hari. Denda: Rp " . number_format($totalDenda, 0, ',', '.'),
                'status' => 'belum_dibaca'
            ]);
        }

        return redirect()->back()->with('success', 'Peminjaman ditandai terlambat. Denda: Rp ' . number_format($totalDenda, 0, ',', '.'));
    }

    public function setujuPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status = 'dikembalikan';
        $peminjaman->save();

        // Cek apakah ada denda belum lunas; jika ada, arahkan petugas ke tabel denda
        $denda = Denda::where('peminjaman_id', $peminjaman->id)->first();
        if ($denda && ($denda->denda ?? 0) > 0 && ($denda->status ?? '') !== 'Lunas') {
            return redirect()->route('petugas.denda.index')
                ->with('success', 'Pengembalian diproses. Silakan selesaikan denda terlebih dahulu.');
        }

        // Jika tidak ada denda atau sudah lunas, tetap di halaman peminjaman (petugas akan menekan Selesai untuk finalisasi)
        return redirect()->route('petugas.peminjaman.index')
            ->with('success', 'Pengembalian disetujui. Klik "Selesai" untuk konfirmasi akhir.');
    }

    // Alias for compatibility with route name that used a different verb
    public function setujuiPengembalian($id)
    {
        return $this->setujuPengembalian($id);
    }

    public function finalizePengembalian($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);
        $book = Book::findOrFail($peminjaman->buku_id);
        // Cek dulu apakah ada denda belum lunas; jika ada, jangan finalisasi pengembalian
        $denda = Denda::where('peminjaman_id', $peminjaman->id)->first();

        if ($denda && $denda->status == 'Belum Lunas') {
            return redirect()->route('petugas.denda.index')
                ->with('success', 'Pengembalian diproses. Silakan selesaikan denda!');
        }

        // Jika tidak ada denda/semua lunas, finalize: tambah stok dan tandai selesai
        $book->stok += 1;
        $book->save();

        $peminjaman->status = 'selesai';
        $peminjaman->save();

        return redirect()->route('petugas.pengembalian.index')
            ->with('success', 'Pengembalian dikonfirmasi, stok bertambah 1.');
    }

    public function kirimPeringatan($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);
        $user = $peminjaman->user;

        Notifikasi::create([
            'user_id' => $user->id,
            'judul' => 'Peringatan Denda',
            'isi' => 'Buku "' . $peminjaman->buku->judul . '" terlambat dikembalikan.',
            'status' => 'belum_dibaca'
        ]);

        return redirect()->back()->with('success', 'Peringatan dikirim!');
    }
}