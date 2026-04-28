<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agamas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('dikti_code', 10)->nullable();
            $table->string('nama', 100);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('darahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('golongan', 10);
            $table->timestamps();
        });

        Schema::create('status_nikahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('nama', 100);
            $table->timestamps();
        });

        Schema::create('warga_negaras', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('nama', 50);
            $table->timestamps();
        });

        Schema::create('jenis_tinggals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('dikti_code', 10)->nullable();
            $table->string('nama', 100);
            $table->timestamps();
        });

        Schema::create('alat_transportasis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('dikti_code', 10)->nullable();
            $table->string('nama', 100);
            $table->timestamps();
        });

        Schema::create('pekerjaans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('dikti_code', 10)->nullable();
            $table->string('nama', 100);
            $table->timestamps();
        });

        Schema::create('penghasilans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('dikti_code', 10)->nullable();
            $table->string('nama', 100);
            $table->unsignedBigInteger('batas_bawah')->nullable();
            $table->unsignedBigInteger('batas_atas')->nullable();
            $table->timestamps();
        });

        Schema::create('sumber_danas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('nama', 100);
            $table->timestamps();
        });

        Schema::create('jenjang_pendidikans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('dikti_code', 10)->nullable();
            $table->string('nama', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenjang_pendidikans');
        Schema::dropIfExists('sumber_danas');
        Schema::dropIfExists('penghasilans');
        Schema::dropIfExists('pekerjaans');
        Schema::dropIfExists('alat_transportasis');
        Schema::dropIfExists('jenis_tinggals');
        Schema::dropIfExists('warga_negaras');
        Schema::dropIfExists('status_nikahs');
        Schema::dropIfExists('darahs');
        Schema::dropIfExists('agamas');
    }
};
