<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasan = Ulasan::with(['user', 'buku'])->latest()->get();
        return view('admin.ulasan.index', compact('ulasan'));
    }

    public function destroy($id)
    {
        $u = Ulasan::findOrFail($id);
        $u->delete();
        return redirect()->route('admin.ulasan')->with('success', 'Ulasan dihapus');
    }
}