@extends('admin.layout.admin')
@section('title', 'Data Peminjaman')

@section('content')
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

/* ========== ACTION BUTTONS ========== */
.btn-primary, .btn-success, .btn-warning, .btn-danger, .btn-secondary, .btn-info {
    color:white !important; padding:6px 12px !important; border:none !important; border-radius:6px !important; cursor:pointer !important; font-size:11px !important; font-weight:600 !important; margin-right:5px !important; transition:all 0.2s ease !important; box-shadow:0 2px 4px rgba(0,0,0,0.1) !important;
}
.btn-warning{ background:#dc2626 !important;}
.btn-warning:hover{ background:#ef4444 !important; transform:translateY(-1px) !important; box-shadow:0 4px 8px rgba(0,0,0,0.15) !important;}
/* Tolak modal styles */
.modal-overlay{ position:fixed; inset:0; background:rgba(0,0,0,0.4); display:none; align-items:center; justify-content:center; z-index:1050; }
.modal-card{ background:#fff; border-radius:10px; width:100%; max-width:520px; padding:18px; box-shadow:0 12px 30px rgba(0,0,0,0.2); }
.modal-card h3{ margin:0 0 8px 0; font-size:18px; color:#1e293b; }
.modal-card textarea{ width:100%; min-height:100px; border:1px solid #e5e7eb; border-radius:8px; padding:10px; resize:vertical; }
.modal-actions{ display:flex; gap:8px; justify-content:flex-end; margin-top:12px; }
.modal-show{ display:flex !important; }
/* Make 'Batal' button readable: dark text on light background */
#tolakCancel{
    color: #0f172a !important;
    background: #f3f4f6 !important;
    border: 1px solid #d1d5db !important;
    box-shadow: none !important;
    padding:6px 12px !important;
    border-radius:6px !important;
}
#tolakCancel:hover{ background:#e5e7eb !important; }
</style>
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
                            <form action="{{ route('admin.peminjaman.setujui', $p->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn-primary">Setuju</button>
                            </form>
                            <button type="button" class="btn-danger open-tolak" data-url="{{ route('admin.peminjaman.tolak', $p->id) }}">Tolak</button>

                        @elseif($p->status == 'dipinjam')
                            <form action="{{ route('admin.peminjaman.tandaiTerlambat', $p->id) }}" method="POST" style="display:inline-block;">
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
                            <form action="{{ route('admin.peminjaman.setujuiPengembalian', $p->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn-primary" onclick="return confirm('Setuju pengembalian buku ini?')">Setuju</button>
                            </form>

                        @elseif($p->status == 'dikembalikan')
                            <form action="{{ route('admin.peminjaman.finalizePengembalian', $p->id) }}" method="POST" style="display:inline;">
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

    <!-- Tolak (reason) modal -->
    <div id="tolakModal" class="modal-overlay" aria-hidden="true">
        <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="tolakTitle">
            <h3 id="tolakTitle">Alasan Penolakan</h3>
            <form id="tolakForm" method="POST" action="">
                @csrf
                <textarea name="alasan" id="alasanInput" placeholder="Tulis alasan penolakan..." required></textarea>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" id="tolakCancel">Batal</button>
                    <button type="submit" class="btn-danger">Kirim & Tolak</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('tolakModal');
            const openButtons = document.querySelectorAll('.open-tolak');
            const cancelBtn = document.getElementById('tolakCancel');
            const tolakForm = document.getElementById('tolakForm');
            const alasanInput = document.getElementById('alasanInput');

            function openModal(actionUrl) {
                tolakForm.action = actionUrl;
                alasanInput.value = '';
                modal.classList.add('modal-show');
                modal.setAttribute('aria-hidden', 'false');
                alasanInput.focus();
            }

            function closeModal() {
                modal.classList.remove('modal-show');
                modal.setAttribute('aria-hidden', 'true');
            }

            openButtons.forEach(btn => {
                btn.addEventListener('click', function (e) {
                    const url = this.getAttribute('data-url');
                    openModal(url);
                });
            });

            cancelBtn.addEventListener('click', function () { closeModal(); });

            // close when clicking outside card
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });

            // validate before submit
            tolakForm.addEventListener('submit', function (e) {
                if (!alasanInput.value.trim()) {
                    e.preventDefault();
                    alert('Mohon masukkan alasan penolakan.');
                    alasanInput.focus();
                }
            });
        });
    </script>

</div>
@endsection