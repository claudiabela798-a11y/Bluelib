<?php

namespace App\Http\Controllers\Petugas;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Denda;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        // Ambil peminjaman yang sudah selesai
        $pengembalian = Peminjaman::with(['user','buku'])
            ->where('status', 'selesai')
            ->get();

        foreach ($pengembalian as $p) {
            // Ambil record denda paling baru untuk peminjaman ini (hindari record lama dengan nilai 0)
            $dendaRecord = Denda::where('peminjaman_id', $p->id)->orderBy('created_at', 'desc')->first();

            if ($dendaRecord && ($dendaRecord->denda ?? 0) > 0) {
                $p->status_tampil = 'Terlambat';
                $p->denda = max(0, $dendaRecord->denda);
                $p->status_denda = trim(ucwords(strtolower(str_replace('_', ' ', $dendaRecord->status ?? ''))));
            } else {
                // Fallback: hitung lagi dari tanggal jika tidak ada record denda bernilai > 0
                if ($p->tanggal_kembali) {
                    $tanggalKembali = Carbon::parse($p->tanggal_kembali)->startOfDay();
                    $hariIni = now()->startOfDay();
                    $hariTerlambat = $hariIni->gt($tanggalKembali) ? $hariIni->diffInDays($tanggalKembali) : 0;

                    $p->status_tampil = $hariTerlambat > 0 ? 'Terlambat' : 'Tepat Waktu';
                    $p->denda = max(0, $hariTerlambat * 5000);
                    $p->status_denda = $p->denda > 0 ? 'Belum Lunas' : 'Lunas';
                } else {
                    $p->status_tampil = 'Tepat Waktu';
                    $p->denda = 0;
                    $p->status_denda = 'Lunas';
                }
            }
        }

        return view('petugas.pengembalian.index', compact('pengembalian'));
    }

    public function exportPdf()
    {
        $pengembalian = Peminjaman::with(['user','buku'])
            ->where('status', 'selesai')
            ->get();

        foreach ($pengembalian as $p) {
            $dendaRecord = Denda::where('peminjaman_id', $p->id)->first();

            if ($dendaRecord && ($dendaRecord->denda ?? 0) > 0) {
                $p->status_tampil = 'Terlambat';
                $p->denda = max(0, $dendaRecord->denda);
                $p->status_denda = trim(ucwords(strtolower(str_replace('_', ' ', $dendaRecord->status ?? ''))));
            } else {
                if ($p->tanggal_kembali) {
                    $tanggalKembali = Carbon::parse($p->tanggal_kembali)->startOfDay();
                    $hariIni = now()->startOfDay();
                    $hariTerlambat = $hariIni->gt($tanggalKembali) ? $hariIni->diffInDays($tanggalKembali) : 0;

                    $p->status_tampil = $hariTerlambat > 0 ? 'Terlambat' : 'Tepat Waktu';
                    $p->denda = max(0, $hariTerlambat * 5000);
                    $p->status_denda = $p->denda > 0 ? 'Belum Lunas' : 'Lunas';
                } else {
                    $p->status_tampil = 'Tepat Waktu';
                    $p->denda = 0;
                    $p->status_denda = 'Lunas';
                }
            }
        }

        $pdf = Pdf::loadView('petugas.pengembalian.exportPdf', compact('pengembalian'));
        return $pdf->download('pengembalian.pdf');
    }

    /**
 * Hapus data pengembalian
 */
public function destroy($id)
{
    $pengembalian = Peminjaman::findOrFail($id);
    $pengembalian->delete();

    return redirect()->back()->with('success', 'Data pengembalian berhasil dihapus.');
}
}