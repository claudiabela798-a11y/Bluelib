@extends('admin.layout.admin')
@section('title', 'Manajemen Pengguna')

@section('content')

<style>
/* Global Styles */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #f8fafc; /* Background putih soft */
    color: #333;
    min-height: 100vh;
}

/* Card Container */
.card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(25px);
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 30px 70px rgba(0, 0, 0, 0.1);
    border: 2px solid rgba(255, 255, 255, 0.5);
    animation: slideIn 0.6s ease-out;
    position: relative;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(50px) scale(0.9); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.card h2 {
    font-size: 32px;
    font-weight: 700;
    color: #1e3a8a;
    margin-bottom: 15px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.card p {
    color: #6b7280;
    margin-bottom: 30px;
    font-size: 16px;
}

/* Tab Buttons */
.tab-btn {
    padding: 14px 28px;
    border: none;
    border-radius: 15px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.4s ease;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    /* Hapus ::before dan efek shimmer */
}

.tab-active {
    background: linear-gradient(135deg, #1e3a8a, #0f172a);
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(30, 58, 138, 0.4);
}

.tab-inactive {
    background: rgba(248, 250, 252, 0.9);
    color: #1e3a8a;
    border: 2px solid #1e3a8a;
}

.tab-inactive:hover {
    background: #1e3a8a;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(30, 58, 138, 0.3);
}

/* Tab Content */
#tabUser, #tabPetugas {
    animation: fadeInTab 0.5s ease;
}

@keyframes fadeInTab {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Table Styles */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.admin-table th {
    background: linear-gradient(135deg, #1e3a8a, #0f172a);
    color: #fff;
    padding: 18px;
    text-align: left;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.admin-table td {
    padding: 16px 18px;
    border-bottom: 1px solid rgba(30, 58, 138, 0.1);
    font-size: 14px;
    color: #374151;
}

.admin-table tbody tr {
    transition: all 0.3s ease;
}

.admin-table tbody tr:nth-child(even) {
    background: rgba(248, 250, 252, 0.5);
}

.admin-table tbody tr:hover {
    background: rgba(30, 58, 138, 0.05);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(30, 58, 138, 0.1);
}

.badge {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

/* Buttons */
.btn-primary {
    background: linear-gradient(135deg, #1e3a8a, #0f172a);
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.4s ease;
    box-shadow: 0 6px 15px rgba(30, 58, 138, 0.3);
    text-decoration: none;
    display: inline-block;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0f172a, #1e3a8a);
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(30, 58, 138, 0.4);
}

.btn-danger {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    color: white;
    padding: 8px 16px;
    border: none;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.4s ease;
    box-shadow: 0 4px 10px rgba(220, 38, 38, 0.3);
}

.btn-danger:hover {
    background: linear-gradient(135deg, #b91c1c, #dc2626);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(220, 38, 38, 0.4);
}

/* Header for Petugas */
h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1e3a8a;
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .card {
        padding: 25px;
    }
    .admin-table th, .admin-table td {
        padding: 12px;
        font-size: 12px;
    }
    .tab-btn {
        padding: 10px 20px;
        font-size: 14px;
    }
}
</style>

<div class="card">
    <h2>Manajemen Pengguna</h2>
    <p style="color:#6b7280; margin-bottom:20px;">
        Kelola data user dan petugas perpustakaan
    </p>

    <!-- TAB -->
    <div style="display:flex; gap:15px; margin-bottom:30px;">
        <button onclick="openTab('user')" id="btnUser" class="tab-btn tab-active">
            👤 Data User
        </button>
        <button onclick="openTab('petugas')" id="btnPetugas" class="tab-btn tab-inactive">
            🧑‍💼 Data Petugas
        </button>
    </div>

    <!-- USER -->
    <div id="tabUser">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $i => $user)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge">
                            {{ $user->created_at->format('d-m-Y') }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                              onsubmit="return confirm('Hapus akun user ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- PETUGAS -->
    <div id="tabPetugas" style="display:none;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3>Data Petugas</h3>
            <a href="{{ route('admin.petugas.create') }}" class="btn-primary">
                + Tambah Petugas
            </a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Tanggal Ditambahkan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($petugas as $i => $p)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->username }}</td>
                    <td>
                        <span class="badge">
                            {{ $p->created_at->format('d-m-Y') }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.destroy', $p->id) }}"
                              onsubmit="return confirm('Hapus petugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
function openTab(tab) {
    document.getElementById('tabUser').style.display = tab === 'user' ? 'block' : 'none';
    document.getElementById('tabPetugas').style.display = tab === 'petugas' ? 'block' : 'none';

    document.getElementById('btnUser').className =
        tab === 'user' ? 'tab-btn tab-active' : 'tab-btn tab-inactive';

    document.getElementById('btnPetugas').className =
        tab === 'petugas' ? 'tab-btn tab-active' : 'tab-btn tab-inactive';
}
</script>

@endsection