<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PeminjamanController extends Controller
{
    // 🔹 Riwayat peminjaman user
    public function index(Request $request)
    {
        $query = Peminjaman::with(['buku', 'denda'])
            ->where('user_id', Auth::id())
            ->orderBy('tanggal_pinjam', 'desc');

        // Filter by status if provided
        $status = $request->query('status');
        if ($status) {
            if ($status === 'terlambat') {
                // Get late loans: status 'dipinjam' or 'terlambat' with return date past today
                $query->where(function($q) {
                    $q->where('status', 'terlambat')
                      ->orWhere(function($subQ) {
                          $subQ->where('status', 'dipinjam')
                               ->where('tanggal_kembali', '<', Carbon::now()->toDateString());
                      });
                });
            } else {
                // Filter by exact status
                $query->where('status', $status);
            }
        }

        $riwayat = $query->get();

        foreach ($riwayat as $item) {

            $tanggalKembali = Carbon::parse($item->tanggal_kembali)->startOfDay();
            $hariIni = Carbon::now()->startOfDay();

            // Hitung selisih hari (tidak boleh minus)
            $hariTerlambat = 0;

            if ($hariIni->gt($tanggalKembali)) {
                // gunakan diffInDays dengan hasil non-negatif
                $hariTerlambat = $hariIni->diffInDays($tanggalKembali);
            }

            // pastikan tidak negatif
            $item->hari_terlambat = max(0, $hariTerlambat);
            // simpan computed denda ke properti berbeda supaya tidak menimpa relasi `denda`
            $item->computed_denda = max(0, $item->hari_terlambat * 5000); // 5 ribu per hari
        }

        return view('riwayat-peminjaman', compact('riwayat'));
    }

    // 🔹 Detail peminjaman
    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user','buku','denda'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        // Hitung denda dan hari terlambat agar tampilan konsisten
        $tanggalKembali = Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();
        $hariIni = Carbon::now()->startOfDay();
        $hariTerlambat = 0;
        if ($hariIni->gt($tanggalKembali)) {
            $hariTerlambat = $hariIni->diffInDays($tanggalKembali);
        }
        $hariTerlambat = max(0, $hariTerlambat);

        // Jika ada record denda gunakan itu, kalau tidak gunakan perhitungan sederhana
        $dendaAmount = 0;
        if (is_object($peminjaman->denda) && isset($peminjaman->denda->denda)) {
            $dendaAmount = max(0, $peminjaman->denda->denda);
        } else {
            $dendaAmount = max(0, $hariTerlambat * 5000);
        }

        return view('peminjaman.detail', compact('peminjaman'))
            ->with('denda', $dendaAmount)
            ->with('hariTerlambat', $hariTerlambat);
    }

    // 🔹 Cetak / Unduh bukti peminjaman sebagai PDF
    public function cetak($id)
    {
        $peminjaman = Peminjaman::with(['user','buku','denda'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        // Hitung hari terlambat
        $tanggalKembali = Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();
        $hariIni = Carbon::now()->startOfDay();
        $hariTerlambat = 0;
        if ($hariIni->gt($tanggalKembali)) {
            $hariTerlambat = $hariIni->diffInDays($tanggalKembali);
        }
        $hariTerlambat = max(0, $hariTerlambat);

        // Tentukan jumlah denda
        $dendaAmount = 0;
        if (is_object($peminjaman->denda) && isset($peminjaman->denda->denda)) {
            $dendaAmount = max(0, $peminjaman->denda->denda);
        } else {
            $dendaAmount = max(0, $hariTerlambat * 5000);
        }

        // Load view PDF dan return download
        $pdf = Pdf::loadView('peminjaman.pdf', compact('peminjaman', 'dendaAmount', 'hariTerlambat'));

        $filename = 'bukti-peminjaman-' . ($peminjaman->kode_peminjaman ?? $peminjaman->id) . '.pdf';
        return $pdf->download($filename);
    }

    // 🔹 Form peminjaman baru
    public function create($id)
    {
        $user = Auth::user();
        $buku = Book::findOrFail($id);

        $alreadyPending = Peminjaman::where('user_id', $user->id)
            ->where('buku_id', $id)
            ->where('status', 'menunggu')
            ->exists();

        return view('peminjaman.form', [
            'buku_id'         => $id,
            'nama'            => $user->username,
            'email'           => $user->email,
            'tanggal_pinjam'  => Carbon::now()->format('Y-m-d'),
            'tanggal_kembali' => Carbon::now()->addDays(14)->format('Y-m-d'),
            'alreadyPending'  => $alreadyPending,
            'judul'           => $buku->judul,
        ]);
    }

    // 🔹 Simpan peminjaman baru
    // 🔹 Simpan peminjaman baru
public function store(Request $request)
{
    $validated = $request->validate([
        'buku_id'        => 'required|exists:buku,id',
        'jumlah_hari'    => 'required|integer|min:1|max:14',
        'tanggal_pinjam' => 'required|date',
        'tanggal_kembali'=> 'required|date|after:tanggal_pinjam',
    ]);

    // Cek kalau sudah ada peminjaman dengan status aktif
    $sudahPinjam = Peminjaman::where('user_id', Auth::id())
        ->where('buku_id', $validated['buku_id'])
        ->whereIn('status', ['menunggu', 'dipinjam', 'menunggu pengembalian', 'terlambat'])
        ->exists();

    if ($sudahPinjam) {
        return redirect()->back()
            ->with('error', 'Anda sedang meminjam buku ini. Tidak dapat mengajukan peminjaman ganda untuk buku yang sama.');
    }

    // Generate kode peminjaman unik
    do {
        $kodePeminjaman = 'PMJ-' . strtoupper(Str::random(8));
    } while (Peminjaman::where('kode_peminjaman', $kodePeminjaman)->exists());

    Peminjaman::create([
        'user_id'          => Auth::id(),
        'buku_id'          => $validated['buku_id'],
        'jumlah_hari'      => $validated['jumlah_hari'],
        'tanggal_pinjam'   => $validated['tanggal_pinjam'],
        'tanggal_kembali'  => $validated['tanggal_kembali'],
        'status'           => 'menunggu',
        'kode_peminjaman'  => $kodePeminjaman,
    ]);

    return redirect()->back()
        ->with('success', 'Pengajuan berhasil! Kode Peminjaman: ' . $kodePeminjaman);
}

    // 🔹 Ajukan pengembalian
    public function ajukanPengembalian($id)
    {
        $peminjaman = Peminjaman::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $peminjaman->status = 'menunggu pengembalian';
        $peminjaman->save();

        return back()->with('success', 'Pengajuan pengembalian berhasil dikirim!');
    }
}