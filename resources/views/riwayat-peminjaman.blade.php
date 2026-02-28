<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman | BlueLib</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f7fa;
            color: #333;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .main {
            padding: 40px 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .title {
            font-size: 36px;
            font-weight: 800;
            color: #1e3a5f;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .subtitle {
            font-size: 16px;
            color: #6b7280;
        }

        /* Statistik Ringkasan */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .stat-card h3 {
            font-size: 28px;
            color: #1e3a5f;
            margin-bottom: 5px;
        }

        .stat-card p {
            font-size: 14px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Filter Status dan Search */
        .filter-search {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filter-status {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-status label {
            font-size: 16px;
            color: #1e3a5f;
            font-weight: 600;
        }

        .filter-status select {
            padding: 10px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            width: 200px;
            transition: border-color 0.3s ease;
        }

        .filter-status select:focus {
            border-color: #1e3a5f;
            outline: none;
        }

        .search-bar {
            flex: 1;  /* Lebar penuh di kanan */
            max-width: none;
        }

        .search-bar input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .search-bar input:focus {
            border-color: #1e3a5f;
            outline: none;
        }

        /* Kotak Data Peminjaman (Lebar Sesuai Layar) */
        .data-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            padding: 30px;
            width: 100%;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .data-item {
            border-bottom: 1px solid #e5e7eb;
            padding: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .data-item:last-child {
            border-bottom: none;
        }

        .data-left {
            flex: 1;
            min-width: 200px;
        }

        .data-left h4 {
            font-size: 20px;
            color: #1e3a5f;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .data-left p {
            margin: 4px 0;
            font-size: 14px;
            color: #6b7280;
        }

        .data-right {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .status {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status.menunggu { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
        .status.dipinjam { background: linear-gradient(135deg, #4338ca 0%, #3730a3 100%); }
        .status.menunggu-pengembalian { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
        .status.terlambat { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); }
        .status.selesai { background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); }
        .status.dibatalkan { background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%); }

        .btn {
            padding: 10px 18px;
            background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%);
            color: white;
            border-radius: 8px;
            font-size: 13px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        .btn:hover {
            background: linear-gradient(135deg, #2c4a6b 0%, #1e3a5f 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px;
            color: #6b7280;
            font-style: italic;
            font-size: 18px;
        }

        /* Badge Denda (sama seperti petugas) */
        .badge-denda-lunas { 
            color: #388e3c; 
            font-weight: bold; 
            background-color: #e8f5e8; 
            padding: 4px 8px; 
            border-radius: 5px; 
            border: 1px solid #388e3c; 
            display: inline-block;
        }

        .badge-denda-belum { 
            color: #d32f2f; 
            font-weight: bold; 
            background-color: #ffebee; 
            padding: 4px 8px; 
            border-radius: 5px; 
            border: 1px solid #d32f2f; 
            display: inline-block;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .main {
                padding: 20px 10px;
            }
            .title {
                font-size: 28px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .filter-search {
                flex-direction: column;
                align-items: stretch;
            }
            .data-item {
                flex-direction: column;
                align-items: flex-start;
            }
            .data-right {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>

<body>
    @include('layouts.navbar')

    <div class="main">
        <div class="header">
            <div class="title">Riwayat Peminjaman</div>
            <div class="subtitle">Kelola dan lihat riwayat peminjaman buku Anda</div>
        </div>

        <!-- Statistik Ringkasan -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>{{ $riwayat->where('status', 'menunggu')->count() }}</h3>
                <p>Menunggu</p>
            </div>
            <div class="stat-card">
                <h3>{{ $riwayat->whereIn('status', ['dipinjam', 'menunggu pengembalian'])->count() }}</h3>
                <p>Dipinjam</p>
            </div>
            <div class="stat-card">
                <h3>{{ $riwayat->where('status', 'terlambat')->count() }}</h3>
                <p>Terlambat</p>
            </div>
            <div class="stat-card">
                <h3>{{ $riwayat->where('status', 'selesai')->count() }}</h3>
                <p>Selesai</p>
            </div>
            <div class="stat-card">
                <h3>{{ $riwayat->where('status', 'dibatalkan')->count() }}</h3>  <!-- Ubah ke 'dibatalkan' -->
                <p>Dibatalkan</p>
            </div>
        </div>

        <!-- Filter Status dan Search -->
        <div class="filter-search">
            <div class="filter-status">
                <label for="status-select">Filter Status:</label>
                <select id="status-select">
                    <option value="">Semua</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="menunggu pengembalian">Menunggu Pengembalian</option>
                    <option value="terlambat">Terlambat</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>  <!-- Value 'dibatalkan' -->
                </select>
            </div>
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Cari judul buku...">
            </div>
        </div>

        <!-- Kotak Data Peminjaman (Lebar Sesuai Layar) -->
        <div class="data-container" id="dataContainer">
            @php
                $uniqueRiwayat = $riwayat->unique('id');
            @endphp
            @forelse ($uniqueRiwayat as $item)
            <div class="data-item" data-status="{{ $item->status == 'dibatalkan' ? 'dibatalkan' : ($item->status == 'menunggu pengembalian' ? 'menunggu-pengembalian' : $item->status) }}" data-title="{{ strtolower($item->buku->judul ?? '') }}">
                <div class="data-left">
                    <h4>{{ $item->buku->judul ?? '-' }}</h4>
                    @if($item->status == 'menunggu')
                        <p><strong>Durasi:</strong> {{ $item->jumlah_hari ?? '-' }} Hari</p>
                        <p><strong>Tanggal Pinjam:</strong> {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') : '-' }}</p>
                        <p><strong>Tanggal Kembali:</strong> {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') : '-' }}</p>
                    @elseif($item->status == 'dipinjam')
                        <p><strong>Tanggal Pinjam:</strong> {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') : '-' }}</p>
                        <p><strong>Tanggal Kembali:</strong> {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') : '-' }}</p>
                    @elseif($item->status == 'menunggu pengembalian')
                        <p><strong>Tanggal Pinjam:</strong> {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') : '-' }}</p>
                        <p><strong>Tanggal Kembali:</strong> {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') : '-' }}</p>
                    @elseif($item->status == 'terlambat')
                        <p><strong>Tanggal Kembali:</strong> {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') : '-' }}</p>
                        @php
                            // Prefer nilai hari terlambat dari record Denda jika ada, kalau tidak pakai properti yang dihitung
                            $hariTerlambat = null;
                            if(is_object($item->denda) && isset($item->denda->hari_terlambat)) {
                                $hariTerlambat = max(0, (int) $item->denda->hari_terlambat);
                            } else {
                                $hariTerlambat = $item->hari_terlambat ?? 0;
                            }

                            // Prefer record denda jika ada, kalau tidak pakai computed_denda dari controller
                            if(is_object($item->denda) && isset($item->denda->denda)) {
                                $dendaAmount = max(0, $item->denda->denda);
                            } else {
                                $dendaAmount = $item->computed_denda ?? 0;
                            }
                        @endphp

                        <p><strong>Hari Terlambat:</strong> {{ $hariTerlambat }} Hari</p>
                        <p><strong>Denda:</strong> Rp {{ number_format($dendaAmount ?? 0, 0, ',', '.') }}</p>
                    @elseif($item->status == 'selesai')
                        <p><strong>Tanggal Pinjam:</strong> {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') : '-' }}</p>
                        <p><strong>Tanggal Kembali:</strong> {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') : '-' }}</p>
                    @elseif($item->status == 'dibatalkan')
                        <p><strong>Tanggal Pinjam:</strong> {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') : '-' }}</p>
                        <p><strong>Tanggal Kembali:</strong> {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') : '-' }}</p>
                        <p><strong>Keterangan:</strong> {{ $item->alasan_ditolak ?? '-' }}</p>
                    @endif
                </div>
                <div class="data-right">
                    <span class="status {{ $item->status == 'dibatalkan' ? 'dibatalkan' : ($item->status == 'menunggu pengembalian' ? 'menunggu-pengembalian' : $item->status) }}">{{ $item->status == 'dibatalkan' ? 'Dibatalkan' : $item->status }}</span>
                    @if(in_array($item->status, ['dipinjam', 'menunggu pengembalian', 'terlambat', 'selesai']))
                        <a href="{{ route('peminjaman.detail', $item->id) }}" class="btn">Lihat Detail</a>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state">Belum ada riwayat peminjaman 📚</div>
            @endforelse
        </div>
    </div>

    <script>
    const searchInput = document.getElementById('searchInput');
    const statusSelect = document.getElementById('status-select');
    const items = document.querySelectorAll('.data-item');

    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        // 🔥 UBAH SPASI JADI HYPHEN biar cocok dengan data-status
        const selectedStatus = statusSelect.value.replace(' ', '-');

        items.forEach(item => {
            const title = item.dataset.title;
            const status = item.dataset.status;
            const matchesSearch = title.includes(searchTerm);
            const matchesStatus = selectedStatus === '' || status === selectedStatus;

            item.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', applyFilters);
    statusSelect.addEventListener('change', applyFilters);
</script>
</body>
</html>