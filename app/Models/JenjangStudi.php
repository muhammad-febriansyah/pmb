<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['legacy_id', 'kode', 'singkatan', 'nama', 'aktif'])]
class JenjangStudi extends Model
{
    protected $table = 'jenjang_studis';

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function programStudis(): HasMany
    {
        return $this->hasMany(ProgramStudi::class);
    }

    public function jalurPendaftarans(): HasMany
    {
        return $this->hasMany(JalurPendaftaran::class);
    }
}
