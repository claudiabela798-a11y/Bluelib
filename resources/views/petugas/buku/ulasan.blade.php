@extends('petugas.layout.petugas')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Ulasan Buku</h1>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-2 mb-4 rounded">{{ session('success') }}</div>
    @endif

    <table class="min-w-full bg-white border">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2 border">Buku</th>
                <th class="p-2 border">User</th>
                <th class="p-2 border">Rating</th>
                <th class="p-2 border">Isi</th>
                <th class="p-2 border">Tanggal</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ulasan as $u)
            <tr>
                <td class="p-2 border">{{ $u->buku->judul }}</td>
                <td class="p-2 border">{{ $u->user->name }}</td>
                <td class="p-2 border">{{ $u->rating }}/5</td>
                <td class="p-2 border">{{ $u->isi }}</td>
                <td class="p-2 border">{{ $u->created_at->format('d M Y') }}</td>
                <td class="p-2 border">
                    <form action="{{ route('petugas.ulasan.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-2 border text-center">Belum ada ulasan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection