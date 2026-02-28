<?php

namespace App\Http\Controllers\Admin;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Denda;

class PengembalianController extends Controller
{
    /**
     * Tampilkan semua pengembalian
     */
    public function index()
    {
        $pengembalian = Peminjaman::with(['user','buku'])
            ->where('status', 'selesai')
            ->get();

        foreach ($pengembalian as $p) {
            $dendaRecord = Denda::where('peminjaman_id', $p->id)->first();

            if ($dendaRecord) {
                $p->status_tampil = 'Terlambat';
                $p->denda = $dendaRecord->denda;
                $p->status_denda = $dendaRecord->status;
            } else {
                $p->status_tampil = 'Tepat Waktu';
                $p->denda = 0;
                $p->status_denda = 'Lunas';
            }
        }

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    /**
     * Export PDF
     */
    public function exportPdf()
    {
        $pengembalian = Peminjaman::with(['user','buku'])
            ->where('status', 'selesai')
            ->get();

        foreach ($pengembalian as $p) {
            $dendaRecord = Denda::where('peminjaman_id', $p->id)->first();

            if ($dendaRecord) {
                $p->status_tampil = 'Terlambat';
                $p->denda = $dendaRecord->denda;
                $p->status_denda = $dendaRecord->status;
            } else {
                $p->status_tampil = 'Tepat Waktu';
                $p->denda = 0;
                $p->status_denda = 'Lunas';
            }
        }

        $pdf = Pdf::loadView('admin.pengembalian.exportPdf', compact('pengembalian'));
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