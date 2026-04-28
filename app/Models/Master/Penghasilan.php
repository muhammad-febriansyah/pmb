<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['legacy_id', 'dikti_code', 'nama', 'batas_bawah', 'batas_atas'])]
class Penghasilan extends Model
{
    protected $table = 'penghasilans';
}
