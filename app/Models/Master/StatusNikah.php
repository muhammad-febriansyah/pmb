<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['legacy_id', 'nama'])]
class StatusNikah extends Model
{
    protected $table = 'status_nikahs';
}
