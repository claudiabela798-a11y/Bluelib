<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h3 { text-align: center; margin-bottom: 20px; }

        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }

        th { background-color: #f0f0f0; }
        
        tbody tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h3>Data Buku</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buku as $index => $b)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $b->judul }}</td>
                <td>{{ $b->penulis }}</td>
                <td>{{ $b->kategori->nama ?? '-' }}</td>
                <td>{{ $b->penerbit ?? '-' }}</td>
                <td>{{ $b->tahun_terbit ?? '-' }}</td>
                <td>{{ $b->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>