<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use Illuminate\Database\Seeder;

class FakultasSeeder extends Seeder
{
    public function run(): void
    {
        // Legacy DB lama tabel `fakultas` kosong, tetapi `program_studi.fakultas_id`
        // mereferensikan id 1 & 2. Kita seed default supaya FK terhubung.
        $rows = [
            ['legacy_id' => 1, 'kode' => '1', 'nama' => 'Fakultas Ekonomi & Bisnis'],
            ['legacy_id' => 2, 'kode' => '2', 'nama' => 'Pascasarjana'],
        ];

        foreach ($rows as $row) {
            Fakultas::updateOrCreate(['legacy_id' => $row['legacy_id']], $row + ['aktif' => true]);
        }
    }
}
