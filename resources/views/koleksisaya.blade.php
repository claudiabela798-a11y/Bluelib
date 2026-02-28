<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Koleksi Saya | BlueLib</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap');

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body{
    background: 
        radial-gradient(circle at 20% 80%, rgba(30, 58, 95, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(30, 58, 95, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(100, 149, 237, 0.08) 0%, transparent 30%),
        linear-gradient(135deg, #f8f9fa 0%, #e8ecf1 50%, #f0f2f5 100%);
    min-height: 100vh;
    background-attachment: fixed;
}

/* Decorative pattern */
body::before{
    content: '';
    position: fixed;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background-image: radial-gradient(circle, rgba(30, 58, 95, 0.03) 1px, transparent 1px);
    background-size: 30px 30px;
    pointer-events: none;
    z-index: -1;
}

/* Header */
.header{
    display: flex;
    align-items: center;
    padding: 20px 30px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 30px rgba(30, 58, 95, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.back{
    margin-right: 20px;
    text-decoration: none;
    font-size: 24px;
    color: #1e3a5f;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%);
    color: white;
    border-radius: 12px;
    border: none;
}

.back:hover{
    transform: scale(1.1) rotate(-5deg);
    box-shadow: 0 8px 25px rgba(30, 58, 95, 0.4);
}

.title{
    font-size: 24px;
    font-weight: 700;
    color: #1e3a5f;
}

.title span{
    color: #6495ed;
}

/* Quote Section */
.quote-section{
    text-align: center;
    padding: 40px 20px 20px;
    color: #1e3a5f;
}

.quote-section h2{
    font-family: 'Playfair Display', serif;
    font-size: 26px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #1e3a5f;
}

.quote-section p{
    font-size: 14px;
    color: #666;
    font-style: italic;
}

/* Container */
.container{
    padding: 30px;
    max-width: 1400px;
    margin: 0 auto;
}

/* Stats */
.stats-container{
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.stat-box{
    background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%);
    padding: 15px 30px;
    border-radius: 15px;
    text-align: center;
    color: white;
    box-shadow: 0 8px 25px rgba(30, 58, 95, 0.3);
}

.stat-box h3{
    font-size: 28px;
    font-weight: 700;
}

.stat-box p{
    font-size: 12px;
    opacity: 0.9;
}

/* Grid */
.grid{
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
    gap: 20px;
}

/* Card */
.card{
    position: relative;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 10px 35px rgba(30, 58, 95, 0.1);
    padding: 0;
    text-align: center;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    overflow: hidden;
    border: 1px solid rgba(30, 58, 95, 0.08);
}

.card:hover{
    transform: translateY(-12px);
    box-shadow: 0 25px 60px rgba(30, 58, 95, 0.2);
}

.card-image{
    position: relative;
    overflow: hidden;
    height: 200px;
    background: linear-gradient(135deg, #e8ecf1 0%, #f5f7fa 100%);
}

.card-image img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.card:hover .card-image img{
    transform: scale(1.08);
}

/* Blue overlay effect - SAAT HOVER */
.card-overlay{
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, 
        rgba(30, 58, 95, 0.85) 0%, 
        rgba(100, 149, 237, 0.7) 50%,
        rgba(30, 58, 95, 0.85) 100%);
    opacity: 0;
    transition: all 0.4s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 8px;
}

.card:hover .card-overlay{
    opacity: 1;
}

.card-overlay span{
    color: white;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.card-overlay i{
    font-size: 24px;
    animation: bounce 1s infinite;
}

@keyframes bounce{
    0%, 100%{ transform: translateY(0); }
    50%{ transform: translateY(-5px); }
}

.love-icon{
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 18px;
    color: #ff4d6d;
    background: white;
    padding: 8px;
    border-radius: 50%;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 10;
    animation: pulse 2s infinite;
}

@keyframes pulse{
    0%, 100%{ transform: scale(1); }
    50%{ transform: scale(1.1); }
}

.card-content{
    padding: 15px;
}

.card h4{
    font-size: 13px;
    font-weight: 600;
    color: #1e3a5f;
    margin-bottom: 5px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 36px;
}

.card .author{
    font-size: 11px;
    color: #666;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.card .author i{
    color: #6495ed;
}

/* Button */
.delete-btn{
    background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%);
    border: none;
    padding: 10px 20px;
    color: white;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 4px 15px rgba(30, 58, 95, 0.3);
}

.delete-btn:hover{
    background: linear-gradient(135deg, #2c4a6b 0%, #1e3a5f 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(30, 58, 95, 0.4);
}

.delete-btn i{
    font-size: 12px;
}

/* Empty State */
.empty-box{
    background: white;
    padding: 60px 30px;
    border-radius: 24px;
    box-shadow: 0 25px 70px rgba(30, 58, 95, 0.15);
    max-width: 450px;
    margin: 50px auto;
    text-align: center;
    border: 1px solid rgba(30, 58, 95, 0.08);
}

.empty-box .icon{
    font-size: 70px;
    margin-bottom: 15px;
    animation: float 3s ease-in-out infinite;
}

@keyframes float{
    0%, 100%{ transform: translateY(0); }
    50%{ transform: translateY(-12px); }
}

.empty-box h3{
    font-size: 22px;
    font-weight: 700;
    color: #1e3a5f;
    margin-bottom: 12px;
}

.empty-box p{
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 22px;
}

.empty-box .suggestion{
    display: inline-block;
    background: linear-gradient(135deg, #1e3a5f 0%, #2c4a6b 100%);
    color: white;
    padding: 14px 28px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(30, 58, 95, 0.4);
}

.empty-box .suggestion:hover{
    transform: scale(1.05) translateY(-3px);
    box-shadow: 0 12px 35px rgba(30, 58, 95, 0.5);
}

.empty-box .suggestion i{
    margin-right: 8px;
}

/* Footer quote */
.footer-quote{
    text-align: center;
    padding: 35px 20px;
    color: #1e3a5f;
}

.footer-quote p{
    font-family: 'Playfair Display', serif;
    font-size: 16px;
    font-style: italic;
    color: #666;
}

/* Responsive */
@media (max-width: 768px){
    .header{
        padding: 15px 20px;
    }
    
    .title{
        font-size: 20px;
    }
    
    .quote-section h2{
        font-size: 20px;
    }
    
    .container{
        padding: 20px;
    }
    
    .grid{
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 15px;
    }
    
    .card-image{
        height: 160px;
    }
    
    .card h4{
        font-size: 12px;
    }
}
</style>
</head>
<body>

<div class="header">
    <button onclick="goBack()" class="back">
        <i class="fas fa-arrow-left"></i>
    </button>
    <div class="title">Koleksi <span>Saya</span></div>
</div>

<div class="quote-section">
    <h2>"Rak buku adalah rumah bagi jiwa"</h2>
    <p>Koleksi buku favoritmu siap menunggumu</p>
</div>

<div class="container">

@if($koleksi->isEmpty())
    <div class="empty-box">
        <div class="icon">📚</div>
        <h3>Rak Bostu Kamu Kosong</h3>
        <p>Wah, belum ada buku favorit nih!<br>Yuk, cari buku yang kamu suka dan simpan ke koleksi</p>
        <a href="{{ route('koleksi') }}" class="suggestion">
            <i class="fas fa-compass"></i> Jelajahi Sekarang
        </a>
    </div>
@else
    <div class="stats-container">
        <div class="stat-box">
            <h3>{{ $koleksi->count() }}</h3>
            <p>Buku Favorit</p>
        </div>
        <div class="stat-box">
            <h3>{{ $koleksi->filter(function($item) { return $item->buku && $item->buku->penulis; })->count() }}</h3>
            <p>Penulis</p>
        </div>
    </div>

    <div class="grid">
        @foreach($koleksi as $item)
            @if($item->buku)
            <a href="{{ route('buku.detail', $item->buku->id) }}" style="text-decoration: none; color: inherit; display: block;">
                <div class="card">
                    <div class="love-icon">❤</div>
                    <div class="card-image">
                        <img 
                            src="{{ $item->buku && $item->buku->cover ? asset('storage/'.$item->buku->cover) : 'https://via.placeholder.com/170x200?text=No+Cover' }}" 
                            alt="{{ $item->buku ? $item->buku->judul : 'Buku' }}"
                            onerror="this.onerror=null;this.src='https://via.placeholder.com/170x200?text=No+Cover';"
                        >
                        <div class="card-overlay">
                            <i class="fas fa-book-reader"></i>
                            <span>Lihat Detail 📖</span>
                        </div>
                    </div>
                    
                    <div class="card-content">
                        <h4>{{ $item->buku->judul ?? 'Buku tidak ditemukan' }}</h4>
                        <p class="author">
                            <i class="fas fa-pen-nib"></i> {{ $item->buku->penulis ?? 'Unknown' }}
                        </p>
                        
                        <form action="{{ route('koleksi.hapus', $item->id) }}" class="delete-form" onclick="event.stopPropagation();">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </a>
            @endif
        @endforeach
    </div>
    
    <div class="footer-quote">
        <p>"Simpan buku terbaik untuk dibaca di saat yang tepat"<br>~ Selamat Membaca! 📖</p>
    </div>
@endif

</div>

<script>
function goBack(){
    if(document.referrer !== ""){
        window.history.back();
    }else{
        window.location.href = "{{ route('homepage') }}";
    }
}

document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();
        Swal.fire({
            title: 'Hapus dari Koleksi?',
            text: 'Buku akan dihapus dari daftar favoritmu',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1e3a5f',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            backdrop: `
                rgba(30, 58, 95, 0.4)
            `
        }).then((result) => {
            if(result.isConfirmed){
                form.submit();
            }
        });
    });
});
</script>

</body>
</html>