@extends('petugas.layout.petugas')
@section('title', 'Data Peminjaman')

<style>
body { background-color: #f4f7fa; font-family: 'Arial', sans-serif; color: #333; }
.peminjaman-page { padding: 20px; max-width: 1200px; margin: 0 auto; }
.card { background: white; border-radius: 15px; box-shadow: 0 6px 15px rgba(0,0,0,0.1); padding: 30px; margin-bottom: 20px; }
.card h2 { margin: 0 0 10px 0; font-size: 28px; color: #1e3a5f; font-weight: bold; }
.card p { color: #6b7280; margin-bottom: 20px; font-size: 16px; }
.petugas-table { width: 100%; border-collapse: collapse; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); background-color: white; }
.petugas-table th { background: linear-gradient(135deg,#1e3a5f 0%,#2c4a6b 100%); color:white; padding:15px 12px; text-align:left; font-weight:bold; font-size:14px; border:1px solid #1e3a5f; }
.petugas-table td { padding:12px 12px; border:1px solid #ddd; text-align:left; font-size:13px; vertical-align: middle; }
.petugas-table tbody tr:nth-child(even){ background-color:#f8f9fa; }
.petugas-table tbody tr:hover{ background-color:#e3f2fd; }

/* ========== STATUS BADGES ========== */
.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: bold;
    color: white;
    text-transform: capitalize;
    min-width: 120px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

.status-badge:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

/* Warna untuk setiap status */
.status-menunggu { background: #1e3a8a; }
.status-dipinjam { background: #1e3a8a; }
.status-terlambat { background: #1e3a8a; }
.status-dibatalkan { background: #1e3a8a; }
.status-menunggu-pengembalian { background: #1e3a8a; }
.status-dikembalikan { background: #1e3a8a; }
.status-selesai { background: #1e3a8a; }

/* ========== ACTION BUTTONS ========== */
.btn-primary, .btn-success, .btn-warning, .btn-danger, .btn-secondary, .btn-info {
    color:white; padding:6px 12px; border:none; border-radius:6px; cursor:pointer; font-size:11px; font-weight:600; margin-right:5px; transition:all 0.2s ease; box-shadow:0 2px 4px rgba(0,0,0,0.1);
}
.btn-primary{ background:#1e3a8a;}
.btn-primary:hover{ background:#2563eb; transform:translateY(-1px); box-shadow:0 4px 8px rgba(0,0,0,0.15);}
.btn-success{ background:#16a34a;}
.btn-success:hover{ background:#22c55e; transform:translateY(-1px); box-shadow:0 4px 8px rgba(0,0,0,0.15);}
.btn-warning{ background:#dc2626;}
.btn-warning:hover{ background:#ef4444; transform:translateY(-1px); box-shadow:0 4px 8px rgba(0,0,0,0.15);}
.btn-danger{ background:#dc2626;}
.btn-danger:hover{ background:#ef4444; transform:translateY(-1px); box-shadow:0 4px 8px rgba(0,0,0,0.15);}
.btn-secondary{ background:#6c757d;}
.btn-secondary:hover{ background:#5a6268; transform:translateY(-1px);}
.btn-info{ background:#0891b2;}
.btn-info:hover{ background:#06b6d4; transform:translateY(-1px); box-shadow:0 4px 8px rgba(0,0,0,0.15);}

#modal-tolak { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:1000; animation:fadeIn 0.3s ease; }
#modal-tolak>div { background:white; padding:25px; border-radius:15px; width:400px; max-width:90%; box-shadow:0 8px 20px rgba(0,0,0,0.2);}
#modal-tolak h3 { margin:0 0 15px 0; color:#1e3a5f; font-size:20px; }
#modal-tolak textarea { width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; font-size:14px; resize:vertical; margin-bottom:15px;}
#modal-tolak textarea:focus{ border-color:#1e3a5f; outline:none;}
#modal-tolak .modal-actions{ display:flex; gap:10px; justify-content:flex-end; }

@keyframes fadeIn { from{opacity:0;} to{opacity:1;} }
</style>

@section('content')
<div class="peminjaman-page">
    <div class="card">
        <h2>Data Peminjaman</h2>
        <p>Kelola peminjaman buku dan status pengembalian</p>

        <table class="petugas-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $p)
                <tr id="row-{{ $p->id }}">
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p->user->username ?? '-' }}</td>
                    <td>{{ $p->buku->judul ?? '-' }}</td>
                    <td>{{ $p->tanggal_pinjam ? \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') : '-' }}</td>
                    <td>{{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y') : '-' }}</td>
                    <td>
                        {{-- Status Badge dengan warna --}}
                        @switch($p->status)
                            @case('menunggu')
                                <span class="status-badge status-menunggu">Menunggu</span>
                                @break
                            @case('dipinjam')
                                <span class="status-badge status-dipinjam">Dipinjam</span>
                                @break
                            @case('terlambat')
                                <span class="status-badge status-terlambat">Terlambat</span>
                                @break
                            @case('dibatalkan')
                                <span class="status-badge status-dibatalkan">Dibatalkan</span>
                                @break
                            @case('menunggu pengembalian')
                                <span class="status-badge status-menunggu-pengembalian">Menunggu Pengembalian</span>
                                @break
                            @case('dikembalikan')
                                <span class="status-badge status-dikembalikan">Dikembalikan</span>
                                @break
                            @case('selesai')
                                <span class="status-badge status-selesai">Selesai</span>
                                @break
                            @default
                                <span class="status-badge" style="background: #6b7280;">{{ $p->status }}</span>
                        @endswitch
                    </td>
                    <td>
                        @if($p->status == 'menunggu')
                            <div style="display:flex; gap:5px; align-items:center;">
                                <form action="{{ route('petugas.peminjaman.setujui', $p->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn-primary">Setujui</button>
                                </form>
                                <button class="btn-danger" onclick="openModal({{ $p->id }})">Tolak</button>
                            </div>

                        @elseif($p->status == 'dipinjam')
                            <form action="{{ route('petugas.peminjaman.tandaiTerlambat', $p->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn-warning" 
                                    onclick="return confirm('Yakin tandai terlambat?\n\nNotifikasi akan dikirim ke user dan denda akan dicatat di tabel denda.')">
                                    Tandai Terlambat
                                </button>
                            </form>

                        @elseif($p->status == 'terlambat')
                            <span style="color: #9ca3af;">-</span>

                        @elseif($p->status == 'dibatalkan')
                            {{-- no actions for dibatalkan --}}

                        @elseif($p->status == 'menunggu pengembalian')
                            <form action="{{ route('petugas.peminjaman.setujuiPengembalian', $p->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn-primary" onclick="return confirm('Setujui pengembalian buku ini?')">Setuju</button>
                            </form>

                        @elseif($p->status == 'dikembalikan')
                            <form action="{{ route('petugas.peminjaman.finalize', $p->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-success" 
                                    onclick="return confirm('Apakah pengembalian buku ini sudah selesai?\n\nJika ada denda, Anda akan diarahkan ke tabel denda.')">
                                    Selesai
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: #6b7280;">
                        Tidak ada data peminjaman
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Tolak -->
    <div id="modal-tolak">
        <div>
            <h3>Alasan Tolak</h3>
            <textarea id="alasan-tolak" placeholder="Isi alasan penolakan..."></textarea>
            <div class="modal-actions">
                <button class="btn-danger" onclick="konfirmasiTolak()">Tolak</button>
                <button class="btn-secondary" onclick="closeModal()">Batal</button>
            </div>
        </div>
    </div>

    <script>
        let currentId = null;

        function openModal(id){
            currentId = id;
            document.getElementById('alasan-tolak').value = '';
            document.getElementById('modal-tolak').style.display = 'flex';
        }

        function closeModal(){
            currentId = null;
            document.getElementById('modal-tolak').style.display = 'none';
        }

        function konfirmasiTolak(){
            const alasan = document.getElementById('alasan-tolak').value.trim();
            if(!alasan){
                alert('Alasan penolakan wajib diisi!');
                return;
            }
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/petugas/peminjaman/tolak/${currentId}`;

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            const inputAlasan = document.createElement('input');
            inputAlasan.type = 'hidden';
            inputAlasan.name = 'alasan';
            inputAlasan.value = alasan;
            form.appendChild(inputAlasan);

            document.body.appendChild(form);
            form.submit();
        }
    </script>
</div>
@endsection