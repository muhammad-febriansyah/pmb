<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['jumlah_soal', 'durasi_menit', 'nilai_minimal', 'aktif', 'info'])]
class TpaSetting extends Model
{
    protected $table = 'tpa_settings';

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'jumlah_soal' => 'integer',
            'durasi_menit' => 'integer',
            'nilai_minimal' => 'decimal:2',
        ];
    }

    public static function current(): self
    {
        return self::query()->orderBy('id')->firstOrCreate([], [
            'jumlah_soal' => 50,
            'durasi_menit' => 120,
            'nilai_minimal' => 60,
            'aktif' => true,
        ]);
    }
}
