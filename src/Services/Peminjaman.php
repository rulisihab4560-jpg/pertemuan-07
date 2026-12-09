<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;

class Peminjaman
{
    public function pinjam(Anggota $anggota, Buku $buku): string
    {
        return "Anggota '{$anggota->getNama()}' meminjam buku '{$buku->getJudul()}' (dicatat: {$buku->getCreatedAt()}).";
    }
}
