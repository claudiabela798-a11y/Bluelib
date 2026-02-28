<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ulasan;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasan = Ulasan::with(['user', 'buku'])->latest()->get();

        return view('petugas.ulasan.index', compact('ulasan'));
    }

    public function destroy($id)
    {
        $u = Ulasan::findOrFail($id);
        $u->delete();

        return redirect()->route('petugas.ulasan')->with('success', 'Ulasan berhasil dihapus');
    }
}