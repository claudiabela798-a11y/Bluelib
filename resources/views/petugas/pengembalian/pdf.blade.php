<!DOCTYPE html>
<html>
<head>
    <title>Pengembalian Buku</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h3 { text-align: center; margin-bottom: 20px; }

        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }

        th { background-color: #f0f0f0; }
        
        .status-terlambat { color: red; font-weight: bold; }
        .status-tepat { color: green; font-weight: bold; }

        tbody tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h3>Data Pengembalian Buku</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengembalian as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->user->username ?? '-' }}</td>
                <td>{{ $p->buku->judul ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali_aktual ?? $p->tanggal_kembali)->format('d-m-Y') }}</td>
                <td class="{{ $p->status == 'terlambat' ? 'status-terlambat' : 'status-tepat' }}">
                    {{ $p->status == 'terlambat' ? 'Terlambat' : 'Tepat Waktu' }}
                </td>
                <td>Rp {{ number_format($p->denda ?? 0, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>