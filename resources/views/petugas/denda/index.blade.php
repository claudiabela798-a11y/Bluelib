@extends('petugas.layout.petugas')

@section('title', 'Data Denda')

<style>
/* Tema biru tua pekat untuk seluruh halaman */
body { background-color: #f4f7fa; font-family: 'Arial', sans-serif; color: #333; }

/* Tabel utama */
.table-denda { width: 100%; border-collapse: collapse; margin-top: 20px; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); background-color: white; }
.table-denda th { background: linear-gradient(135deg,#1e3a5f 0%,#2c4a6b 100%); color: white; padding: 15px 12px; text-align: left; font-weight: bold; font-size: 14px; border:1px solid #1e3a5f; }
.table-denda td { padding: 12px 12px; border:1px solid #ddd; font-size:13px; }
.table-denda tbody tr:nth-child(even) { background-color: #f8f9fa; }
.table-denda tbody tr:hover { background-color: #e3f2fd; }

/* Badge status */
.badge-status-lunas { color:#388e3c; font-weight:bold; background-color:#e8f5e8; padding:4px 8px; border-radius:5px; border:1px solid #388e3c; }
.badge-status-belum-lunas { color:#d32f2f; font-weight:bold; background-color:#ffebee; padding:4px 8px; border-radius:5px; border:1px solid #d32f2f; }

/* Tombol Lunas */
.btn-lunas { background: linear-gradient(135deg,#1e3a5f 0%,#2c4a6b 100%); color:white; padding:8px 16px; border:none; border-radius:6px; cursor:pointer; font-size:12px; font-weight:bold; transition: all 0.3s ease; box-shadow:0 2px 4px rgba(0,0,0,0.2);}
.btn-lunas:hover { background:linear-gradient(135deg,#2c4a6b 0%,#1e3a5f 100%); transform:translateY(-1px); box-shadow:0 4px 6px rgba(0,0,0,0.3); }
.btn-lunas:disabled { background: linear-gradient(135deg, #9ca3af 0%, #9ca3af 100%); cursor: not-allowed; opacity: 0.6; }
.btn-lunas:disabled:hover { transform: none; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }

/* Pesan kosong data */
.table-denda tbody tr td[colspan="8"] { text-align:center; padding:40px; color:#666; font-style:italic; background-color:#f8f9fa; }

/* Tooltip untuk button disabled */
.tooltip-wrapper { position: relative; display: inline-block; width: 100%; }
</style>

@section('content')
<h1>Data Denda</h1>

@if(session('success'))
<div class="mb-4 p-3 rounded bg-green-100 text-green-800 font-medium">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-4 p-3 rounded bg-red-100 text-red-800 font-medium">
    {{ session('error') }}
</div>
@endif

<div class="overflow-x-auto shadow-md rounded border border-gray-200">
    <table class="table-denda">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Kembali</th>
                <th>Hari Terlambat</th>
                <th>Denda (Rp)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dendas as $index => $denda)
            <tr>
                <td style="text-align:center">{{ $index + 1 }}</td>
                <td>{{ $denda->nama_peminjam ?? '-' }}</td>
                <td>{{ $denda->judul_buku ?? '-' }}</td>
                <td>{{ $denda->tanggal_kembali ? \Carbon\Carbon::parse($denda->tanggal_kembali)->format('d-m-Y') : '-' }}</td>
                

                {{-- Normalisasikan status (hapus underscore) dan pastikan nilai tidak negatif --}}
                @php
                    $hariT = isset($denda->hari_terlambat) ? max(0, $denda->hari_terlambat) : 0;
                    $dendaAmt = isset($denda->denda) ? max(0, $denda->denda) : 0;
                    $statusNorm = trim(ucwords(strtolower(str_replace('_', ' ', $denda->status ?? ''))));
                    
                    // Check apakah user sudah ajukan pengembalian
                    $peminjaman = $denda->peminjaman;
                    // status yang dianggap sudah melalui proses pengembalian (user pernah ajukan)
                    $allowedStatuses = ['menunggu pengembalian', 'terlambat', 'dikembalikan', 'selesai'];
                    $peminjamanStatusValid = $peminjaman && in_array(strtolower($peminjaman->status ?? ''), $allowedStatuses, true);
                    
                @endphp

                <td>{{ $hariT }}</td>
                <td>{{ 'Rp '.number_format($dendaAmt,0,',','.') }}</td>

                <td>
                    @if(strtolower($statusNorm) == 'lunas')
                        <span class="badge-status-lunas">Lunas</span>
                    @else
                        <span class="badge-status-belum-lunas">Belum Lunas</span>
                    @endif
                </td>

                {{-- Tombol Lunas untuk Belum Lunas --}}
                <td style="text-align:center">
                    @if($denda->status == 'Belum Lunas')
                        @if($peminjamanStatusValid)
                                <button class="btn btn-success btn-lunas" onclick="confirmLunas({{ $denda->id }})">Lunas</button>
                        @else
                                <button class="btn btn-secondary btn-lunas" data-id="{{ $denda->id }}" style="opacity:0.6; cursor:not-allowed;">Lunas</button>
                        @endif
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8">Belum ada data denda</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
function confirmLunas(id) {

    // Removed the additional guard check
    if(confirm("Apakah denda ini sudah lunas?")) {
        fetch(`/petugas/denda/${id}/lunas`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        }).then(res => res.json()).then(data => {
            if(data.success){
                alert(data.message || "Denda berhasil ditandai Lunas!");
                location.reload();
            }else{
                alert(data.message || "Terjadi kesalahan!");
            }
        }).catch(err => {
            alert("Terjadi kesalahan: " + err);
        });
    }
}

// keep showCantLunasInfo for manual calls or edge cases
function showCantLunasInfo() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'info',
            title: 'Tidak dapat melunasi',
            text: 'User belum mengajukan pengembalian buku. Minta user untuk mengajukan pengembalian terlebih dahulu.',
            confirmButtonColor: '#1e3a8a'
        });
    } else {
        alert('User belum mengajukan pengembalian buku. Minta user untuk mengajukan pengembalian terlebih dahulu.');
    }
}

// attach handler to all tombol lunas is no longer needed - using inline onclick

</script>
@endsection