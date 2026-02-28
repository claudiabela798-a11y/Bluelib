@extends('petugas.layout.petugas')
@section('title', 'Data Ulasan')

<style>
body { background-color: #f4f7fa; font-family: 'Arial', sans-serif; color: #333; }
.page-container { padding: 20px; max-width: 1200px; margin: 0 auto; }
.card { background: white; border-radius: 15px; box-shadow: 0 6px 15px rgba(0,0,0,0.1); padding: 30px; }
.card h2 { margin: 0 0 10px 0; font-size: 28px; color: #1e3a5f; font-weight: bold; }
.card p { color: #6b7280; margin-bottom: 20px; }

.table-ulasan { width: 100%; border-collapse: collapse; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); background-color: white; }
.table-ulasan th { background: linear-gradient(135deg,#1e3a5f 0%,#2c4a6b 100%); color:white; padding:15px 12px; text-align:left; font-weight:bold; font-size:14px; }
.table-ulasan td { padding:12px 12px; border:1px solid #ddd; font-size:13px; vertical-align: top; }
.table-ulasan tbody tr:nth-child(even){ background-color:#f8f9fa; }
.table-ulasan tbody tr:hover{ background-color:#e3f2fd; }

.rating { color: #f59e0b; font-weight: bold; }
.btn-danger { background: linear-gradient(135deg,#ef4444,#dc2626); color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
.btn-danger:hover { background: linear-gradient(135deg,#dc2626,#ef4444); }

.empty-state { text-align: center; padding: 40px; color: #6b7280; }
</style>

@section('content')
<div class="page-container">
    <div class="card">
        <h2>Data Ulasan</h2>
        <p>Kelola ulasan buku dari user - Hapus ulasan yang tidak pantas</p>

        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <table class="table-ulasan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Rating</th>
                    <th>Ulasan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ulasan as $index => $u)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $u->user->username ?? '-' }}</td>
                    <td>{{ $u->buku->judul ?? '-' }}</td>
                    <td class="rating">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $u->rating)
                                ⭐
                            @else
                                ☆
                            @endif
                        @endfor
                        <br><small>({{ $u->rating }}/5)</small>
                    </td>
                    <td style="max-width: 300px;">{{ $u->isi ?? '-' }}</td>
                    <td>{{ $u->created_at ? \Carbon\Carbon::parse($u->created_at)->format('d-m-Y') : '-' }}</td>
                    <td>
                        <form action="{{ route('petugas.ulasan.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Yakin hapus ulasan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        Belum ada ulasan dari user
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection