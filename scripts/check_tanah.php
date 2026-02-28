<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Denda;
use App\Models\Peminjaman;

$dendas = Denda::where('judul_buku','like','%Tanah%')->orderBy('created_at','desc')->get()->toArray();
$pids = array_map(fn($d)=>$d['peminjaman_id'],$dendas);
$peminjamans = Peminjaman::whereIn('id',$pids)->get()->toArray();

echo "DENDAS:\n" . json_encode($dendas, JSON_PRETTY_PRINT) . "\n\n";
echo "PEMINJAMANS:\n" . json_encode($peminjamans, JSON_PRETTY_PRINT) . "\n";
