<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Homepage | BlueLib</title>
<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Poppins',sans-serif;}
body{background:#f4f6fb;}
.main{padding:40px 50px;}

/* HERO */
.hero{background:white;border-radius:24px;padding:40px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 14px 40px rgba(0,0,0,.08);margin-bottom:22px;height:320px;}
.hero-text h1{font-size:34px;color:#0b1b6f;}
.hero-text p{margin-top:10px;color:#555;max-width:420px;line-height:1.6;}
.hero-img{width:460px;height:300px;background:url("{{ asset('asset/hera.png') }}") no-repeat center;background-size:contain;}

/* SEARCH & KOLEKSI */
.search-row{display:grid;grid-template-columns:1fr 220px;gap:16px;margin-bottom:18px;}

/* SEARCH BOX - UPDATE DENGAN BUTTON */
.search-box{
    background: rgba(255, , 0.255, 25598);
    backdrop-filter: blur(15px);
    border-radius: 14px;
    padding: 14px 18px;
    display: flex;
    align-items: center;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    border: 2px solid rgba(0, 31, 63, 0.1);
    transition: all 0.3s ease;
}

.search-box:hover {
    border-color: #001f3f;
    box-shadow: 0 10px 25px rgba(0, 31, 63, 0.2);
}

.search-box input{
    border: none;
    outline: none;
    width: 100%;
    font-size: 14px;
    background: transparent;
}

.search-box .search-btn{
    background: linear-gradient(135deg, #001f3f, #003366);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 8px 12px;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 10px rgba(0, 31, 63, 0.3);
    margin-left: 10px;
}

.search-box .search-btn:hover {
    background: linear-gradient(135deg, #003366, #001f3f);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 31, 63, 0.4);
}

.search-box .search-btn:active {
    transform: translateY(0) scale(0.98);
    box-shadow: 0 2px 5px rgba(0, 31, 63, 0.3);
    background: linear-gradient(135deg, #001f3f, #001f3f);
}

/* KOLEKSI BTN */
.koleksi-btn{
    background: linear-gradient(135deg, #001f3f, #003366);
    color: white;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-size: 14px;
    text-decoration: none;
    box-shadow: 0 8px 20px rgba(0, 31, 63, 0.3);
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
    animation: pulseBtn 2s infinite;
}

@keyframes pulseBtn {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.02); }
}

.koleksi-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.koleksi-btn:hover::before {
    left: 100%;
}

.koleksi-btn:hover {
    background: linear-gradient(135deg, #003366, #001f3f);
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 12px 30px rgba(0, 31, 63, 0.4);
}

.koleksi-btn:active {
    transform: translateY(-1px) scale(0.98);
    box-shadow: 0 4px 10px rgba(0, 31, 63, 0.3);
    background: linear-gradient(135deg, #001f3f, #001f3f);
}

/* KOTAK PERINGATAN DENDA */
.denda-warning{background: linear-gradient(135deg, #facc15, #f59e0b); color: #92400e; border-radius: 14px; padding: 15px 20px; margin-bottom: 22px; text-align: center; box-shadow: 0 6px 15px rgba(245, 158, 11, 0.3); width: 100%; font-size: 14px; font-weight: bold; border: 2px solid #d97706;}

/* ✅ KOTAK NOTIFIKASI (BARU) */
.notif-warning{background: linear-gradient(135deg, #f87171, #ef4444); color: white; border-radius: 14px; padding: 15px 20px; margin-bottom: 18px; text-align: left; box-shadow: 0 6px 15px rgba(239, 68, 68, 0.3); width: 100%; font-size: 14px; border: 2px solid #dc2626;}
.notif-warning strong{display: block; margin-bottom: 8px;}
.notif-warning ul{list-style: none; padding-left: 0; margin: 0;}
.notif-warning li{margin-bottom: 5px;}

/* BOOK SECTION */
.book-section{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:20px;}

/* BOOK CARD - EFEK MENGAMBANG LEBIH SUBTLE */
.book-card{
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: 2px solid rgba(0, 31, 63, 0.1);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
    animation: fadeInCard 0.6s ease-out;
}

@keyframes fadeInCard {
    from { opacity: 0; transform: translateY(20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.book-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0, 31, 63, 0.05), rgba(255, 255, 255, 0.1));
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 1;
}

.book-card:hover::before {
    opacity: 1;
}

.book-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 20px 40px rgba(0, 31, 63, 0.2);
    border-color: #001f3f;
}

.book-card img{
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 15px;
    transition: transform 0.4s ease;
    position: relative;
    z-index: 2;
}

.book-card:hover img {
    transform: scale(1.05);
}

.book-card h3{
    font-size: 14px;
    margin-top: 12px;
    color: #001f3f;
    font-weight: 600;
    position: relative;
    z-index: 2;
    transition: color 0.3s ease;
}

.book-card:hover h3 {
    color: #003366;
}

.book-card p{
    font-size: 12px;
    color: #6b7280;
    margin-top: 4px;
    position: relative;
    z-index: 2;
}

.detail-btn{
    display: inline-block;
    margin-top: 12px;
    padding: 12px 24px;
    background: linear-gradient(135deg, #001f3f, #003366);
    color: white;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 6px 15px rgba(0, 31, 63, 0.3);
    position: relative;
    z-index: 2;
    overflow: hidden;
    width: 100%;
    text-align: center;
}

.detail-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.6s ease;
}

.detail-btn:hover::before {
    left: 100%;
}

.detail-btn:hover {
    background: linear-gradient(135deg, #003366, #001f3f);
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 31, 63, 0.4);
}

.detail-btn:active {
    transform: translateY(-1px) scale(0.98);
    box-shadow: 0 4px 10px rgba(0, 31, 63, 0.3);
    background: linear-gradient(135deg, #001f3f, #001f3f);
}

/* INFO BOX - HAPUS EFEK HOVER DAN ACTIVE BIAR TIDAK MENGAMBANG */
.info-box{
    background: rgba(229, 231, 235, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 18px 24px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 28px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: 2px solid rgba(0, 31, 63, 0.1);
}

.info-item{
    display: flex;
    gap: 12px;
    font-size: 14px;
    color: #374151;
    background: rgba(255, 255, 255, 0.8);
    border-radius: 12px;
    padding: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    /* Hapus cursor: pointer biar tidak kayak button */
    /* Hapus transition biar tidak ada efek */
}

.info-item strong{
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #001f3f;
}

.section-title{font-size:22px;font-weight:600;color:#0b1b6f;margin-bottom:18px;}

/* RESPONSIVE */
@media (max-width: 768px) {
    .book-section { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; }
    .book-card { padding: 12px; }
    .book-card img { height: 160px; }
    .hero { flex-direction: column; height: auto; text-align: center; }
    .hero-img { width: 100%; height: 200px; }
    .koleksi-btn { font-size: 12px; padding: 10px; }
    .info-box { grid-template-columns: 1fr; gap: 15px; }
}
</style>
</head>
<body>

{{-- INCLUDE NAVBAR --}}
@include('layouts.navbar')

<div class="main">

  <!-- HERO -->
  <div class="hero">
    <div class="hero-text">
      <h1>Halo, {{ Auth::user()->username }} 👋</h1>
      <p>
        Selamat datang di BlueLib!<br>
        Akses koleksi buku dan riwayat peminjamanmu dengan cepat dan mudah.
      </p>
    </div>
    <div class="hero-img"></div>
  </div>

  <!-- SEARCH & KOLEKSI -->
  <div class="search-row">
    <form class="search-box" method="GET" action="{{ route('homepage') }}">
      <input type="text" name="q" placeholder="Cari buku..." value="{{ request('q') }}">
      <button type="submit" class="search-btn">🔍 Cari</button>
    </form>

    <a href="{{ route('koleksi.saya') }}" class="koleksi-btn">
      📚 Koleksi Saya
    </a>
  </div>

  <!-- KOTAK NOTIFIKASI (HANYA JIKA ADA NOTIFIKASI) -->
@if(isset($notifikasis) && $notifikasis->count() > 0)
    <div class="notif-warning">
        <strong>📢 Peringatan:</strong>
        <ul>
            @foreach($notifikasis as $notif)
                <li>- {{ $notif->isi }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- KOTAK PERINGATAN DENDA (HANYA JIKA ADA DENDA BELUM LUNAS) -->
@if($denda > 0)
    <div class="denda-warning">
        ⚠️ Anda memiliki denda Rp {{ number_format($denda, 0, ',', '.') }} yang belum dibayar. Temui petugas untuk pembayaran.
    </div>
@endif

  <!-- BUKU -->
  <h2 class="section-title">Buku yang mungkin kamu suka</h2>
  <div class="book-section">
    @forelse($books as $book)
      <div class="book-card">
        <img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->judul }}">
        <h3>{{ $book->judul }}</h3>
        <p>{{ $book->penulis }}</p>
        <a href="{{ route('buku.detail', $book->id) }}" class="detail-btn">Detail</a>
      </div>
    @empty
      <p>Tidak ada buku tersedia.</p>
    @endforelse
  </div>

  <!-- INFO PERPUSTAKAAN (DI BAWAH BUKU) -->
  <div class="info-box">
    <div class="info-item">
      🕒
      <div><strong>Jam Buka</strong>Senin - Jumat : 08.00 - 18.00</div>
    </div>
    <div class="info-item">
      ⏰
      <div><strong>Jam Tutup</strong>Sabtu - Minggu</div>
    </div>
    <div class="info-item">
      📍
      <div><strong>Lokasi</strong>Perpustakaan Bluelib</div>
    </div>
  </div>

</div>
</body>
</html>
