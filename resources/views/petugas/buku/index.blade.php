@extends('petugas.layout.petugas')

@section('title', 'Data Buku')

<style>
    /* Tema biru tua pekat untuk seluruh halaman (sama kayak pengembalian) */
    body { background-color: #f4f7fa; font-family: 'Arial', sans-serif; color: #333; }
    
    /* Header halaman (sama kayak pengembalian) */
    .pengembalian-header { 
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
    .pengembalian-header h2 { 
        margin: 0; 
        font-size: 24px; 
        font-weight: bold; 
    }
    .pengembalian-header .header-actions { 
        display: flex; 
        gap: 10px; 
        align-items: center; 
    }
    
    /* Form Pencarian (lebih rapi, konsisten dengan tema) */
    .search-form { 
        display: flex; 
        gap: 6px; 
    }
    .search-form input { 
        padding: 10px 12px; 
        border-radius: 8px; 
        border: 1px solid #ddd; 
        font-size: 14px; 
        width: 250px; 
        transition: border-color 0.3s ease; 
    }
    .search-form input:focus { 
        border-color: #1e3a5f; 
        outline: none; 
    }
    .search-form button { 
        padding: 10px 16px; 
        border: none; 
        background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%); 
        color: white; 
        border-radius: 8px; 
        cursor: pointer; 
        font-size: 14px; 
        font-weight: bold; 
        transition: background 0.3s ease; /* Kurangi efek, gak ada transform biar gak sengambang */ 
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); 
    }
    .search-form button:hover { 
        background: linear-gradient(135deg, #2c4a6b 0%, #1e3a5f 100%); /* Cuma ganti warna, gak angkat */ 
    }
    
    /* Tombol Tambah Buku (sama kayak pengembalian, subtle) */
    .btn-primary { 
        background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%); 
        color: white; 
        padding: 12px 24px; 
        border: none; 
        border-radius: 8px; 
        cursor: pointer; 
        font-size: 14px; 
        font-weight: bold; 
        transition: background 0.3s ease; /* Kurangi efek, gak ada transform */ 
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); 
    }
    .btn-primary:hover { 
        background: linear-gradient(135deg, #2c4a6b 0%, #1e3a5f 100%); /* Cuma ganti warna */ 
    }
    
    /* Alert Success (sama kayak pengembalian) */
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
    
    /* Tabel (sama persis kayak pengembalian, pakai class .table-pengembalian biar konsisten) */
    .table-pengembalian { 
        width: 100%; 
        border-collapse: collapse; 
        border-radius: 10px; 
        overflow: hidden; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
        background-color: white; 
    }
    .table-pengembalian th { 
        background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%); 
        color: white; 
        padding: 15px 12px; 
        text-align: left; 
        font-weight: bold; 
        font-size: 14px; 
        border: 1px solid #1e3a5f; 
    }
    .table-pengembalian td { 
        padding: 12px 12px; 
        border: 1px solid #ddd; 
        text-align: left; 
        font-size: 13px; 
    }
    .table-pengembalian tbody tr { 
        transition: background-color 0.3s ease; 
    }
    .table-pengembalian tbody tr:nth-child(even) { 
        background-color: #f8f9fa; 
    }
    .table-pengembalian tbody tr:hover { 
        background-color: #e3f2fd; /* Hover smooth, gak flashy */ 
    }
    .table-pengembalian img { 
        width: 50px; 
        height: auto; 
        border-radius: 6px; 
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); 
    }
    
    /* Tombol Aksi (kurangi efek hover biar gak sengambang, lebih subtle kayak pengembalian) */
    .btn { 
        padding: 8px 16px; 
        border: none; 
        border-radius: 6px; 
        cursor: pointer; 
        font-size: 12px; 
        font-weight: bold; 
        margin-right: 5px; 
        transition: background 0.3s ease; /* Kurangi efek, gak ada transform */ 
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); 
    }
    .btn-edit { 
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); 
        color: white; 
    }
    .btn-edit:hover { 
        background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%); /* Cuma ganti warna */ 
    }
    .btn-delete { 
        background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%); 
        color: white; 
    }
    .btn-delete:hover { 
        background: linear-gradient(135deg, #b71c1c 0%, #d32f2f 100%); /* Cuma ganti warna */ 
    }
    
    /* Pesan kosong data (sama kayak pengembalian) */
    .table-pengembalian tbody tr td[colspan="6"] { 
        text-align: center; 
        padding: 40px; 
        color: #666; 
        font-style: italic; 
        background-color: #f8f9fa; 
    }

    .btn-export { 
    background: linear-gradient(135deg, #10b981 0%, #059669 100%); 
    color: white; 
    padding: 12px 24px; 
    border: none; 
    border-radius: 8px; 
    cursor: pointer; 
    font-size: 14px; 
    font-weight: bold; 
    transition: background 0.3s ease; 
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); 
}
.btn-export:hover { 
    background: linear-gradient(135deg, #059669 0%, #10b981 100%); 
}
</style>

@section('content')
<div class="pengembalian-header">
    <h2>Data Buku</h2>
    <div class="header-actions">
        <!-- Form Pencarian -->
        <form class="search-form" action="{{ route('petugas.buku.index') }}" method="GET">
            <input type="text" name="q" placeholder="Cari judul, penulis, kategori..." value="{{ request('q') }}">
            <button type="submit">Cari</button>
        </form>
        
        <!-- Tombol Tambah Buku -->
        <button class="btn-primary" onclick="window.location='{{ route('petugas.buku.create') }}'">Tambah Buku</button>
       <button class="btn-export" onclick="window.location='{{ route('petugas.buku.exportPdf') }}'">Export PDF</button>
    </div>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- Tabel Data Buku (pakai class .table-pengembalian biar sama persis) -->
<table class="table-pengembalian">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Cover</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($buku as $index => $b)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td>{{ $b->judul }}</td>
            <td>{{ $b->penulis }}</td>
            <td>{{ $b->kategori->nama ?? '-' }}</td>
            <td style="text-align: center;">
                @if($b->cover)
                    <img src="{{ asset('storage/' . $b->cover) }}" alt="Cover">
                @else
                    -
                @endif
            </td>
            <td>
                <button class="btn btn-edit" onclick="window.location='{{ route('petugas.buku.edit', $b->id) }}'">Edit</button>
                <form action="{{ route('petugas.buku.destroy', $b->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete" onclick="return confirm('Yakin ingin hapus buku ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">Belum ada buku</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection