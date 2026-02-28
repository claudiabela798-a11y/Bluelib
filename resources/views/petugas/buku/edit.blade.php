@extends('petugas.layout.petugas')

@section('title', 'Edit Buku — BlueLib')

<style>
    /* Tema biru tua pekat untuk seluruh halaman */
    body { background-color: #f4f7fa; font-family: 'Arial', sans-serif; color: #333; }
    
    /* Header halaman */
    .data-buku-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 30px; 
        padding: 20px; 
        background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%); 
        color: white; 
        border-radius: 10px; 
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
    }
    .data-buku-header h2 { 
        margin: 0; 
        font-size: 24px; 
        font-weight: bold; 
        color: white; 
    }
    
    /* Tombol Kembali */
    .btn-add { 
        padding: 10px 20px; 
        border: none; 
        background: linear-gradient(135deg, #388e3c 0%, #2e7d32 100%); 
        color: white; 
        border-radius: 8px; 
        cursor: pointer; 
        font-size: 14px; 
        font-weight: bold; 
        text-decoration: none; 
        transition: all 0.3s ease; 
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); 
    }
    .btn-add:hover { 
        background: linear-gradient(135deg, #2e7d32 0%, #388e3c 100%); 
        transform: translateY(-2px); 
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); 
    }
    
    /* Alert Error */
    .alert-error { 
        margin-bottom: 20px; 
        padding: 15px; 
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); 
        color: #dc2626; 
        border-radius: 10px; 
        border-left: 5px solid #ef4444; 
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); 
        font-weight: bold; 
    }
    .alert-error ul { 
        margin: 0; 
        padding-left: 20px; 
    }
    .alert-error li { 
        margin-bottom: 5px; 
    }
    
    /* Alert Success */
    .alert-success { 
        margin-bottom: 20px; 
        padding: 15px; 
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); 
        color: #065f46; 
        border-radius: 10px; 
        border-left: 5px solid #10b981; 
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); 
        font-weight: bold; 
    }
    
    /* Card untuk Form */
    .form-card { 
        background: white; 
        border-radius: 15px; 
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1); 
        padding: 30px; 
        max-width: 600px; 
        margin: 0 auto; 
    }
    
    /* Form Buku */
    .form-buku { 
        display: flex; 
        flex-direction: column; 
        gap: 20px; /* Spacing lebih luas biar gak sepi */ 
    }
    .form-buku label { 
        font-weight: bold; 
        color: #1e3a5f; 
        margin-bottom: 5px; 
        font-size: 14px; 
    }
    .form-buku input, 
    .form-buku select, 
    .form-buku textarea { 
        padding: 12px 15px; 
        border-radius: 8px; 
        border: 1px solid #ddd; 
        font-size: 14px; 
        transition: border-color 0.3s ease, box-shadow 0.3s ease; 
        background-color: #fafafa; 
    }
    .form-buku input:focus, 
    .form-buku select:focus, 
    .form-buku textarea:focus { 
        border-color: #1e3a5f; 
        outline: none; 
        box-shadow: 0 0 8px rgba(30, 58, 95, 0.3); 
        background-color: white; 
    }
    .form-buku textarea { 
        resize: vertical; 
        min-height: 100px; 
    }
    .form-buku input[type="file"] { 
        padding: 8px; 
        border: 2px dashed #1e3a5f; 
        background-color: #f8f9fa; 
    }
    .form-buku input[type="file"]:hover { 
        background-color: #e3f2fd; 
    }
    
    /* Tombol Submit */
    .form-buku button[type="submit"] { 
        padding: 15px 30px; 
        border: none; 
        background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%); 
        color: white; 
        border-radius: 10px; 
        cursor: pointer; 
        font-size: 16px; 
        font-weight: bold; 
        transition: all 0.3s ease; 
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); 
        align-self: flex-start; /* Biar tombol gak full width */ 
    }
    .form-buku button[type="submit"]:hover { 
        background: linear-gradient(135deg, #2c4a6b 0%, #1e3a5f 100%); 
        transform: translateY(-2px); 
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3); 
    }
</style>

@section('content')
<div class="data-buku-header">
    <h2>Edit Buku</h2>
    <a href="{{ route('petugas.buku.index') }}" class="btn-add">Kembali</a>
</div>

@if ($errors->any())
    <div class="alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- Card untuk Form -->
<div class="form-card">
    <form action="{{ route('petugas.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="form-buku">
        @csrf
        @method('PUT')

        <div>
            <label for="judul">Judul Buku</label>
            <input type="text" name="judul" id="judul" placeholder="Masukkan judul buku" value="{{ old('judul', $buku->judul) }}" required>
        </div>

        <div>
            <label for="penulis">Penulis</label>
            <input type="text" name="penulis" id="penulis" placeholder="Masukkan nama penulis" value="{{ old('penulis', $buku->penulis) }}" required>
        </div>

        <div>
            <label for="penerbit">Penerbit</label>
            <input type="text" name="penerbit" id="penerbit" placeholder="Masukkan penerbit buku" value="{{ old('penerbit', $buku->penerbit) }}" required>
        </div>

        <div>
            <label for="tahun">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" id="tahun" placeholder="Masukkan tahun terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required min="1000" max="{{ date('Y') }}">
        </div>

        <div>
            <label for="isbn">ISBN</label>
            <input type="text" name="isbn" id="isbn" placeholder="Masukkan ISBN buku" value="{{ old('isbn', $buku->isbn) }}" required>
        </div>

        <div>
            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" placeholder="Masukkan jumlah stok" value="{{ old('stok', $buku->stok) }}" required min="1">
        </div>

        <div>
            <label for="kategori">Kategori</label>
            <select name="kategori_id" required>
                <option value="">Pilih Kategori</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}" {{ (old('kategori_id', $buku->kategori_id ?? '') == $k->id) ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="cover">Cover Buku</label>
            <input type="file" name="cover" id="cover" accept="image/*">
            @if($buku->cover)
                <p style="margin-top: 10px; font-size: 14px; color: #1e3a5f;">Cover saat ini:</p>
                <img src="{{ asset('storage/'.$buku->cover) }}" alt="{{ $buku->judul }}" style="width:120px; border-radius:6px; margin-bottom:10px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);">
            @endif
        </div>

        <div>
            <label for="sinopsis">Sinopsis</label>
            <textarea name="sinopsis" id="sinopsis" rows="5" placeholder="Masukkan sinopsis buku" required>{{ old('sinopsis', $buku->sinopsis) }}</textarea>
        </div>

        <button type="submit">Simpan Perubahan</button>
    </form>
</div>
@endsection