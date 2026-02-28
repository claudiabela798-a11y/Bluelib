<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Peminjaman;
use App\Models\Book;

$pid = 29;
$p = Peminjaman::find($pid);
if (! $p) {
    echo "not_found\n";
    exit;
}

if ($p->status === 'selesai') {
    echo "already_selesai\n";
    exit;
}

$book = Book::find($p->buku_id);
if ($book) {
    $book->stok += 1;
    $book->save();
    echo "stock_updated: {$book->id} => {$book->stok}\n";
} else {
    echo "book_missing\n";
}

$p->status = 'selesai';
$p->save();

echo "finalized_peminjaman: {$p->id}\n";
