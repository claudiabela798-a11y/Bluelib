<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>BlueLib — Mockup (Closer Match)</title>

  <style>
    :root{
      --bg:#f3f5f9;
      --card:#ffffff;
      --nav-bg: #ffffff;
      --primary:#17194e;
      --accent:#1f39c8;
      --muted:#6b7086;
      --shadow-lg: 0 20px 50px rgba(15,22,63,0.12);
      --shadow-sm: 0 8px 24px rgba(15,22,63,0.06);
      --radius:12px;
      --container:1180px;
    }

    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: linear-gradient(180deg, var(--bg) 0%, #ffffff 20%);
      color:var(--primary);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    /* Top navigation */
    .topbar{
      position:sticky;
      top:0;
      z-index:80;
      background:var(--nav-bg);
      border-bottom:1px solid rgba(12, 15, 86, 0.06);
      backdrop-filter: blur(6px);
    }
    .nav{
      max-width:var(--container);
      margin:0 auto;
      display:flex;
      align-items:center;
      justify-content:space-between; /* logo left, controls right */
      padding:18px 22px;
      gap:12px;
    }

    /* logo container */
    .logo{
      display:flex;
      align-items:center;
      gap:20px;
      /* ensure logo sits at left */
      margin:0;
    }
    .logo-img{
      height: 50px;      /* adjust size to match mockup */
      width:auto;
      display:block;
    }

    /* rest of your styles (hero, cards etc) kept as before */
    .hero-wrap{ max-width:var(--container); margin:26px auto; padding:0 18px; }
    .hero{
      display:grid;
      grid-template-columns: 1fr 460px;
      gap:0;
      align-items:stretch;
      background: linear-gradient(90deg, rgba(255,255,255,1) 60%, rgba(245,248,255,0.6));
      border-radius:14px;
      overflow:hidden;
      box-shadow: var(--shadow-lg);
      border:1px solid rgba(17,24,71,0.04);
      min-height:360px;
    }
    .hero-left{ padding:56px 64px; display:flex; flex-direction:column; justify-content:center; }
    .hero-title{ margin:0 0 18px 0; color:var(--primary); font-size:44px; line-height:1.02; font-weight:800; letter-spacing:-0.01em; max-width:720px; }
    .hero-desc{ margin:0 0 34px 0; color:var(--muted); font-size:16px; max-width:640px; line-height:1.7; }
    .cta{ display:inline-flex; align-items:center; justify-content:center; gap:10px; background: linear-gradient(180deg,var(--accent), #101c64); color:white; padding:10px 30px; border-radius:20px; font-weight:700; box-shadow: 0 14px 36px rgba(31,57,200,0.22); border:none; cursor:pointer; text-decoration:none; transition: transform .12s ease, box-shadow .12s ease; }
    .cta:hover{ transform:translateY(-4px); box-shadow: 0 22px 30px rgba(31,57,200,0.30); }

    /* hero image path: sesuaikan jika kamu pindah file */
    .hero-right{
      position:relative;
      background-image: url("{{ asset('asset/hero.png') }}"); /* sesuaikan path jika kamu sudah pindah */
      background-size:cover;
      background-position:center;
      min-height:360px;
    }
    .hero-right::before{ content:""; position:absolute; inset:0; background: linear-gradient(90deg, rgba(255,255,255,0.96) 0%, rgba(255,255,255,0.5) 25%, rgba(255,255,255,0) 60%); pointer-events:none; }

    /* fitur/cards/footer (tetap sama) */
    .section{ max-width:var(--container); margin:28px auto 42px; padding:28px 20px 6px; }
    .why-title{ text-align:center; font-weight:800; font-size:26px; color:var(--primary); margin-bottom:8px; }
    .subtitle{ text-align:center; color:var(--muted); margin-bottom:20px; }
    .line{ height:1px; background: linear-gradient(90deg, rgba(23,25,78,0.02), rgba(23,25,78,0.06), rgba(23,25,78,0.02)); margin: 6px auto 26px; max-width:820px; border-radius:2px; }

    .cards{ display:grid; grid-template-columns: repeat(4, 1fr); gap:20px; padding:20px 8px 28px; }
    .card{ background:var(--card); border-radius:12px; padding:18px; border:1px solid rgba(23,25,78,0.06); box-shadow: 0 8px 20px rgba(11,18,47,0.04); transition:transform .16s ease, box-shadow .16s ease; display:flex; gap:14px; align-items:flex-start; }
    .icon-wrap{ min-width:58px; height:58px; border-radius:12px; background: linear-gradient(180deg, #ffffff 0%, rgba(47,76,255,0.03) 100%); display:flex; align-items:center; justify-content:center; border:1px solid rgba(31,43,122,0.06); color:var(--accent); flex-shrink:0; box-shadow: 0 6px 18px rgba(31,57,200,0.04) inset; }
    .card h3{ margin:2px 0 8px; font-size:16px; color:var(--primary); font-weight:700; }
    .card p{ margin:0; color:var(--muted); font-size:13px; line-height:1.5; }

    .footer{ max-width:var(--container); margin:12px auto 48px; padding:12px 20px; color: #9aa0b6; font-size:13px; display:flex; justify-content:flex-end; align-items:center; }

    @media (max-width:1150px){ .hero{ grid-template-columns: 1fr 420px; } .hero-title{ font-size:40px } .cards{ grid-template-columns: repeat(2,1fr); } }
    @media (max-width:860px){ .hero{ grid-template-columns: 1fr; } .hero-right{ order: -1; height:300px; } .hero-left{ padding:36px 26px; } .hero-title{ font-size:32px; } .cards{ grid-template-columns: repeat(2,1fr); } }
    @media (max-width:520px){ .nav{ padding:12px 14px; } .logo .text{ font-size:18px; } .hero-left{ padding:24px 18px; } .hero-title{ font-size:22px; line-height:1.08; } .cta{ padding:12px 18px; font-size:14px; } .cards{ grid-template-columns:1fr; gap:14px; } .footer{ justify-content:center; } }

/* Hover / floating effect for feature cards */
.card {
  transition: transform .18s cubic-bezier(.22,.9,.24,1), box-shadow .18s cubic-bezier(.22,.9,.24,1);
  will-change: transform;
  cursor: default;
}

.card:hover {
  transform: translateY(-12px);
  box-shadow: 0 28px 48px rgba(11,18,47,0.12);
  z-index: 6; /* pastikan tampil di atas yang lain */
}

/* Jika mau ada tombol kecil di tiap kartu, gunakan class .action-btn (opsional) */
.card .action-btn {
  display: inline-block;
  margin-top: 12px;
  padding: 8px 14px;
  background: linear-gradient(180deg,var(--accent), #243bbf);
  color: #fff;
  font-weight: 700;
  border-radius: 10px;
  text-decoration: none;
  box-shadow: 0 8px 20px rgba(31,57,200,0.14);
  transition: transform .12s ease, box-shadow .12s ease;
}
.card .action-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 28px rgba(31,57,200,0.18);
}

  </style>
</head>
<body>

  <!-- Header -->
<header class="topbar" role="banner">
  <div class="nav" aria-label="Main navigation">
    <div class="logo">
      <img class="logo-img" src="{{ asset('asset/logo.png') }}" alt="BlueLib Logo">
    </div>
  </div>
</header>

<!-- Hero -->
<main>
  <div class="hero-wrap">
    <section class="hero" aria-labelledby="hero-title">
      <div class="hero-left">
        <h1 id="hero-title" class="hero-title">
          Selamat Datang di Perpustakaan<br>Digital untuk semua!
        </h1>

        <p class="hero-desc">
          Platform perpustakaan modern yang membantu kamu menemukan koleksi buku, melakukan booking, dan peminjaman dengan mudah.
        </p>

        <!-- UBAH href di bawah menjadi route register atau login -->
        <!-- Jika kamu mau user langsung ke login: -->
        <a href="{{ route('login') }}" class="cta" role="button">Mulai Sekarang</a>

        <!-- Jika mau ke register, ganti route('login') jadi route('register') -->
      </div>

      <div class="hero-right" role="img" aria-label="Ilustrasi orang membaca di kursi biru"></div>
    </section>
  </div>
</main>
    <!-- Kenapa Memilih -->
    <section class="section" aria-labelledby="why">
      <h2 id="why" class="why-title">Kenapa Memilih BlueLib?</h2>
      <div class="subtitle">Solusi praktis untuk akses, dan peminjaman buku.</div>
      <div class="line" aria-hidden="true"></div>

      <div class="cards" role="list">
        <article class="card" role="listitem">
          <div class="icon-wrap" aria-hidden="true">
            <!-- magnifier -->
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M21 21l-4.5-4.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <h3>Cari Buku Lebih Cepat</h3>
            <p>Temukan buku berdasarkan judul, penulis, atau kategori dengan pencarian yang cerdas.</p>
          </div>
        </article>

        <article class="card" role="listitem">
          <div class="icon-wrap" aria-hidden="true">
            <!-- calendar -->
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/>
              <path d="M16 3v4M8 3v4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <h3>Pinjam Sebelum Datang</h3>
            <p>Pesan buku lebih dulu, ambil tanpa antre — hemat waktu ketika berkunjung.</p>
          </div>
        </article>

        <article class="card" role="listitem">
          <div class="icon-wrap" aria-hidden="true">
            <!-- book -->
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3 6.5A2.5 2.5 0 015.5 4H20v15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M3 19.5A2.5 2.5 0 015.5 17H20" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <h3>Peminjaman Lebih Teratur</h3>
            <p>Pantau status pinjaman dan tenggat waktu agar tidak terlambat.</p>
          </div>
        </article>

        <article class="card" role="listitem">
          <div class="icon-wrap" aria-hidden="true">
            <!-- clock -->
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/>
              <path d="M12 7v6l4 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div>
            <h3>Hemat Waktu & Tenaga</h3>
            <p>Datang ke perpustakaan dengan tujuan jelas dan layanan yang cepat.</p>
          </div>
        </article>
      </div>
    </section>

    <div class="footer" role="contentinfo">
      <div>Copyright • 2026 BlueLib</div>
    </div>
  </main>

</body>
</html>