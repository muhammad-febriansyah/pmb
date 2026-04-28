<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['legacy_id', 'dikti_code', 'nama'])]
class JenjangPendidikan extends Model
{
    protected $table = 'jenjang_pendidikans';
}
