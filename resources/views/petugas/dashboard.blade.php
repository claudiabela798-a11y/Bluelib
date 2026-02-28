@extends('petugas.layout.petugas')

@section('title', 'Dashboard Petugas')

@section('content')

<!-- NAVBAR ATAS -->
<div class="top-navbar">
    <h2>Dashboard Petugas</h2>
    <div class="nav-right">
        <a href="{{ route('petugas.notifikasi') }}" class="icon-btn">
            🔔
            @if($menunggu > 0)
                <span class="badge">{{ $menunggu }}</span>
            @endif
        </a>

        <a href="{{ route('petugas.profile') }}" class="profile-btn">
            @if(auth()->user()->photo)
                <img src="{{ asset('storage/'.auth()->user()->photo) }}?v={{ md5(auth()->user()->photo) }}" alt="Profile">
            @else
                <img src="{{ asset('images/profile.png') }}" alt="Profile">
            @endif
            <span>{{ auth()->user()->username }}</span>
        </a>
    </div>
</div>

<h3>Selamat Datang!</h3>
<p>Ringkasan aktivitas perpustakaan hari ini</p>

<!-- KARTU STATISTIK -->
<div class="stat-grid">
    <div class="stat-card">
        <h4>Peminjaman Hari Ini</h4>
        <h2>{{ $peminjamanHariIni }}</h2>
    </div>

    <div class="stat-card">
        <h4>Pengembalian Hari Ini</h4>
        <h2>{{ $pengembalianHariIni }}</h2>
    </div>

    <div class="stat-card">
        <h4>Terlambat</h4>
        <h2>{{ $terlambat }}</h2>
    </div>

    <div class="stat-card">
        <h4>Menunggu Verifikasi</h4>
        <h2>{{ $menunggu }}</h2>
    </div>
</div>

<!-- AKTIVITAS TERBARU -->
<div class="card-box">
    <h3>Aktivitas Terbaru</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @forelse($aktivitasTerbaru as $item)
            <tr>
                <td>{{ $item->user->username }}</td>
                <td>{{ $item->buku->judul }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}</td>
                <td>
                    <span class="status {{ $item->status }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada aktivitas</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<!-- VERIFIKASI KODE -->
<div class="card-box">
    <h3>Verifikasi Kode Peminjaman</h3>
    <form action="{{ route('petugas.cek.kode') }}" method="GET">
    <div class="kode-box">
        <input type="text" name="kode" placeholder="Masukkan Kode Peminjaman" value="{{ request('kode') }}">
        <button type="submit">Cek Kode</button>
    </div>
</form>

@if(request('kode'))
    @if(isset($hasil))
        <div class="hasil-box hasil-success">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                <i class="fas fa-check-circle" style="font-size: 24px; color: #10b981;"></i>
                <strong style="font-size: 16px;">Data Ditemukan</strong>
            </div>
            <p><strong>Nama:</strong> {{ $hasil->user->username }}</p>
            <p><strong>Judul Buku:</strong> {{ $hasil->buku->judul }}</p>
            <p><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($hasil->tanggal_pinjam)->format('d-m-Y') }}</p>
            <p><strong>Tanggal Kembali:</strong> {{ \Carbon\Carbon::parse($hasil->tanggal_kembali)->format('d-m-Y') }}</p>
            <p><strong>Status:</strong> <span style="color: #15803d; font-weight: 500;">{{ ucfirst(str_replace('_', ' ', $hasil->status)) }}</span></p>
            <p><strong>Denda:</strong> <span style="color: #dc2626; font-weight: bold;">Rp {{ number_format($denda, 0, ',', '.') }}</span></p>
        </div>
    @elseif(isset($error))
        <div class="hasil-box hasil-error">
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-times-circle" style="font-size: 24px;"></i>
                <div>
                    <strong>Kode Tidak Ditemukan</strong>
                    <p style="margin: 5px 0 0 0; font-size: 13px;">{{ $error }}</p>
                </div>
            </div>
        </div>
    @endif
@endif
</div>

@endsection