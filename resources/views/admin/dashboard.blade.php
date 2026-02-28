@extends('admin.layout.admin')

@section('title', 'Dashboard Admin')

@section('content')

<!-- TOPBAR -->
<div class="top-navbar">
    <h2>Dashboard Admin</h2>
    <div class="nav-right">
        <a href="{{ route('admin.profile') ?? '#' }}" class="profile-btn">
            @if(auth()->user()->photo)
                <img src="{{ asset('storage/'.auth()->user()->photo) }}?v={{ md5(auth()->user()->photo) }}" alt="Profile">
            @else
                <img src="{{ asset('images/profile.png') }}" alt="Profile">
            @endif
            <span>{{ auth()->user()->username }}</span>
        </a>
    </div>
</div>

<h3>Selamat Datang, Admin!</h3>
<p>Ringkasan aktivitas perpustakaan</p>

<!-- KARTU STATISTIK -->
<div class="stat-grid">
    <div class="stat-card">
        <h4>Total User</h4>
        <h2>{{ $totalUser ?? 0 }}</h2>
    </div>
    <div class="stat-card">
        <h4>Total Petugas</h4>
        <h2>{{ $totalPetugas ?? 0 }}</h2>
    </div>
    <div class="stat-card">
        <h4>Total Buku</h4>
        <h2>{{ $totalBuku ?? 0 }}</h2>
    </div>
    <div class="stat-card">
        <h4>Peminjaman Bulan Ini</h4>
        <h2>{{ $pinjamBulanIni ?? 0 }}</h2>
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
        @forelse($aktivitas as $item)
            <tr>
                <td>{{ $item->user->username ?? '-' }}</td>
                <td>{{ $item->buku->judul ?? '-' }}</td>
                <td>{{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') : '-' }}</td>
                <td>{{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') : '-' }}</td>
                <td>
                    <span class="status status-{{ str_replace(' ', '-', $item->status) }}">
                        {{ $item->status }}
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 40px; color: #6b7280;">
                    Belum ada aktivitas
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection