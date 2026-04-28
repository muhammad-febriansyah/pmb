<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['legacy_id', 'kota_kode', 'wilayah_id', 'nama', 'aktif'])]
class Smta extends Model
{
    protected $table = 'smtas';

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class);
    }
}
