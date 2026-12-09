<?php

declare(strict_types=1);

namespace App\Models;

use App\Concerns\Timestampable;

class Buku
{
    use Timestampable;

    public function __construct(
        private string $judul
    ) {
        $this->touch();
    }

    public function getJudul(): string
    {
        return $this->judul;
    }
}
