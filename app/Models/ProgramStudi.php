<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'legacy_id', 'kode_dikti', 'fakultas_id', 'jenjang_studi_id',
    'nama', 'singkatan', 'urutan',
    'biaya_pendaftaran', 'biaya_pra_akademik', 'biaya_spp', 'biaya_sks',
    'biaya_seragam', 'biaya_registrasi_krs', 'jml_sks', 'krs_paket', 'aktif',
])]
class ProgramStudi extends Model
{
    protected $table = 'program_studis';

    protected function casts(): array
    {
        return [
            'krs_paket' => 'boolean',
            'aktif' => 'boolean',
            'jml_sks' => 'integer',
        ];
    }

    public function fakultas(): BelongsTo
    {
        return $this->belongsTo(Fakultas::class);
    }

    public function jenjangStudi(): BelongsTo
    {
        return $this->belongsTo(JenjangStudi::class);
    }

    public function jurusanSmtas(): BelongsToMany
    {
        return $this->belongsToMany(JurusanSmta::class, 'program_studi_jurusan_smta')->withTimestamps();
    }
}
