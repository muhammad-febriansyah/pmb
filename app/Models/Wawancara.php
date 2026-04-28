<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'legacy_id', 'mahasiswa_id', 'jadwal_tanggal', 'via',
    'tanggal_penilaian', 'selesai', 'nilai', 'catatan',
    'user_penilai_id', 'tahun_ajaran',
])]
class Wawancara extends Model
{
    protected $table = 'wawancaras';

    protected function casts(): array
    {
        return [
            'jadwal_tanggal' => 'date',
            'tanggal_penilaian' => 'date',
            'selesai' => 'boolean',
            'nilai' => 'integer',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function userPenilai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_penilai_id');
    }
}
