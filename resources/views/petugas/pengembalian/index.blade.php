@extends('petugas.layout.petugas')

@section('title', 'Pengembalian Buku')

<style>
/* ===== Gaya halaman ===== */
body { background-color: #f4f7fa; font-family: 'Arial', sans-serif; color: #333; }
.pengembalian-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding: 20px; background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%); color: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);}
.pengembalian-header h2 { margin: 0; font-size: 24px; font-weight: bold; }
.btn-primary { background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%); color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: bold; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.2);}
.btn-primary:hover { background: linear-gradient(135deg, #2c4a6b 0%, #1e3a5f 100%); transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.3);}

/* ===== Tabel ===== */
.table-pengembalian { width: 100%; border-collapse: collapse; margin-top: 20px; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); background-color: white; }
.table-pengembalian th { background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%); color: white; padding: 15px 12px; text-align: left; font-weight: bold; font-size: 14px; border: 1px solid #1e3a5f; }
.table-pengembalian td { padding: 12px 12px; border: 1px solid #ddd; text-align: left; font-size: 13px; }
.table-pengembalian tbody tr:nth-child(even) { background-color: #f8f9fa; }
.table-pengembalian tbody tr:hover { background-color: #e3f2fd; }

/* ===== Badge Status ===== */
.badge-terlambat { 
    color: #d32f2f; 
    font-weight: bold; 
    background-color: #ffebee; 
    padding: 6px 12px; 
    border-radius: 6px; 
    border: 1px solid #d32f2f; 
    display: inline-block;
    min-width: 100px;
    text-align: center;
}

.badge-tepat-waktu { 
    color: #388e3c; 
    font-weight: bold; 
    background-color: #e8f5e8; 
    padding: 6px 12px; 
    border-radius: 6px; 
    border: 1px solid #388e3c; 
    display: inline-block;
    min-width: 100px;
    text-align: center;
}

.badge-denda-lunas { 
    color: #388e3c; 
    font-weight: bold; 
    background-color: #e8f5e8; 
    padding: 4px 8px; 
    border-radius: 5px; 
    border: 1px solid #388e3c; 
}

.badge-denda-belum { 
    color: #d32f2f; 
    font-weight: bold; 
    background-color: #ffebee; 
    padding: 4px 8px; 
    border-radius: 5px; 
    border: 1px solid #d32f2f; 
}

/* ===== Tombol Hapus ===== */
.btn-hapus { 
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); 
    color: white; 
    padding: 8px 16px; 
    border: none; 
    border-radius: 6px; 
    cursor: pointer; 
    font-size: 12px; 
    font-weight: bold; 
    transition: all 0.3s ease; 
    box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
}
.btn-hapus:hover { 
    background: linear-gradient(135deg, #c82333 0%, #dc3545 100%); 
    transform: translateY(-2px); 
    box-shadow: 0 4px 8px rgba(220, 53, 69, 0.4); 
}

/* ===== Empty State ===== */
.table-pengembalian tbody tr td[colspan="8"] { text-align: center; padding: 40px; color: #666; font-style: italic; background-color: #f8f9fa; }
</style>

@section('content')
<div class="pengembalian-header">
    <h2>Pengembalian Buku</h2>
    <button class="btn-primary" onclick="window.location='{{ route('petugas.pengembalian.exportPdf') }}'">Export PDF</button>
</div>

<table class="table-pengembalian">
    <thead>
        <tr>
            <th style="width: 50px; text-align: center;">No</th>
            <th>Nama Peminjam</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th style="width: 130px; text-align: center;">Status</th>
            <th style="width: 150px; text-align: center;">Denda</th>
            <th style="width: 100px; text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pengembalian as $index => $p)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td>{{ $p->user->username ?? '-' }}</td>
            <td>{{ $p->buku->judul ?? '-' }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y') }}</td>
            <td style="text-align: center;">
                @if($p->status_tampil == 'Terlambat')
                    <span class="badge-terlambat">Terlambat</span>
                @else
                    <span class="badge-tepat-waktu">Tepat Waktu</span>
                @endif
            </td>
            <td style="text-align: center;">
                @if($p->status_denda == 'Lunas')
                    <span class="badge-denda-lunas">Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                @else
                    <span class="badge-denda-belum">Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                @endif
            </td>
            <td style="text-align: center;">
                <form action="{{ route('petugas.pengembalian.destroy', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-hapus" onclick="return confirm('Yakin hapus data pengembalian ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8">Belum ada data pengembalian</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection