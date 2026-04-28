<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['legacy_id', 'nama'])]
class WargaNegara extends Model
{
    protected $table = 'warga_negaras';
}
