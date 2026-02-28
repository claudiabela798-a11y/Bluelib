<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Peminjaman</title>
    <!-- CSS khusus notifikasi -->
    <link rel="stylesheet" href="{{ asset('css/petugas.css') }}">
</head>
<body>

<div class="notifikasi-page">

    <!-- Header -->
    <div class="notifikasi-header">
        <h2>Notifikasi Peminjaman</h2>
        <a href="{{ url()->previous() }}" class="close-btn">✕</a>
    </div>

    <!-- Section 1: Pengajuan Peminjaman Baru -->
    <div style="margin-bottom: 30px;">
        <h3 style="margin-bottom: 15px; color: #1e3a5f; font-size: 18px; font-weight: 600;">
            📤 Pengajuan Peminjaman Baru
        </h3>
        <div class="notifikasi-list">
            @forelse($peminjamanMenunggu as $item)
            <div class="notifikasi-item">
               <img src="{{ asset('storage/' . $item->buku->cover) }}" alt="Sampul Buku" class="notif-cover">

                <div class="notif-content">
                    <div class="notif-info">
                        <span><strong>User:</strong> {{ $item->user->username }}</span>
                        <span><strong>Buku:</strong> {{ $item->buku->judul }}</span>
                        <span class="notifikasi-time">{{ $item->created_at->format('H:i, d M Y') }}</span>
                    </div>
                    <a href="{{ route('petugas.peminjaman.index') }}" class="detail-btn btn-info">Lihat Detail</a>
                </div>
            </div>
            @empty
            <p class="notif-empty">Belum ada pengajuan peminjaman baru.</p>
            @endforelse
        </div>
    </div>

    <!-- Section 2: Pengajuan Pengembalian Buku -->
    <div>
        <h3 style="margin-bottom: 15px; color: #1e3a5f; font-size: 18px; font-weight: 600;">
            📥 Pengajuan Pengembalian Buku
        </h3>
        <div class="notifikasi-list">
            @forelse($pengembalianMenunggu as $item)
            <div class="notifikasi-item">
               <img src="{{ asset('storage/' . $item->buku->cover) }}" alt="Sampul Buku" class="notif-cover">

                <div class="notif-content">
                    <div class="notif-info">
                        <span><strong>User:</strong> {{ $item->user->username }}</span>
                        <span><strong>Buku:</strong> {{ $item->buku->judul }}</span>
                        <span class="notifikasi-time">{{ $item->created_at->format('H:i, d M Y') }}</span>
                    </div>
                    <a href="{{ route('petugas.peminjaman.index') }}" class="detail-btn btn-info">Lihat Detail</a>
                </div>
            </div>
            @empty
            <p class="notif-empty">Belum ada pengajuan pengembalian.</p>
            @endforelse
        </div>
    </div>

</div>

</body>
</html>