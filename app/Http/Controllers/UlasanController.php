<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ulasan;
use App\Models\UlasanLike;
use Illuminate\Support\Facades\Redirect;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'isi' => 'required'
        ]);

        Ulasan::create([
            'buku_id' => $request->buku_id,
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'isi' => $request->isi
        ]);

        return back();
    }

    // For petugas area: list ulasan
    public function ulasan()
    {
        $ulasan = Ulasan::with(['user', 'buku'])->latest()->get();

        return view('petugas.ulasan.index', compact('ulasan'));
    }

    // For petugas area: destroy ulasan
    public function destroy($id)
    {
        $u = Ulasan::findOrFail($id);
        $u->delete();

        return redirect()->route('petugas.ulasan')->with('success', 'Ulasan berhasil dihapus');
    }

    public function like($id)
    {
        UlasanLike::firstOrCreate([
            'ulasan_id' => $id,
            'user_id' => auth()->id()
        ]);

        return back();
    }
}