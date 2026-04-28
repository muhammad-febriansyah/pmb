<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['legacy_id', 'dikti_code', 'nama'])]
class JenisTinggal extends Model
{
    protected $table = 'jenis_tinggals';
}
