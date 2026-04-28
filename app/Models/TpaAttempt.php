<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'legacy_id', 'mahasiswa_id', 'soal_ids', 'jawaban',
    'jml_benar', 'nilai', 'nilai_bobot',
    'tgl_mulai', 'tgl_selesai', 'tahun_ajaran', 'selesai',
])]
class TpaAttempt extends Model
{
    protected $table = 'tpa_attempts';

    protected function casts(): array
    {
        return [
            'soal_ids' => 'array',
            'jawaban' => 'array',
            'tgl_mulai' => 'datetime',
            'tgl_selesai' => 'datetime',
            'selesai' => 'boolean',
            'nilai' => 'decimal:2',
            'nilai_bobot' => 'decimal:2',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function durasiDetik(): ?int
    {
        if (! $this->tgl_mulai || ! $this->tgl_selesai) {
            return null;
        }

        return (int) abs($this->tgl_selesai->diffInSeconds($this->tgl_mulai));
    }
}
