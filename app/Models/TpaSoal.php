<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'legacy_id', 'bobot', 'soal',
    'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e',
    'jawaban', 'file', 'tipe_file', 'jml_benar', 'jml_salah', 'aktif',
])]
class TpaSoal extends Model
{
    protected $table = 'tpa_soal';

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'bobot' => 'integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function opsiArray(): array
    {
        return [
            'A' => $this->opsi_a,
            'B' => $this->opsi_b,
            'C' => $this->opsi_c,
            'D' => $this->opsi_d,
            'E' => $this->opsi_e,
        ];
    }
}
