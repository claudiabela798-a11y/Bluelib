<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Backup dendas
try {
    \Illuminate\Support\Facades\DB::statement('CREATE TABLE IF NOT EXISTS denda_backup AS SELECT * FROM dendas');
    echo "backup_ok\n";
} catch (Exception $e) {
    echo "backup_error: " . $e->getMessage() . "\n";
}

// Recompute and update non-positive denda rows
try {
    \Illuminate\Support\Facades\DB::statement("UPDATE dendas d JOIN peminjaman p ON p.id = d.peminjaman_id SET d.hari_terlambat = GREATEST(DATEDIFF(CURDATE(), p.tanggal_kembali),0), d.denda = GREATEST(DATEDIFF(CURDATE(), p.tanggal_kembali),0) * 5000, d.status = CASE WHEN GREATEST(DATEDIFF(CURDATE(), p.tanggal_kembali),0) > 0 THEN 'Belum Lunas' ELSE 'Lunas' END WHERE d.denda <= 0");
    echo "update_ok\n";
} catch (Exception $e) {
    echo "update_error: " . $e->getMessage() . "\n";
}

// Show updated rows for Perahu and Tanah
try {
    $perahu = \App\Models\Denda::where('judul_buku','like','%Perahu%')->orderBy('created_at','desc')->get()->toArray();
    $tanah = \App\Models\Denda::where('judul_buku','like','%Tanah%')->orderBy('created_at','desc')->get()->toArray();
    echo "PERAHU:\n" . json_encode($perahu) . "\n";
    echo "TANAH:\n" . json_encode($tanah) . "\n";
} catch (Exception $e) {
    echo "fetch_error: " . $e->getMessage() . "\n";
}
