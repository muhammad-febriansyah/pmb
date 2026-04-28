<?php

namespace App\Models;

use App\Models\Master\Agama;
use App\Models\Master\JenjangPendidikan;
use App\Models\Master\Pekerjaan;
use App\Models\Master\Penghasilan;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'mahasiswa_id', 'peran', 'nama', 'status', 'tanggal_wafat',
    'pendidikan_id', 'pekerjaan_id', 'penghasilan_id', 'agama_id',
    'alamat', 'kota_id', 'kelurahan', 'telp', 'tanggungan',
])]
class MahasiswaOrangtua extends Model
{
    protected $table = 'mahasiswa_orangtua';

    protected function casts(): array
    {
        return [
            'tanggal_wafat' => 'date',
            'status' => 'integer',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function pendidikan(): BelongsTo
    {
        return $this->belongsTo(JenjangPendidikan::class, 'pendidikan_id');
    }

    public function pekerjaan(): BelongsTo
    {
        return $this->belongsTo(Pekerjaan::class);
    }

    public function penghasilan(): BelongsTo
    {
        return $this->belongsTo(Penghasilan::class);
    }

    public function agama(): BelongsTo
    {
        return $this->belongsTo(Agama::class);
    }

    public function kota(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'kota_id');
    }
}
