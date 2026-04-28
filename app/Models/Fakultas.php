<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['legacy_id', 'kode', 'nama', 'aktif'])]
class Fakultas extends Model
{
    protected $table = 'fakultas';

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function programStudis(): HasMany
    {
        return $this->hasMany(ProgramStudi::class);
    }
}
