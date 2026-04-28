<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * @return array<int, array{groups: string, options: string, value: string}>
     */
    public function defaults(): array
    {
        return [
            // Identitas institusi
            ['groups' => 'general', 'options' => 'web_name', 'value' => 'PMB AMKOP'],
            ['groups' => 'general', 'options' => 'web_url', 'value' => 'http://localhost:8000'],
            ['groups' => 'general', 'options' => 'email', 'value' => 'admin@stieamkop.ac.id'],
            ['groups' => 'general', 'options' => 'telephone', 'value' => '08123456789'],
            ['groups' => 'general', 'options' => 'address', 'value' => 'Makassar, Indonesia'],

            // Periode PMB aktif
            ['groups' => 'config', 'options' => 'tahun_ajaran_aktif', 'value' => (string) date('Y')],
            ['groups' => 'config', 'options' => 'gelombang_aktif', 'value' => '1'],
            ['groups' => 'config', 'options' => 'camaba_registration', 'value' => 'Y'],
            ['groups' => 'config', 'options' => 'maintenance', 'value' => 'N'],

            // Daftar ulang
            ['groups' => 'daftar_ulang', 'options' => 'du_batas_hari', 'value' => '7'],
            ['groups' => 'daftar_ulang', 'options' => 'du_bank_nama', 'value' => 'Bank Mandiri'],
            ['groups' => 'daftar_ulang', 'options' => 'du_bank_atas_nama', 'value' => 'STIE AMKOP'],
            ['groups' => 'daftar_ulang', 'options' => 'du_info_pembayaran', 'value' => 'Lakukan transfer ke Virtual Account di atas sebelum batas waktu pembayaran. Konfirmasi otomatis akan diproses dalam 1×24 jam kerja setelah pembayaran masuk.'],

            // Kontak panitia & layanan
            ['groups' => 'kontak', 'options' => 'panitia_nama', 'value' => 'Panitia PMB STIE AMKOP'],
            ['groups' => 'kontak', 'options' => 'panitia_wa', 'value' => '08123456789'],
            ['groups' => 'kontak', 'options' => 'panitia_email', 'value' => 'pmb@stieamkop.ac.id'],
            ['groups' => 'kontak', 'options' => 'sekretariat_alamat', 'value' => 'Sekretariat PMB, Lt. 1 Gedung Utama, Kampus STIE AMKOP'],
            ['groups' => 'kontak', 'options' => 'sekretariat_jam', 'value' => 'Senin–Jumat, 08.00–15.00 WITA'],
        ];
    }

    public function run(): void
    {
        foreach ($this->defaults() as $row) {
            Setting::query()->firstOrCreate(
                ['options' => $row['options']],
                ['groups' => $row['groups'], 'value' => $row['value']]
            );
        }

        Setting::flushCache();
    }
}
