<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')->insert([
            ['groups' => 'daftar_ulang', 'options' => 'du_bank_no_rekening', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['groups' => 'daftar_ulang', 'options' => 'du_bank_foto',        'value' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('options', ['du_bank_no_rekening', 'du_bank_foto'])->delete();
    }
};
