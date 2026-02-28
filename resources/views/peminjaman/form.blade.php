<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Peminjaman | BlueLib</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0f172a 100%);
            color: #ffffff;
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

        .header {
            display: flex;
            align-items: center;
            padding: 25px 35px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            border-radius: 0 0 20px 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 2;
        }

        .back {
            margin-right: 25px;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            color: #5a2ea6;
            transition: all 0.4s ease;
        }

        .back:hover {
            transform: scale(1.2) rotate(-10deg);
            color: #1e3a8a;
        }

        .title {
            font-size: 22px;
            font-weight: 700;
            color: #1e3a8a;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
            position: relative;
            z-index: 1;
        }

        .card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(25px);
            padding: 50px;
            border-radius: 25px;
            width: 100%;
            max-width: 550px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 215, 0, 0.2);
            animation: fadeInUp 1s ease-out;
            position: relative;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(50px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .card h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            color: #1e3a8a;
            font-size: 24px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
            color: #1e3a8a;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            font-size: 14px;
            transition: all 0.4s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        input:focus {
            outline: none;
            border-color: #1e3a8a;
            box-shadow: 0 0 10px rgba(30, 58, 138, 0.3);
            transform: translateY(-2px);
        }

        input[readonly] {
            background: #f8fafc;
            cursor: not-allowed;
            border-color: #cbd5e1;
        }

        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            background: linear-gradient(135deg, #1e3a8a, #0f172a);
            color: #fff;
            font-weight: 600;
            border-radius: 15px;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.5s ease;
            box-shadow: 0 6px 15px rgba(30, 58, 138, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(30, 58, 138, 0.5);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container { padding: 40px 15px; }
            .card { padding: 35px; max-width: 100%; }
            .header { padding: 20px 25px; }
            .title { font-size: 20px; }
        }
    </style>
</head>
<body>

<div class="header">
    <div class="back" onclick="history.back()">←</div>
    <div class="title">Form Peminjaman</div>
</div>

<div class="container">
    <div class="card">
        <h2>Pinjam Buku: {{ $judul }}</h2>

        <form action="{{ route('peminjaman.store') }}" method="POST" id="pinjamForm">
            @csrf
            <input type="hidden" name="buku_id" value="{{ $buku_id }}">

            <div class="form-group">
                <label>Nama</label>
                <input type="text" value="{{ $nama }}" readonly>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="text" value="{{ $email }}" readonly>
            </div>

            <div class="form-group">
                <label>Jumlah Hari Peminjaman (maksimal 14 hari)</label>
                <input type="number" name="jumlah_hari" id="jumlah_hari" min="1" max="14" value="1" required>
            </div>

            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ $tanggal_pinjam }}" readonly>
            </div>

            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ $tanggal_kembali }}" readonly>
            </div>

            <button type="submit" class="btn">Pinjam Sekarang</button>
        </form>
    </div>
</div>

<script>
const jumlahHariInput = document.getElementById('jumlah_hari');
const tanggalPinjamInput = document.getElementById('tanggal_pinjam');
const tanggalKembaliInput = document.getElementById('tanggal_kembali');

// Update otomatis tanggal kembali saat jumlah hari berubah
jumlahHariInput.addEventListener('input', function() {
    let hari = parseInt(this.value);
    if(hari > 14) hari = 14;
    if(hari < 1) hari = 1;
    this.value = hari;

    const pinjam = new Date(tanggalPinjamInput.value);
    pinjam.setDate(pinjam.getDate() + hari);
    const yyyy = pinjam.getFullYear();
    const mm = String(pinjam.getMonth() + 1).padStart(2,'0');
    const dd = String(pinjam.getDate()).padStart(2,'0');
    tanggalKembaliInput.value = `${yyyy}-${mm}-${dd}`;
});

// SweetAlert notifikasi
@if(session('success'))
Swal.fire({
    title: 'Pengajuan Peminjaman Berhasil',
    html: `<p style="font-size:14px;line-height:1.5;">
             Pengajuan peminjaman buku Anda telah tercatat di sistem. <br>
             Silakan tunggu persetujuan petugas. 
           </p>`,
    icon: 'success',
    showCancelButton: false,
    confirmButtonText: 'Lihat Riwayat Peminjaman',
    confirmButtonColor: '#1e3a8a',
    allowOutsideClick: false
}).then((result) => {
    if(result.isConfirmed){
        window.location.href = "{{ route('riwayat') }}";
    }
});
@endif

@if(session('error'))
Swal.fire({
    title: 'Gagal Meminjam Buku',
    html: `<p style="font-size:14px;line-height:1.5;">
             Terjadi kesalahan saat proses peminjaman. <br>
             Silakan coba lagi.
           </p>`,
    icon: 'error',
    confirmButtonColor: '#d93025',
    allowOutsideClick: false
});
@endif
</script>

</body>
</html>