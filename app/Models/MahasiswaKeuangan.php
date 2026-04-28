<?php

namespace App\Models;

use App\Models\Master\SumberDana;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'mahasiswa_id', 'va', 'kode_unik', 'kode_refferal', 'kode_registrasi',
    'sumber_dana_id', 'biaya_kuliah', 'no_askes',
    'keinginan', 'ukuran_jas', 'info_mengetahui',
])]
class MahasiswaKeuangan extends Model
{
    protected $table = 'mahasiswa_keuangan';

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function sumberDana(): BelongsTo
    {
        return $this->belongsTo(SumberDana::class);
    }
}
