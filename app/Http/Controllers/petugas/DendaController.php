<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Denda;
use App\Models\Peminjaman;
use App\Models\Book;

class DendaController extends Controller
{
    public function index()
    {
        $dendas = Denda::with('peminjaman')->orderBy('created_at', 'desc')->get();
        return view('petugas.denda.index', compact('dendas'));
    }

    public function lunas($id)
    {
        try {
            $denda = Denda::findOrFail($id);

            // Pastikan denda belum lunas
            if (trim(strtolower($denda->status ?? '')) === 'lunas') {
                return response()->json([
                    'success' => false,
                    'message' => 'Denda sudah berstatus Lunas.'
                ], 400);
            }

            // Validasi: pastikan peminjaman terkait ada
            $peminjaman = Peminjaman::find($denda->peminjaman_id);
            if (!$peminjaman) {
                \Log::warning("Petugas mencoba menandai denda #{$denda->id} lunas tetapi peminjaman tidak ditemukan.");
                return response()->json([
                    'success' => false,
                    'message' => 'Peminjaman tidak ditemukan. Tidak bisa menandai denda sebagai Lunas.'
                ], 400);
            }

            // Normalisasi status peminjaman dan periksa izin: hanya izinkan jika peminjaman sudah diajukan pengembalian atau memang terlambat
            $statusNormalized = trim(strtolower($peminjaman->status ?? ''));
            $allowed = ['menunggu pengembalian', 'terlambat', 'dikembalikan', 'selesai'];

            if (!in_array($statusNormalized, $allowed, true)) {
                \Log::warning("Petugas mencoba menandai denda #{$denda->id} lunas tetapi status peminjaman (ID: {$peminjaman->id}) tidak memenuhi syarat: '{$peminjaman->status}'.");
                return response()->json([
                    'success' => false,
                    'message' => 'User belum mengajukan pengembalian buku. Minta user untuk ajukan pengembalian terlebih dahulu sebelum menandai denda sebagai Lunas.'
                ], 400);
            }

            // Semua ok: ubah status denda jadi Lunas
            $denda->status = 'Lunas';
            $denda->save();

            // Finalize peminjaman bila diperlukan
            if ($peminjaman && trim(strtolower($peminjaman->status)) !== 'selesai') {
                $book = Book::find($peminjaman->buku_id);
                if ($book) {
                    $book->stok += 1;
                    $book->save();
                }

                $peminjaman->status = 'selesai';
                $peminjaman->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Denda dilunasi dan pengembalian diproses.'
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Denda berhasil diubah menjadi Lunas!'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error marking denda lunas: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}