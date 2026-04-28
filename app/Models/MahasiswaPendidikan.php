<?php

namespace App\Models;

use App\Models\Master\JenjangPendidikan;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'mahasiswa_id', 'jenjang_pendidikan_id', 'smta_id', 'jurusan_smta_id',
    'alamat_sekolah_kota_id', 'alamat_sekolah', 'alamat_sekolah_kelurahan',
    'jurusan_pasca', 'raport_matematika', 'raport_indonesia', 'raport_inggris',
    'tahun_lulus',
])]
class MahasiswaPendidikan extends Model
{
    protected $table = 'mahasiswa_pendidikan';

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function jenjangPendidikan(): BelongsTo
    {
        return $this->belongsTo(JenjangPendidikan::class);
    }

    public function smta(): BelongsTo
    {
        return $this->belongsTo(Smta::class);
    }

    public function jurusanSmta(): BelongsTo
    {
        return $this->belongsTo(JurusanSmta::class);
    }

    public function kotaSekolah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'alamat_sekolah_kota_id');
    }
}
