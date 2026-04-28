<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'mahasiswa_id', 'alamat_asal', 'alamat_asal_kota_id',
    'alamat_asal_kelurahan', 'alamat_asal_kodepos',
    'alamat_sekarang', 'alamat_sekarang_kota_id', 'domisili',
])]
class MahasiswaAlamat extends Model
{
    protected $table = 'mahasiswa_alamat';

    protected function casts(): array
    {
        return ['domisili' => 'integer'];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function kotaAsal(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'alamat_asal_kota_id');
    }

    public function kotaSekarang(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'alamat_sekarang_kota_id');
    }
}
