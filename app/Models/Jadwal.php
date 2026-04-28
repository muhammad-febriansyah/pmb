<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'legacy_id', 'gelombang', 'tanggal_mulai', 'tanggal_selesai',
    'pengumuman_seleksi', 'daftar_ulang_mulai', 'daftar_ulang_selesai',
    'tahun_ajaran', 'jalur', 'status_pendaftaran',
])]
class Jadwal extends Model
{
    protected $table = 'jadwals';

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'pengumuman_seleksi' => 'date',
            'daftar_ulang_mulai' => 'date',
            'daftar_ulang_selesai' => 'date',
            'status_pendaftaran' => 'boolean',
        ];
    }
}
