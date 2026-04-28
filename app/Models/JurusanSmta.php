<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['legacy_id', 'nama', 'aktif'])]
class JurusanSmta extends Model
{
    protected $table = 'jurusan_smtas';

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function programStudis(): BelongsToMany
    {
        return $this->belongsToMany(ProgramStudi::class, 'program_studi_jurusan_smta')->withTimestamps();
    }
}
