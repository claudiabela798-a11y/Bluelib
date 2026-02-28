<?php  

namespace App\Http\Controllers\Petugas;  

use App\Http\Controllers\Controller;  
use App\Models\Book;  
use App\Models\Peminjaman;  
use Illuminate\Http\Request;

class PetugasController extends Controller  
{  
    public function dashboard()  
    {  
        $today = now()->toDateString();  

        $peminjamanHariIni = Peminjaman::whereDate('tanggal_pinjam', $today)->count();  
        // Count returns that have been processed (status 'selesai')
        $pengembalianHariIni = Peminjaman::whereDate('tanggal_kembali', $today)
                    ->where('status', 'selesai')
                    ->count();  

        $terlambat = Peminjaman::where('tanggal_kembali', '<', $today)  
                        ->where('status', 'dipinjam')  
                        ->count();  

        // Hitung notif: peminjaman menunggu + pengajuan pengembalian
        $menunggu = Peminjaman::where('status', 'menunggu')->count() 
                   + Peminjaman::where('status', 'menunggu pengembalian')->count();

        $aktivitasTerbaru = Peminjaman::with(['user','buku'])  
                            ->latest()  
                            ->take(5)  
                            ->get();  

        return view('petugas.dashboard', compact(  
            'peminjamanHariIni',  
            'pengembalianHariIni',  
            'terlambat',  
            'menunggu',  
            'aktivitasTerbaru'  
        ));  
    }  

  public function cekKode(Request $request)  
{  
    $kode = $request->kode;  

    $hasil = Peminjaman::with(['user','buku', 'denda'])
                ->where('kode_peminjaman', $kode)
                ->first();  

    // Jika tidak ada data, return biasa
    if (!$hasil) {
        $dashboardData = $this->dashboardData();
        return view('petugas.dashboard', $dashboardData + [
            'hasil' => null,
            'denda' => null,
            'error' => 'Kode peminjaman tidak ditemukan!'
        ]);
    }

    // Ambil denda dari tabel denda (jika ada)
    $denda = 0;
    if ($hasil->denda) {
        $denda = $hasil->denda->denda ?? 0;
    } else {
        // Fallback: hitung dari tanggal (jika belum ada di tabel denda)
        if ($hasil->tanggal_kembali && now()->toDateString() > $hasil->tanggal_kembali) {
            $tglKembali = \Carbon\Carbon::parse($hasil->tanggal_kembali);
            $selisihHari = now()->diffInDays($tglKembali);
            $denda = $selisihHari * 5000; // 5000 per hari
        }
    }

    // Ambil data dashboard juga
    $dashboardData = $this->dashboardData();

    return view('petugas.dashboard', $dashboardData + [
        'hasil' => $hasil,
        'denda' => $denda
    ]);  
}

    private function dashboardData()
    {
        $today = now()->toDateString();  

        return [
            'peminjamanHariIni' => Peminjaman::whereDate('tanggal_pinjam', $today)->count(),
            'pengembalianHariIni' => Peminjaman::whereDate('tanggal_kembali', $today)->where('status','selesai')->count(),
            'terlambat' => Peminjaman::where('tanggal_kembali','<',$today)->where('status','dipinjam')->count(),
            'menunggu' => Peminjaman::where('status','menunggu')->count() + Peminjaman::where('status','menunggu pengembalian')->count(),
            'aktivitasTerbaru' => Peminjaman::with(['user','buku'])->latest()->take(5)->get(),
        ];
    }

   public function notifikasi()
{
    // Ambil peminjaman yang statusnya menunggu (pengajuan peminjaman baru)
    $peminjamanMenunggu = \App\Models\Peminjaman::with(['user','buku'])
        ->where('status', 'menunggu')
        ->latest()
        ->get();

    // Ambil peminjaman yang statusnya menunggu pengembalian (pengajuan pengembalian)
    $pengembalianMenunggu = \App\Models\Peminjaman::with(['user','buku'])
        ->where('status', 'menunggu pengembalian')
        ->latest()
        ->get();

    // Kirim ke view
    return view('petugas.notifikasi', compact('peminjamanMenunggu', 'pengembalianMenunggu'));
}

public function peminjaman()
{
    $peminjaman = Peminjaman::with('user', 'buku')
        ->orderBy('created_at', 'desc')
        ->get();

    return view('petugas.peminjaman.index', compact('peminjaman'));
}

public function ajukanPengembalian($id)
{
    $pinjam = Peminjaman::findOrFail($id);

    // Ubah status di peminjaman
    $pinjam->status = 'menunggu pengembalian';
    $pinjam->notif_pengembalian = true; // tandai ada notif untuk petugas
    $pinjam->save();

    // Bisa kirim notif ke petugas (misal pakai event / broadcast atau cukup tampil di halaman petugas)
    // Contoh sederhana: nanti di blade petugas cek peminjaman dengan notif_pengembalian = true

    return redirect()->back()->with('success', 'Pengajuan pengembalian berhasil dikirim ke petugas.');
}
}