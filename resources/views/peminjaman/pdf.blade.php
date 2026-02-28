<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Peminjaman</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color:#222 }
        .header { text-align:center; margin-bottom:20px }
        .header h2 { margin:0 }
        .meta { margin-bottom:10px }
        .box { border:1px solid #ddd; padding:10px; border-radius:6px; margin-bottom:12px }
        table { width:100%; border-collapse:collapse }
        td, th { padding:6px; vertical-align:top }
        .label { width:35%; color:#555 }
        .value { color:#111; font-weight:600 }
        .footer { margin-top:20px; font-size:12px; color:#666 }
    </style>
</head>
<body>
    <div class="header">
        <h2>BlueLib - Bukti Peminjaman</h2>
        <div style="font-size:12px">Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</div>
    </div>

    <div class="box">
        <table>
            <tr>
                <td class="label">Nama Peminjam</td>
                <td class="value">{{ $peminjaman->user->username ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td class="value">{{ $peminjaman->user->email ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Kode Peminjaman</td>
                <td class="value">{{ $peminjaman->kode_peminjaman ?? $peminjaman->id }}</td>
            </tr>
        </table>
    </div>

    <div class="box">
        <table>
            <tr>
                <td class="label">Judul Buku</td>
                <td class="value">{{ $peminjaman->buku->judul ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Penulis</td>
                <td class="value">{{ $peminjaman->buku->penulis ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Pinjam</td>
                <td class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Kembali</td>
                <td class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td class="value">{{ ucfirst($peminjaman->status) }}</td>
            </tr>
            <tr>
                <td class="label">Denda</td>
                <td class="value">Rp {{ number_format($dendaAmount ?? 0, 0, ',', '.') }}</td>
            </tr>
            @if(($hariTerlambat ?? 0) > 0)
            <tr>
                <td class="label">Hari Terlambat</td>
                <td class="value">{{ $hariTerlambat }} hari</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="footer">
        Terima kasih telah menggunakan BlueLib. Simpan bukti ini sebagai referensi.
    </div>
</body>
</html>
