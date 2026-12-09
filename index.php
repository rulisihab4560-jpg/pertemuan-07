<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

$buku = new Buku('Pemrograman Berorientasi Objek dengan PHP');
$anggota = new Anggota('Ruli Sihab');
$peminjaman = new Peminjaman();

echo "Judul Buku: {$buku->getJudul()} | CreatedAt: {$buku->getCreatedAt()}\n";
echo "Anggota: {$anggota->getNama()} | CreatedAt: {$anggota->getCreatedAt()}\n";
echo $peminjaman->pinjam($anggota, $buku) . "\n";
