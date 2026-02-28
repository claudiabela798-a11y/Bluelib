<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <button class="hamburger" id="toggleSidebar">☰</button>
        <h2>BlueLib</h2>
    </div>

    <div class="menu">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fa fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.buku.index') }}">
            <i class="fa fa-book"></i>
            <span>Data Buku</span>
        </a>
        <a href="{{ route('admin.users.list') }}">
            <i class="fa fa-users"></i>
            <span>Data User</span>
        </a>
        <a href="{{ route('admin.peminjaman.index') }}">
            <i class="fa fa-book-reader"></i>
            <span>Peminjaman</span>
        </a>
        <a href="{{ route('admin.pengembalian.index') }}">
            <i class="fa fa-undo-alt"></i>
            <span>Pengembalian Buku</span>
        </a>
        <a href="{{ route('admin.denda.index') }}">
            <i class="fa fa-dollar-sign"></i>
            <span>Denda</span>
        </a>
        <a href="{{ route('admin.kategori') }}">
            <i class="fa fa-tags"></i>
            <span>Kategori</span>
        </a>
         <a href="{{ route('admin.ulasan') }}">
            <i class="fa fa-comment"></i>
            <span>Ulasan</span>
        </a>
    </div>

    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <i class="fa fa-sign-out-alt"></i>
                <span>Log Out</span>
            </button>
        </form>
    </div>
</div>