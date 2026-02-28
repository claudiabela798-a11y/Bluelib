<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Koleksi Buku | BlueLib</title>

<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

<style>
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: 'Poppins', sans-serif;
}

body {
  background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0f172a 100%);
  color: #ffffff;
  min-height: 100vh;
  position: relative;
  overflow-x: hidden;
}

.main {
  padding: 40px 60px;
  position: relative;
  z-index: 1;
}

.filter-bar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 40px;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(20px);
  border-radius: 20px;
  padding: 20px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.filter-left {
  display: flex;
  gap: 16px;
  flex-wrap: wrap;
}

.filter-left a.filter-btn {
  padding: 12px 24px;
  border-radius: 12px;
  border: 1px solid #c7c7c7;
  background: #fff;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
  text-decoration: none;
  color: #444;
}

.filter-left a.filter-btn.active {
  background: linear-gradient(135deg, #1e3a8a, #0f172a);
  color: #fff;
  border: none;
}

.filter-right input {
  padding: 12px 20px;
  width: 250px;
  border-radius: 12px;
  border: 1px solid #c7c7c7;
}

.book-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 30px;
}

.book-card {
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  overflow: hidden;
  transition: all 0.3s ease;
}

.book-card:hover {
  transform: translateY(-6px);
}

.book-card img {
  width: 100%;
  height: 260px;
  object-fit: cover;
}

.book-info {
  padding: 16px;
}

.book-info h3 {
  font-size: 14px;
  color: #1e3a8a;
  font-weight: 600;
}

.book-info p {
  font-size: 12px;
  color: #555;
}

.detail-btn {
  display: block;
  margin-top: 12px;
  padding: 8px;
  text-align: center;
  background: linear-gradient(135deg, #1e3a8a, #0f172a);
  color: #fff;
  border-radius: 10px;
  text-decoration: none;
  font-size: 13px;
}

.empty {
  text-align: center;
  grid-column: 1 / -1;
  padding: 60px;
  color: #64748b;
  background: rgba(255, 255, 255, 0.9);
  border-radius: 20px;
}
</style>
</head>

<body>

@include('layouts.navbar')

<div class="main">

  <div class="filter-bar">
    <div class="filter-left">
      @php
        $kategoriSelected = request('kategori') ?? 'all';
        $kategoriList = \App\Models\Kategori::orderBy('nama')->get();
      @endphp

      <!-- ALL -->
      <a href="{{ route('koleksi', ['kategori' => 'all', 'q' => request('q')]) }}"
         class="filter-btn {{ $kategoriSelected == 'all' ? 'active' : '' }}">
         ALL
      </a>

      <!-- Dynamic kategori -->
      @foreach($kategoriList as $kategori)
        <a href="{{ route('koleksi', ['kategori' => $kategori->nama, 'q' => request('q')]) }}"
           class="filter-btn {{ $kategoriSelected == $kategori->nama ? 'active' : '' }}">
           {{ $kategori->nama }}
        </a>
      @endforeach
    </div>

    <div class="filter-right">
      <form action="{{ route('koleksi') }}" method="GET">
        <input type="text" name="q" placeholder="Cari Buku..." value="{{ request('q') }}">
        @if(request('kategori'))
          <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        @endif
      </form>
    </div>
  </div>

  <div class="book-grid">
    @forelse($books as $item)
      <div class="book-card">
        <img src="{{ $item->cover 
                    ? asset('storage/'.$item->cover) 
                    : asset('asset/default-cover.png') }}"
             alt="{{ $item->judul }}">

        <div class="book-info">
          <h3>{{ $item->judul }}</h3>
          <p>{{ $item->penulis }}</p>

          <a href="{{ route('buku.detail', $item->id) }}"
             class="detail-btn">
             Detail
          </a>
        </div>
      </div>
    @empty
      <div class="empty">
        📚 Belum ada buku tersedia.
      </div>
    @endforelse
  </div>

</div>

</body>
</html>