<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$res = DB::select("SELECT p.id AS peminjaman_id, p.buku_id, b.judul, p.status AS peminjaman_status, d.id AS denda_id, d.denda, d.status AS denda_status FROM peminjaman p JOIN dendas d ON d.peminjaman_id = p.id JOIN buku b ON b.id = p.buku_id WHERE p.status = 'selesai' AND d.status = 'Belum Lunas'");

echo json_encode($res, JSON_PRETTY_PRINT);
