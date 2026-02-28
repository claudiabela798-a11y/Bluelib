@extends('admin.layout.admin')

@section('title', 'Manajemen Kategori')

@section('content')

<style>
/* Global Styles */
* {
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
}

body {
    background: #f8fafc;
    color: #333;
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
    color: #001f3f;
    margin-bottom: 20px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Top Bar */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 30px;
}

.search-form {
    display: flex;
    gap: 10px;
    flex: 1;
}

.search-form input {
    flex: 1;
    padding: 12px;
    border-radius: 10px;
    border: 2px solid #001f3f;
    background: #ffffff;
    color: #001f3f;
    transition: border-color 0.3s ease;
}

.search-form input:focus {
    border-color: #003366;
    box-shadow: 0 0 5px rgba(0, 31, 63, 0.5);
}

/* Buttons */
.btn {
    border: none;
    cursor: pointer;
    border-radius: 12px;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.4s ease;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    text-decoration: none;
    display: inline-block;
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
    transition: left 0.5s ease;
}

.btn:hover::before {
    left: 100%;
}

.btn-primary {
    background: linear-gradient(135deg, #001f3f, #003366);
    color: #fff;
    white-space: nowrap;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #003366, #001f3f);
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 31, 63, 0.4);
}

.btn-warning {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    color: #001f3f;
}

.btn-warning:hover {
    background: linear-gradient(135deg, #e0a800, #ffc107);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 193, 7, 0.4);
}

.btn-danger {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    color: #fff;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #b91c1c, #dc2626);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(220, 38, 38, 0.4);
}

.btn-secondary {
    background: #6b7280;
    color: #fff;
}

.btn-secondary:hover {
    background: #4b5563;
    transform: translateY(-2px);
}

/* Table */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    animation: fadeInTable 0.8s ease-out;
}

@keyframes fadeInTable {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.admin-table th {
    background: linear-gradient(135deg, #001f3f, #003366);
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
    border-bottom: 1px solid rgba(0, 31, 63, 0.1);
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
    background: rgba(0, 31, 63, 0.05);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 31, 63, 0.1);
}

.badge {
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999;
    justify-content: center;
    align-items: center;
    animation: fadeInModal 0.3s ease-out;
}

@keyframes fadeInModal {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal.show {
    display: flex;
}

.modal-content {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(25px);
    width: 90%;
    max-width: 400px;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 30px 70px rgba(0, 0, 0, 0.1);
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from { transform: translateY(-50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.modal-header {
    background: linear-gradient(135deg, #001f3f, #003366);
    color: #fff;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-body {
    padding: 30px;
    color: #374151;
}

.modal-footer {
    padding: 20px 30px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    border-top: 2px solid rgba(0, 31, 63, 0.1);
}

input.form-control {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 2px solid #001f3f;
    background: #ffffff;
    color: #001f3f;
    transition: border-color 0.3s ease;
}

input.form-control:focus {
    border-color: #003366;
    box-shadow: 0 0 5px rgba(0, 31, 63, 0.5);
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
    .btn {
        padding: 8px 12px;
        font-size: 12px;
    }
    .top-bar {
        flex-direction: column;
        gap: 15px;
    }
}
</style>

<div class="card">
    <h2>📂 Manajemen Kategori</h2>

    <div class="top-bar">
        <form method="GET" action="{{ route('admin.kategori') }}" class="search-form">
            <input type="text" name="search" placeholder="Cari kategori..." value="{{ request('search') }}">
            <button class="btn btn-primary">Cari</button>
        </form>

        <button class="btn btn-primary" onclick="openModal('addModal')">
            ➕ Tambah Kategori
        </button>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah Buku</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori as $index => $item)
            <tr>
                <td>{{ $kategori->firstItem() + $index }}</td>
                <td>{{ $item->nama }}</td>
                <td><span class="badge">{{ $item->buku_count }}</span></td>
                <td>
                    <button class="btn btn-warning"
                        onclick="editCategory({{ $item->id }}, '{{ $item->nama }}')">
                        ✏️ Edit
                    </button>

                    <button class="btn btn-danger"
                        onclick="deleteCategory({{ $item->id }}, '{{ $item->nama }}')">
                        🗑️ Hapus
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #6b7280;">Belum ada kategori</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $kategori->links() }}
</div>

{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal" id="addModal">
    <div class="modal-content">
        <div class="modal-header">
            <span>➕ Tambah Kategori</span>
            <button onclick="closeModal('addModal')" class="btn btn-secondary">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.kategori.store') }}">
            @csrf
            <div class="modal-body">
                <input type="text" name="nama" class="form-control" placeholder="Nama kategori" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL EDIT ================= --}}
<div class="modal" id="editModal">
    <div class="modal-content">
        <div class="modal-header">
            <span>✏️ Edit Kategori</span>
            <button onclick="closeModal('editModal')" class="btn btn-secondary">✕</button>
        </div>
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <input type="text" id="editNama" name="nama" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Batal</button>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL DELETE ================= --}}
<div class="modal" id="deleteModal">
    <div class="modal-content">
        <div class="modal-header">
            <span>🗑️ Hapus Kategori</span>
            <button onclick="closeModal('deleteModal')" class="btn btn-secondary">✕</button>
        </div>
        <div class="modal-body">
            Yakin hapus kategori <b id="deleteName"></b>?
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('deleteModal')">Batal</button>
            <form method="POST" id="deleteForm">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>
</div>

<script>
function openModal(id){
    document.getElementById(id).classList.add('show');
}

function closeModal(id){
    document.getElementById(id).classList.remove('show');
}

function editCategory(id,nama){
    document.getElementById('editNama').value = nama;
    document.getElementById('editForm').action =
        "{{ url('admin/kategori') }}/"+id;
    openModal('editModal');
}

function deleteCategory(id,nama){
    document.getElementById('deleteName').innerText = nama;
    document.getElementById('deleteForm').action =
        "{{ url('admin/kategori') }}/"+id;
    openModal('deleteModal');
}
</script>

@endsection