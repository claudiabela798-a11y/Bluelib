<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
<div class="navbar">
  <div class="nav-left">
    <img src="{{ asset('asset/logo.png') }}" alt="BlueLib" class="logo-img">
  </div>
  <div class="nav-center">
    <a href="{{ route('homepage') }}" class="{{ request()->routeIs('homepage') ? 'active' : '' }}">Beranda</a>
    <a href="{{ route('koleksi') }}" class="{{ request()->routeIs('koleksi') ? 'active' : '' }}">Koleksi Buku</a>
    <a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat') ? 'active' : '' }}">Riwayat Peminjaman</a>
  </div>
  <div class="nav-right">
    <a href="{{ route('profil') }}" class="profile-nav">
      <img src="{{ auth()->user()->photo
                  ? asset('storage/'.auth()->user()->photo)
                  : asset('asset/default-profile.png') }}"
           alt="Profile">
    </a>
  </div>
</div>