<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['legacy_id', 'dikti_code', 'nama'])]
class AlatTransportasi extends Model
{
    protected $table = 'alat_transportasis';
}
