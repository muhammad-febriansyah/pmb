<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smtas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('kota_kode', 20)->nullable();
            $table->foreignId('wilayah_id')->nullable();
            $table->string('nama', 150);
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index('nama');
            $table->index('wilayah_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smtas');
    }
};
