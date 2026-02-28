<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Buku | BlueLib</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
body { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 25%, #0f172a 50%, #1e3a8a 75%, #0f172a 100%); color: #ffffff; padding: 40px; min-height: 100vh; position: relative; overflow-x: hidden; }
body::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(circle at 15% 25%, rgba(255, 215, 0, 0.08) 0%, transparent 45%), radial-gradient(circle at 85% 75%, rgba(255, 215, 0, 0.08) 0%, transparent 45%); animation: elegantDrift 25s ease-in-out infinite alternate; z-index: -1; }
@keyframes elegantDrift { 0% { transform: translateY(0px) translateX(0px) rotate(0deg); } 33% { transform: translateY(-40px) translateX(25px) rotate(2deg); } 66% { transform: translateY(20px) translateX(-20px) rotate(-2deg); } 100% { transform: translateY(-60px) translateX(15px) rotate(1deg); } }
.container { max-width: 1200px; margin: auto; position: relative; z-index: 1; }
.back-btn { display: inline-block; margin-bottom: 30px; padding: 12px 24px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(25px); border: 1px solid rgba(255, 215, 0, 0.3); border-radius: 30px; text-decoration: none; font-weight: 600; color: #ffffff; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4); transition: all 0.5s ease; position: relative; overflow: hidden; }
.back-btn::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.4), transparent); transition: left 0.6s ease; }
.back-btn:hover::before { left: 100%; }
.back-btn:hover { background: rgba(255, 255, 255, 0.25); transform: translateY(-5px) scale(1.08); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); }
.detail-wrapper { display: flex; gap: 50px; align-items: flex-start; background: rgba(255, 255, 255, 0.99); backdrop-filter: blur(30px); border-radius: 25px; padding: 40px; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5); border: 1px solid rgba(255, 215, 0, 0.2); animation: elegantFadeIn 1s ease-out; }
@keyframes elegantFadeIn { from { opacity: 0; transform: translateY(50px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
.cover { width: 320px; height: 450px; object-fit: cover; border-radius: 25px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4); transition: all 0.6s ease; border: 2px solid rgba(255, 215, 0, 0.3); }
.cover:hover { transform: scale(1.08) rotate(3deg); box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5); }
.info { flex: 1; }
.title { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #1e3a8a; margin-bottom: 25px; text-shadow: 0 3px 6px rgba(0, 0, 0, 0.2); position: relative; }
.title::after { content: ''; position: absolute; bottom: -6px; left: 0; width: 100px; height: 4px; background: linear-gradient(90deg, #1e3a8a, #ffd700); border-radius: 2px; }
.badge { display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #22c55e, #16a34a); color: #fff; border-radius: 30px; font-size: 14px; font-weight: 600; margin-bottom: 25px; box-shadow: 0 6px 15px rgba(34, 197, 94, 0.5); animation: elegantPulse 3s ease-in-out infinite; }
@keyframes elegantPulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
.meta { margin-bottom: 12px; color: #64748b; font-size: 15px; font-weight: 500; display: flex; align-items: center; }
.meta::before { content: '✦'; color: #ffd700; font-size: 16px; margin-right: 10px; }
.buttons { margin-top: 45px; display: flex; gap: 25px; align-items: center; flex-wrap: wrap; }
.pinjam-btn { padding: 15px 35px; background: linear-gradient(135deg, #1e1b7a, #0f172a); color: #fff; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 15px; box-shadow: 0 10px 25px rgba(30, 27, 122, 0.6); transition: all 0.5s ease; position: relative; overflow: hidden; }
.pinjam-btn::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.4), transparent); transition: left 0.6s ease; }
.pinjam-btn:hover::before { left: 100%; }
.pinjam-btn:hover { transform: translateY(-6px) scale(1.05); box-shadow: 0 15px 35px rgba(30, 27, 122, 0.7); }
.koleksi-btn { padding: 15px 30px; background: rgba(255, 255, 255, 0.98); border-radius: 20px; text-decoration: none; color: #1e3a8a; font-weight: 600; font-size: 15px; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2); transition: all 0.5s ease; }
.koleksi-btn:hover { background: linear-gradient(135deg, #1e3a8a, #0f172a); color: #fff; transform: translateY(-5px) scale(1.03); box-shadow: 0 10px 25px rgba(30, 58, 138, 0.5); }
.icon-btn { background: rgba(255, 255, 255, 0.98); border: 2px solid #1e3a8a; padding: 12px 18px; border-radius: 20px; cursor: pointer; font-size: 20px; transition: all 0.5s ease; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2); }
.icon-btn:hover { background: linear-gradient(135deg, #1e3a8a, #0f172a); color: #fff; transform: translateY(-5px) scale(1.1) rotate(6deg); box-shadow: 0 10px 25px rgba(30, 58, 138, 0.6); }
.synopsis { margin-top: 60px; background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(25px); border-radius: 25px; padding: 35px; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4); border: 1px solid rgba(255, 215, 0, 0.2); animation: elegantFadeIn 1.2s ease-out; }
.synopsis h3 { font-family: 'Playfair Display', serif; font-size: 24px; margin-bottom: 25px; color: #1e3a8a; font-weight: 700; position: relative; }
.synopsis h3::after { content: ''; position: absolute; bottom: -6px; left: 0; width: 120px; height: 4px; background: linear-gradient(90deg, #1e3a8a, #ffd700); border-radius: 2px; }
.synopsis p { line-height: 1.8; color: #374151; font-size: 16px; }
.ulasan-section { margin-top: 60px; background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(25px); border-radius: 25px; padding: 35px; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4); border: 1px solid rgba(255, 215, 0, 0.2); animation: elegantFadeIn 1.4s ease-out; }
.ulasan-section h3 { font-family: 'Playfair Display', serif; font-size: 24px; margin-bottom: 30px; color: #1e3a8a; font-weight: 700; position: relative; }
.ulasan-section h3::after { content: ''; position: absolute; bottom: -6px; left: 0; width: 120px; height: 4px; background: linear-gradient(90deg, #1e3a8a, #ffd700); border-radius: 2px; }
.ulasan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; }
.empty { color: #777; font-style: italic; text-align: center; padding: 40px; font-size: 16px; background: rgba(255, 255, 255, 0.5); border-radius: 12px; }

/* ========== ULASAN CARD ========== */
.ulasan-card {
    background: rgba(255, 255, 255, 0.99);
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    transition: all 0.5s ease;
    border: 1px solid rgba(255, 215, 0, 0.2);
}
.ulasan-card:hover { transform: translateY(-8px) scale(1.02); box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3); }
.ulasan-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
.ulasan-header strong { color: #1e3a8a; font-size: 16px; font-weight: 600; }
.rating { background: linear-gradient(135deg, #fbbf24, #f59e0b); padding: 4px 12px; border-radius: 15px; font-size: 12px; font-weight: 600; color: #fff; }
.ulasan-card p { margin-top: 12px; font-size: 14px; color: #555; line-height: 1.6; }

/* ========== LIKE SECTION ========== */
.like-section { display: flex; align-items: center; justify-content: space-between; margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(0, 0, 0, 0.1); }
.like-count { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: #1e3a8a; background: rgba(30, 58, 138, 0.1); padding: 6px 12px; border-radius: 20px; }

/* ========== LIKE BUTTON ========== */
.like-btn {
    background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
    color: white;
    border: none;
    padding: 8px 18px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(30, 58, 138, 0.3);
}
.like-btn:hover { transform: scale(1.05); box-shadow: 0 6px 15px rgba(30, 58, 138, 0.4); }
.like-btn:active { transform: scale(0.95); }

/* ========== BERI ULASAN ========== */
.beri-ulasan { margin-top: 50px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(25px); border-radius: 25px; padding: 30px; box-shadow: 0 15px 40px rgba(0,0,0,0.4); border: 1px solid rgba(255, 215, 0, 0.2); animation: elegantFadeIn 1.5s ease-out; }
.beri-ulasan h3 { font-family: 'Playfair Display', serif; font-size: 24px; color: #1e3a8a; font-weight: 700; margin-bottom: 25px; position: relative; }
.beri-ulasan h3::after { content: ''; position: absolute; bottom: -6px; left: 0; width: 120px; height: 4px; background: linear-gradient(90deg, #1e3a8a, #ffd700); border-radius: 2px; }
.beri-ulasan form { display: flex; flex-direction: column; gap: 15px; }
.beri-ulasan select, .beri-ulasan textarea { padding: 12px 15px; border-radius: 15px; border: 1px solid rgba(30, 58, 138, 0.3); font-size: 14px; font-family: 'Poppins', sans-serif; resize: vertical; outline: none; transition: all 0.3s ease; }
.beri-ulasan select:focus, .beri-ulasan textarea:focus { border-color: #1e3a8a; box-shadow: 0 0 10px rgba(30, 58, 138, 0.3); }
.beri-ulasan button { align-self: flex-start; padding: 12px 25px; background: linear-gradient(135deg, #1e1b7a, #0f172a); color: #fff; border-radius: 20px; border: none; font-weight: 600; font-size: 14px; cursor: pointer; box-shadow: 0 10px 25px rgba(30, 27, 122, 0.6); transition: all 0.4s ease; position: relative; overflow: hidden; }
.beri-ulasan button::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.4), transparent); transition: left 0.6s ease; }
.beri-ulasan button:hover::before { left: 100%; }
.beri-ulasan button:hover { transform: translateY(-4px) scale(1.05); box-shadow: 0 15px 35px rgba(30, 27, 122, 0.7); }

@media (max-width: 768px) {
    .detail-wrapper { flex-direction: column; gap: 30px; padding: 25px; }
    .cover { width: 100%; max-width: 280px; height: auto; align-self: center; }
    .buttons { justify-content: center; }
    .synopsis, .ulasan-section { padding: 20px; }
    .title { font-size: 20px; }
    .beri-ulasan { padding: 20px; }
}
</style>
</head>
<body>
<div class="container">
    <a href="{{ url()->previous() }}" class="back-btn">Kembali</a>
    <div class="detail-wrapper">
        <img src="{{ asset('storage/'.$buku->cover) }}" class="cover" alt="Cover Buku">
        <div class="info">
            <div class="title">{{ $buku->judul }}</div>
            <div class="badge">Stok: {{ $buku->stok }}</div>
            <div class="meta">Kategori: {{ $buku->kategori->nama ?? '-' }}</div>
            <div class="meta">Penulis: {{ $buku->penulis ?? '-' }}</div>
            <div class="meta">Penerbit: {{ $buku->penerbit ?? '-' }}</div>
            <div class="meta">Tahun Terbit: {{ $buku->tahun_terbit ?? '-' }}</div>
            <div class="meta">ISBN: {{ $buku->isbn ?? '-' }}</div>
            <div class="buttons">
    @if($sedangDipinjam)
        <span style="background: #dc2626; color: white; padding: 15px 25px; border-radius: 20px; font-weight: 600;">
            📚 Buku Sedang Dipinjam
        </span>
    @else
        <a href="{{ route('peminjaman.form', $buku->id) }}" class="pinjam-btn">Pinjam Sekarang</a>
    @endif
    
    <form action="{{ route('koleksi.simpan', $buku->id) }}" method="POST">
        @csrf
        <button type="submit" class="icon-btn">🔖</button>
    </form>
    <a href="{{ route('koleksi.saya') }}" class="koleksi-btn">Koleksi Saya</a>
</div>
        </div>
    </div>

    <div class="synopsis">
        <h3>Sinopsis Buku</h3>
        <p>{{ $buku->sinopsis ?? '-' }}</p>
    </div>

    <div class="ulasan-section">
        <h3>Penilaian Pembaca</h3>
        <div class="ulasan-grid">
            @forelse($buku->ulasan as $ulasan)
                <div class="ulasan-card">
                    <div class="ulasan-header">
                        <strong>{{ $ulasan->user->username ?? 'Anonim' }}</strong>
                        @if(isset($ulasan->rating))
                            <span class="rating">⭐ {{ $ulasan->rating }}/5</span>
                        @endif
                    </div>
                    <p>{{ $ulasan->isi }}</p>
                    
                    <div class="like-section">
                        <span class="like-count">❤️ {{ $ulasan->likes->count() }} Suka</span>

                        @auth
                            @if(auth()->id() != $ulasan->user_id)
                                <form action="{{ route('ulasan.like', $ulasan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="like-btn">Suka</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            @empty
                <p class="empty">Belum ada ulasan untuk buku ini.</p>
            @endforelse
        </div>
    </div>

    @auth
        @if((($sudahPinjam || $sudahSelesai) && !$sudahUlas) || ($sudahSelesai && !$sudahUlas))
            <div class="beri-ulasan">
                <h3>Berikan Ulasanmu</h3>
                <form action="{{ route('ulasan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                    <select name="rating" required>
                        <option value="">Pilih Rating ⭐</option>
                        <option value="5">5 ⭐</option>
                        <option value="4">4 ⭐</option>
                        <option value="3">3 ⭐</option>
                        <option value="2">2 ⭐</option>
                        <option value="1">1 ⭐</option>
                    </select>
                    <textarea name="isi" placeholder="Tulis ulasanmu di sini..." required rows="5"></textarea>
                    <button type="submit">Kirim Ulasan</button>
                </form>
            </div>
        @elseif($sudahUlas)
            <p style="text-align: center; margin-top: 50px; padding: 20px; background: rgba(255,255,255,0.95); border-radius: 25px; color: #1e3a8a; font-weight: 600;">Anda sudah memberikan ulasan untuk buku ini.</p>
        @endif
    @endauth
</div>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: "{{ session('success') }}",
    confirmButtonColor: '#1e1b7a',
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

</body>
</html>