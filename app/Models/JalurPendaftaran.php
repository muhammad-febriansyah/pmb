<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'legacy_id', 'jenjang_studi_id', 'nama', 'subnama', 'seo',
    'penjelasan', 'deskripsi', 'aktif',
])]
class JalurPendaftaran extends Model
{
    protected $table = 'jalur_pendaftarans';

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function jenjangStudi(): BelongsTo
    {
        return $this->belongsTo(JenjangStudi::class);
    }
}
