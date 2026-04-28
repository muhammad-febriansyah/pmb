<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'legacy_id', 'dikti_code', 'induk_dikti_code', 'nama',
    'level', 'kode_bps', 'kode_dagri',
])]
class Wilayah extends Model
{
    protected $table = 'wilayahs';

    public const LEVEL_NEGARA = 0;

    public const LEVEL_PROPINSI = 1;

    public const LEVEL_KAB_KOTA = 2;

    public const LEVEL_KECAMATAN = 3;

    protected function casts(): array
    {
        return ['level' => 'integer'];
    }

    public function induk(): BelongsTo
    {
        return $this->belongsTo(self::class, 'induk_dikti_code', 'dikti_code');
    }

    public function turunans(): HasMany
    {
        return $this->hasMany(self::class, 'induk_dikti_code', 'dikti_code');
    }

    public function scopePropinsi($q)
    {
        return $q->where('level', self::LEVEL_PROPINSI);
    }

    public function scopeKabupaten($q)
    {
        return $q->where('level', self::LEVEL_KAB_KOTA);
    }
}
