@extends('admin.layout.admin')

@section('title', 'Data Denda')

<style>
    /* Tema biru tua pekat untuk seluruh halaman */
    body { background-color: #f4f7fa; font-family: 'Arial', sans-serif; color: #333; }
    
    /* Header halaman */
    .denda-header { 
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
    .denda-header h1 { 
        margin: 0; 
        font-size: 24px; 
        font-weight: bold; 
    }
    
    /* Tombol Export PDF (opsional, kalau mau tambah) */
    .btn-primary { 
        background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%); 
        color: white; 
        padding: 12px 24px; 
        border: none; 
        border-radius: 8px; 
        cursor: pointer; 
        font-size: 14px; 
        font-weight: bold; 
        transition: all 0.3s ease; 
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); 
    }
    .btn-primary:hover { 
        background: linear-gradient(135deg, #2c4a6b 0%, #1e3a5f 100%); 
        transform: translateY(-2px); 
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); 
    }
    
    /* Tabel utama */
    .table-denda { 
        width: 100%; 
        border-collapse: collapse; 
        margin-top: 20px; 
        border-radius: 10px; 
        overflow: hidden; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
        background-color: white; 
    }
    .table-denda th { 
        background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%); 
        color: white; 
        padding: 15px 12px; 
        text-align: left; 
        font-weight: bold; 
        font-size: 14px; 
        border: 1px solid #1e3a5f; 
    }
    .table-denda td { 
        padding: 12px 12px; 
        border: 1px solid #ddd; 
        text-align: left; 
        font-size: 13px; 
    }
    .table-denda tbody tr { 
        transition: background-color 0.3s ease; 
    }
    .table-denda tbody tr:nth-child(even) { 
        background-color: #f8f9fa; 
    }
    .table-denda tbody tr:hover { 
        background-color: #e3f2fd; /* Biru muda saat hover untuk kontras */ 
    }
    
    /* Badge status */
    .badge-status-lunas { 
        color: #388e3c; /* Hijau gelap untuk lunas */ 
        font-weight: bold; 
        background-color: #e8f5e8; 
        padding: 4px 8px; 
        border-radius: 5px; 
        border: 1px solid #388e3c; 
    }
    .badge-status-belum-lunas { 
        color: #d32f2f; /* Merah gelap untuk belum lunas */ 
        font-weight: bold; 
        background-color: #ffebee; 
        padding: 4px 8px; 
        border-radius: 5px; 
        border: 1px solid #d32f2f; 
    }
    
    /* Pesan kosong data */
    .table-denda tbody tr td[colspan="7"] { 
        text-align: center; 
        padding: 40px; 
        color: #666; 
        font-style: italic; 
        background-color: #f8f9fa; 
    }
</style>

@section('content')
    <h1>Data Denda</h1>

@if(session('success'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800 font-medium">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-x-auto shadow-md rounded border border-gray-200">
    <table class="table-denda">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Hari Terlambat</th>
                <th>Denda (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dendas as $index => $denda)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $denda->nama_peminjam }}</td>
                <td>{{ $denda->judul_buku }}</td>
                <td>{{ \Carbon\Carbon::parse($denda->tanggal_pinjam)->format('d-m-Y') }}</td>
                <td>{{ $denda->hari_terlambat }}</td>
                <td>Rp {{ number_format($denda->denda, 0, ',', '.') }}</td>
                <td>
                    @if($denda->status == 'Lunas')
    <span class="badge-status-lunas">Lunas</span>
@else
    <span class="badge-status-belum-lunas">Belum Lunas</span>
@endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Belum ada data denda</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection