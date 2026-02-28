<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;

class BukuController extends Controller
{
    // Halaman data buku (index) dengan search
    public function index(Request $request)
    {
        $query = $request->input('q');

        $buku = Book::with('kategori')
            ->when($query, function($q) use ($query) {
                $q->where('judul', 'like', "%{$query}%")
                  ->orWhere('penulis', 'like', "%{$query}%")
                  ->orWhereHas('kategori', function($k) use ($query) {
                      $k->where('nama', 'like', "%{$query}%");
                  });
            })
            ->get();

        return view('admin.buku.index', compact('buku'));
    }

    // Halaman tambah buku
    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.buku.create', compact('kategori'));
    }

    // Simpan buku baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|min:1000|max:9999',
            'isbn' => 'nullable|string|max:255',
            'stok' => 'required|integer|min:1',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'kategori_id' => 'required|exists:kategori,id',
            'sinopsis' => 'nullable|string',
        ]);

        $coverPath = $request->hasFile('cover') 
            ? $request->file('cover')->store('covers', 'public') 
            : null;

        Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'isbn' => $request->isbn,
            'stok' => $request->stok,
            'cover' => $coverPath,
            'kategori_id' => $request->kategori_id,
            'sinopsis' => $request->sinopsis,
        ]);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    // Halaman edit buku
    public function edit($id)
    {
        $buku = Book::findOrFail($id);
        $kategori = Kategori::all();
        return view('admin.buku.edit', compact('buku', 'kategori'));
    }

    // Update buku
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|min:1000|max:9999',
            'isbn' => 'nullable|string|max:255',
            'stok' => 'required|integer|min:1',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'kategori_id' => 'required|exists:kategori,id',
            'sinopsis' => 'nullable|string',
        ]);

        $buku = Book::findOrFail($id);

        $data = $request->only([
            'judul','penulis','penerbit','tahun_terbit','isbn',
            'stok','kategori_id','sinopsis'
        ]);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($data);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diupdate');
    }

    // Hapus buku
    public function destroy($id)
    {
        $buku = Book::findOrFail($id);

        if ($buku->cover && file_exists(storage_path('app/public/' . $buku->cover))) {
            unlink(storage_path('app/public/' . $buku->cover));
        }

        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus');
    }

    // 🔥 Export PDF
    public function exportPdf()
    {
        $buku = Book::with('kategori')->get();

        $pdf = Pdf::loadView('admin.buku.exportPdf', compact('buku'));
        return $pdf->download('data_buku.pdf');
    }
}