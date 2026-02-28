<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// USER CONTROLLERS
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\PeminjamanController;
use App\Http\Controllers\User\KoleksiController;
use App\Http\Controllers\BukuUserController;
use App\Http\Controllers\UlasanController;

// PETUGAS CONTROLLERS
use App\Http\Controllers\Petugas\PetugasController;
use App\Http\Controllers\Petugas\BukuController as PetugasBukuController;
use App\Http\Controllers\Petugas\ProfileController as ProfileControllerPetugas;
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPeminjamanController;
use App\Http\Controllers\Petugas\PengembalianController;
use App\Http\Controllers\Petugas\DendaController;
use App\Http\Controllers\Petugas\UlasanController as PetugasUlasanController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\BukuController as AdminBukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\Admin\PengembalianController as AdminPengembalianController;
use App\Http\Controllers\Admin\DendaController as AdminDendaController;
use App\Http\Controllers\Admin\UlasanController as AdminUlasanController;

/*
|--------------------------------------------------------------------------
/*
| LANDING
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
})->name('landing');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:user'])->group(function () {

    // Dashboard / Homepage
    Route::get('/homepage', [HomeController::class, 'index'])->name('homepage');

    // Semua Buku (BukuUserController)
    Route::get('/koleksi', [BukuUserController::class, 'index'])->name('koleksi'); 
    Route::get('/buku/{id}', [BukuUserController::class, 'show'])->name('buku.detail');
    Route::post('/buku/{id}/koleksi', [BukuUserController::class, 'simpanKoleksi'])->name('buku.koleksi');

    // Koleksi Saya (favorit user) - KoleksiController
    Route::get('/koleksi-saya', [KoleksiController::class, 'index'])->name('koleksi.saya');
    Route::post('/koleksi/simpan/{id}', [KoleksiController::class, 'store'])->name('koleksi.simpan');
    Route::delete('/koleksi/hapus/{id}', [KoleksiController::class, 'destroy'])->name('koleksi.hapus');

    // Peminjaman
    Route::get('/peminjaman/{id}', [PeminjamanController::class, 'create'])->name('peminjaman.form');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/riwayat', [PeminjamanController::class, 'index'])->name('riwayat');
    Route::get('/peminjaman/{id}/detail', [PeminjamanController::class, 'show'])->name('peminjaman.detail');
    Route::get('/peminjaman/{id}/cetak', [PeminjamanController::class, 'cetak'])->name('peminjaman.cetak');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profil');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profil.update');
    Route::post('/peminjaman/{id}/ajukan', [PeminjamanController::class, 'ajukanPengembalian'])
    ->name('peminjaman.ajukan-pengembalian')
    ->middleware('auth');

Route::post('/ulasan/store', [UlasanController::class, 'store'])->name('ulasan.store');
Route::post('/ulasan/{id}/like', [UlasanController::class, 'like'])->name('ulasan.like');
});

/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/
Route::prefix('petugas')->name('petugas.')->middleware(['auth','role:petugas'])->group(function(){

    // Dashboard
    // Dashboard
Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');

// Buku
Route::get('/buku', [PetugasBukuController::class, 'index'])->name('buku.index');
Route::get('/buku/create', [PetugasBukuController::class, 'create'])->name('buku.create');
Route::post('/buku', [PetugasBukuController::class, 'store'])->name('buku.store');
Route::get('/buku/{id}/edit', [PetugasBukuController::class, 'edit'])->name('buku.edit');
Route::put('/buku/{id}', [PetugasBukuController::class, 'update'])->name('buku.update');
Route::delete('/buku/{id}', [PetugasBukuController::class, 'destroy'])->name('buku.destroy');

// Peminjaman
Route::get('/peminjaman', [PetugasPeminjamanController::class, 'index'])->name('peminjaman.index');
Route::get('/peminjaman/{id}/detail', [PetugasPeminjamanController::class, 'show'])->name('peminjaman.detail');
Route::post('/peminjaman/setujui/{id}', [PetugasPeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
Route::post('/peminjaman/tolak/{id}', [PetugasPeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
// Tambahan route untuk tandai terlambat
Route::post('/peminjaman/tandai-terlambat/{id}', [PetugasPeminjamanController::class, 'tandaiTerlambat'])->name('peminjaman.tandaiTerlambat');
Route::post('/peminjaman/setujui-pengembalian/{id}', [PetugasPeminjamanController::class, 'setujuiPengembalian'])->name('peminjaman.setujuiPengembalian');
Route::post('/peminjaman/finalize/{id}', [PetugasPeminjamanController::class, 'finalizePengembalian'])->name('peminjaman.finalize');
Route::post('/peminjaman/ubah-status/{id}', [PetugasPeminjamanController::class, 'ubahStatus'])->name('peminjaman.ubah-status');

 // Pengembalian Buku
Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
Route::get('/pengembalian/export-pdf', [PengembalianController::class, 'exportPdf'])->name('pengembalian.exportPdf');

// Profile Petugas
Route::get('/profile', [ProfileControllerPetugas::class, 'index'])->name('profile');
Route::put('/profile/update', [ProfileControllerPetugas::class, 'update'])->name('profile.update');

// Notifikasi peminjaman
Route::get('/notifikasi', [PetugasController::class, 'notifikasi'])->name('notifikasi');

    // Cek kode peminjaman
   Route::get('/cek-kode', [PetugasController::class, 'cekKode'])->name('cek.kode');

   Route::get('/denda', [DendaController::class, 'index'])->name('denda.index');
   Route::post('/denda/{id}/lunas', [DendaController::class, 'lunas'])->name('denda.lunas');

    // Ulasan Petugas
  // Ulasan
Route::get('/ulasan', [PetugasUlasanController::class, 'index'])->name('ulasan');
Route::delete('/ulasan/{id}', [PetugasUlasanController::class, 'destroy'])->name('ulasan.destroy');
    Route::post('/peminjaman/kirim-peringatan/{id}', [PetugasPeminjamanController::class, 'kirimPeringatan'])->name('peminjaman.kirimPeringatan');
    // Di dalam grup routes petugas
Route::delete('/pengembalian/{id}', [PengembalianController::class, 'destroy'])->name('pengembalian.destroy');
Route::get('/buku/export-pdf', [PetugasBukuController::class, 'exportPdf'])->name('buku.exportPdf');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function(){

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Buku
    Route::get('/buku', [AdminBukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/create', [AdminBukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [AdminBukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{id}/edit', [AdminBukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{id}', [AdminBukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id}', [AdminBukuController::class, 'destroy'])->name('buku.destroy');

    // Users & Petugas
    Route::get('/users', [UserController::class, 'list'])->name('users.list');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Tambah admin
    Route::get('/admin/create', [UserController::class, 'createAdmin'])->name('admin.create');
    Route::post('/admin', [UserController::class, 'storeAdmin'])->name('admin.store');

    // Tambah petugas
    Route::get('/petugas/create', [UserController::class, 'createPetugas'])->name('petugas.create');
    Route::post('/petugas', [UserController::class, 'storePetugas'])->name('petugas.store');

    Route::get('/peminjaman', [AdminPeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/{id}/detail', [AdminPeminjamanController::class, 'show'])->name('peminjaman.detail');
    Route::post('/peminjaman/setujui/{id}', [AdminPeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
    Route::post('/peminjaman/tolak/{id}', [AdminPeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
    Route::post('/peminjaman/setujui-pengembalian/{id}', [AdminPeminjamanController::class, 'setujuiPengembalian'])->name('peminjaman.setujuiPengembalian');
    Route::post('/peminjaman/finalize/{id}', [AdminPeminjamanController::class, 'finalizePengembalian'])->name('peminjaman.finalizePengembalian');
    Route::post('/peminjaman/ubah-status/{id}', [AdminPeminjamanController::class, 'ubahStatus'])->name('peminjaman.ubah-status');

    // Profile (reuse petugas profile view/controller)
    Route::get('/profile', [ProfileControllerPetugas::class, 'index'])->name('profile');
    Route::put('/profile/update', [ProfileControllerPetugas::class, 'update'])->name('profile.update');

    Route::get('/pengembalian', [AdminPengembalianController::class, 'index'])->name('pengembalian.index');
    Route::get('/pengembalian/export-pdf', [AdminPengembalianController::class, 'exportPdf'])->name('pengembalian.exportPdf');

    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.delete');

    Route::get('/denda', [AdminDendaController::class, 'index'])->name('denda.index');
    Route::post('/peminjaman/tandai-terlambat/{id}', [AdminPeminjamanController::class, 'tandaiTerlambat'])->name('peminjaman.tandaiTerlambat');
    Route::post('/peminjaman/kirim-peringatan/{id}', [AdminPeminjamanController::class, 'kirimPeringatan'])->name('peminjaman.kirimPeringatan');
    Route::delete('/pengembalian/{id}', [PengembalianController::class, 'destroy'])->name('pengembalian.destroy');
    Route::get('/buku/export-pdf', [AdminBukuController::class, 'exportPdf'])->name('buku.exportPdf');

    // Ulasan
Route::get('/ulasan', [AdminUlasanController::class, 'index'])->name('ulasan');
Route::delete('/ulasan/{id}', [AdminUlasanController::class, 'destroy'])->name('ulasan.destroy');
});