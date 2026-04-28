<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['legacy_id', 'dikti_code', 'nama', 'aktif'])]
class Agama extends Model
{
    protected $table = 'agamas';

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }
}
