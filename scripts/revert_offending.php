<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Peminjaman;

$rows = DB::select("SELECT p.id AS peminjaman_id FROM peminjaman p JOIN dendas d ON d.peminjaman_id = p.id WHERE p.status = 'selesai' AND d.status = 'Belum Lunas'");

if (empty($rows)) {
    echo "no_offending\n";
    exit;
}

foreach ($rows as $r) {
    $pid = $r->peminjaman_id;
    $p = Peminjaman::find($pid);
    if ($p) {
        $p->status = 'terlambat';
        $p->save();
        echo "reverted: {$pid}\n";
    }
}

echo "done\n";
