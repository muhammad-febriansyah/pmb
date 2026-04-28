<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'legacy_id', 'slug', 'judul', 'content', 'picture',
    'publish_date', 'hits', 'editor_id', 'aktif',
])]
class Informasi extends Model
{
    protected $table = 'informasis';

    protected function casts(): array
    {
        return [
            'publish_date' => 'datetime',
            'aktif' => 'boolean',
            'hits' => 'integer',
        ];
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editor_id');
    }
}
