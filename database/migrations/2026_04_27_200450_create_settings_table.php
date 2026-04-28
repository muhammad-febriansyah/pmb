<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old table if exists
        Schema::dropIfExists('app_settings');

        Schema::create('settings', function (Blueprint $table) {
            $table->id('id_setting');
            $table->string('groups', 50);
            $table->string('options', 100);
            $table->text('value')->nullable();
            $table->timestamps();

            $table->index(['groups', 'options']);
        });

        // Seed initial legacy-style data
        $now = now();
        $settings = [
            ['groups' => 'general', 'options' => 'web_name', 'value' => 'PMB AMKOP'],
            ['groups' => 'general', 'options' => 'web_url', 'value' => 'http://localhost:8000'],
            ['groups' => 'general', 'options' => 'email', 'value' => 'admin@stieamkop.ac.id'],
            ['groups' => 'general', 'options' => 'telephone', 'value' => '08123456789'],
            ['groups' => 'general', 'options' => 'address', 'value' => 'Makassar, Indonesia'],
            ['groups' => 'config', 'options' => 'tahun_ajaran_aktif', 'value' => date('Y')],
            ['groups' => 'config', 'options' => 'gelombang_aktif', 'value' => '1'],
            ['groups' => 'config', 'options' => 'camaba_registration', 'value' => 'Y'],
            ['groups' => 'config', 'options' => 'maintenance', 'value' => 'N'],
        ];

        foreach ($settings as $s) {
            DB::table('settings')->insert(array_merge($s, ['created_at' => $now, 'updated_at' => $now]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
