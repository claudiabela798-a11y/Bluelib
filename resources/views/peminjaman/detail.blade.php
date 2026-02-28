<!DOCTYPE html>
<html>
<head>
    <title>Detail Peminjaman</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0f172a 100%);
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite alternate;
            z-index: -1;
        }

        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            100% { transform: translateY(-30px) rotate(5deg); }
        }

        .app-card {
            width: 100%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(25px);
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.3);
            animation: slideIn 0.6s ease-out;
            position: relative;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(50px) scale(0.9); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        h2 {
            margin-bottom: 30px;
            font-weight: 700;
            color: #1e3a8a;
            font-size: 28px;
            text-align: center;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .section {
            margin-bottom: 25px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(30, 58, 138, 0.2);
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #0f172a;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .info-item {
            background: #f8fafc; /* Tetap putih, tidak berubah */
            padding: 15px;
            border-radius: 12px;
            font-size: 14px;
            border: 1px solid rgba(30, 58, 138, 0.1);
            /* Hapus transition dan hover effects agar tidak mengambang atau berubah warna */
        }

        .label {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .value {
            margin-top: 5px;
            font-weight: 600;
            color: #1e3a8a;
            font-size: 15px;
        }

        .badge {
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 600;
            color: white;
            display: inline-block;
            text-transform: uppercase;
        }

        .menunggu { background: #1e3a8a; }
        .dipinjam { background: #1e3a8a; }
        .selesai { background: #1e3a8a; }
        .terlambat { background: #dc2626; }

        .denda {
            color: #dc2626;
            font-weight: 700;
        }

        .kode-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .copy-btn {
            background: linear-gradient(135deg, #1e3a8a, #0f172a);
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.4s ease;
            box-shadow: 0 4px 10px rgba(30, 58, 138, 0.3);
        }

        .copy-btn:hover {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            box-shadow: 0 6px 15px rgba(30, 58, 138, 0.4);
        }

        .button-group {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .btn.clicked {
            animation: floatClick 0.6s ease-out;
        }

        @keyframes floatClick {
            0% { transform: scale(1); }
            50% { transform: scale(1.1) translateY(-10px); }
            100% { transform: scale(1) translateY(0); }
        }

        .btn-back {
            background: rgba(248, 250, 252, 0.9);
            color: #1e3a8a;
            border: 2px solid #1e3a8a;
        }

        .btn-back:hover {
            background: #1e3a8a;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(30, 58, 138, 0.3);
        }

        .btn-print {
            background: linear-gradient(135deg, #1e3a8a, #0f172a);
            color: white;
            box-shadow: 0 6px 15px rgba(30, 58, 138, 0.4);
        }

        .btn-print:hover {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(30, 58, 138, 0.5);
        }

        /* Kotak Ajukan Pengembalian */
        .pengembalian-box {
            margin-top: 30px;
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-left: 6px solid #f59e0b;
            padding: 20px;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 6px 15px rgba(245, 158, 11, 0.2);
            position: relative;
        }

        .pengembalian-box.clicked {
            animation: floatClick 0.6s ease-out;
        }

        .pengembalian-box::before {
            content: '📚';
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
        }

        .pengembalian-box:hover {
            background: linear-gradient(135deg, #fde68a, #fef3c7);
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3);
        }

        .pengembalian-box strong {
            display: block;
            font-size: 16px;
            margin-bottom: 8px;
            color: #92400e;
        }

        .pengembalian-box p {
            margin: 0;
            font-size: 14px;
            color: #92400e;
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            .app-card {
                padding: 20px;
            }
            .button-group {
                flex-direction: column;
            }
        }

        /* Badge Denda */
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
    </style>
</head>
<body>

<div class="app-card">

    <h2><i class="fas fa-book-open"></i> Detail Peminjaman</h2>

    {{-- INFORMASI AKUN --}}
    <div class="section">
        <div class="section-title">
            <i class="fas fa-user"></i> Informasi Akun
        </div>
        <div class="info-grid">
            <div class="info-item">
                <div class="label">Nama</div>
                <div class="value">{{ $peminjaman->user->username }}</div>
            </div>

            <div class="info-item">
                <div class="label">Email</div>
                <div class="value">{{ $peminjaman->user->email }}</div>
            </div>

            <div class="info-item">
                <div class="label">Kode Peminjaman</div>
                <div class="value kode-box">
                    <span id="kodeUnik">{{ $peminjaman->kode_peminjaman ?? '-' }}</span>
                    <button class="copy-btn" onclick="copyKode()">Salin</button>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI BUKU --}}
    <div class="section">
        <div class="section-title">
            <i class="fas fa-book"></i> Informasi Buku & Peminjaman
        </div>
        <div class="info-grid">

            <div class="info-item">
                <div class="label">Judul Buku</div>
                <div class="value">{{ $peminjaman->buku->judul }}</div>
            </div>

            <div class="info-item">
                <div class="label">Penulis</div>
                <div class="value">{{ $peminjaman->buku->penulis }}</div>
            </div>

            <div class="info-item">
                <div class="label">Tanggal Pinjam</div>
                <div class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</div>
            </div>

            <div class="info-item">
                <div class="label">Tanggal Kembali</div>
                <div class="value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</div>
            </div>

            <div class="info-item">
                <div class="label">Status</div>
                <div class="value">
                    @php
                        // Pastikan $hariTerlambat tersedia di view; jika tidak, hitung cepat di sisi view
                        if (!isset($hariTerlambat)) {
                            try {
                                $tanggalKembali = \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();
                                $hariNow = \Carbon\Carbon::now()->startOfDay();
                                $hariTerlambat = $hariNow->gt($tanggalKembali) ? $hariNow->diffInDays($tanggalKembali) : 0;
                            } catch (\Exception $e) {
                                $hariTerlambat = 0;
                            }
                        }

                        $statusToShow = $peminjaman->status;
                        // jika ada perhitungan terlambat dari controller atau hasil hitungan view dan lebih dari 0 hari, tunjukkan 'terlambat'
                        if(isset($hariTerlambat) && $hariTerlambat > 0) {
                            $statusToShow = 'terlambat';
                        }
                    @endphp

                    @if(in_array($statusToShow, ['selesai', 'dikembalikan', 'dibatalkan']))
                        <span style="color: #1e3a8a; font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $statusToShow)) }}</span>
                    @else
                        <span class="badge {{ $statusToShow }}">
                            {{ ucfirst(str_replace('_', ' ', $statusToShow)) }}
                        </span>
                    @endif
                </div>
            </div>

            @php $dendaAmount = $denda ?? 0; @endphp
                    <div class="info-item">
                        <div class="label">Denda</div>
                        <div class="value">
                            Rp {{ number_format($dendaAmount, 0, ',', '.') }}
                        </div>
                    </div>

        </div>

        @if(($hariTerlambat ?? 0) > 0)
            <div style="margin-top:15px; color:#dc2626; font-size:13px; font-weight:600;">
                <i class="fas fa-exclamation-triangle"></i> Terlambat {{ $hariTerlambat }} hari
            </div>
        @endif
    </div>

    {{-- Tombol Cetak & Kembali --}}
    <div class="button-group">
        <button onclick="goBack()" class="btn btn-back" id="btnBack"><i class="fas fa-arrow-left"></i> Kembali</button>
        <button onclick="printBukti()" class="btn btn-print" id="btnPrint"><i class="fas fa-print"></i> Cetak Bukti</button>
    </div>

   {{-- Kotak Ajukan Pengembalian --}}
@if(in_array($peminjaman->status, ['dipinjam', 'terlambat']))
<div class="pengembalian-box" id="ajukanPengembalianBox">
    <strong>Ajukan Pengembalian Buku</strong>
    @if(($denda ?? 0) > 0)
        <p style="color: #dc2626; font-weight: 600;">⚠️ Anda memiliki denda Rp {{ number_format($denda, 0, ',', '.') }} yang belum dibayar. Pastikan bayar denda sebelum mengajukan pengembalian.</p>
    @else
        <p>Klik di sini untuk mengajukan pengembalian buku ini.</p>
    @endif
</div>

<form id="ajukanPengembalianForm" action="{{ route('peminjaman.ajukan-pengembalian', $peminjaman->id) }}" method="POST" style="display:none;">
    @csrf
</form>
@elseif($peminjaman->status === 'menunggu pengembalian')
<div style="margin-top: 30px; background: linear-gradient(135deg, #dbeafe, #bfdbfe); border-left: 6px solid #3b82f6; padding: 20px; border-radius: 15px; color: #1e40af; font-weight: 600;">
    <i class="fas fa-clock"></i> Pengembalian sudah diajukan. Tunggu konfirmasi dari petugas.
</div>
@endif

    {{-- Kotak Beri Ulasan (Untuk Status Selesai) --}}
    @if(in_array($peminjaman->status, ['selesai']))
    <div class="pengembalian-box" id="ulasanBox" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); cursor: pointer;">
        <strong>✍️ Beri Ulasan Buku</strong>
        <p>Bagikan pengalaman Anda membaca buku ini.</p>
    </div>
    @endif

</div>

<script>
function copyKode() {
    const kode = document.getElementById('kodeUnik').innerText;
    navigator.clipboard.writeText(kode);

    const btn = event.target;
    btn.innerText = "Disalin ✓";
    btn.style.background = "#10b981";

    setTimeout(() => {
        btn.innerText = "Salin";
        btn.style.background = "#1e3a8a";
    }, 1500);
}

function goBack() {
    const btn = document.getElementById('btnBack');
    btn.classList.add('clicked');
    setTimeout(() => {
        btn.classList.remove('clicked');
        history.back();
    }, 600); // Tunggu animasi selesai
}

function printBukti() {
    const btn = document.getElementById('btnPrint');
    btn.classList.add('clicked');
    setTimeout(() => {
        btn.classList.remove('clicked');
        // Open browser print preview so user can Save as PDF from the print dialog
        window.print();
    }, 600); // Tunggu animasi selesai
}

// Ajukan Pengembalian
document.getElementById('ajukanPengembalianBox')?.addEventListener('click', function() {
    const box = this;
    box.classList.add('clicked');
    setTimeout(() => {
        box.classList.remove('clicked');
    }, 600); // Tunggu animasi selesai

    Swal.fire({
        title: 'Ajukan Pengembalian?',
        text: "Apakah kamu yakin ingin mengajukan pengembalian buku ini?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1e3a8a',
        cancelButtonColor: '#f59e0b',
        confirmButtonText: 'Ya, ajukan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('ajukanPengembalianForm').submit();
        }
    });
});

// Beri Ulasan
document.getElementById('ulasanBox')?.addEventListener('click', function() {
    const box = this;
    box.classList.add('clicked');

    setTimeout(() => {
        box.classList.remove('clicked');

        Swal.fire({
            title: 'Beri Ulasan?',
            text: "Kamu akan diarahkan ke halaman detail buku.",
            icon: 'question',
            confirmButtonColor: '#1e3a8a',
            confirmButtonText: 'Lanjutkan'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('buku.detail', $peminjaman->buku_id) }}";
            }
        });

    }, 600);
});
</script>

</body>
</html>