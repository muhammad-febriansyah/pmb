<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenjang_studis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('kode', 5)->nullable();
            $table->string('singkatan', 5)->nullable();
            $table->string('nama', 50);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('fakultas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('kode', 5)->nullable();
            $table->string('nama', 100);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('program_studis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('kode_dikti', 10)->nullable();
            $table->foreignId('fakultas_id')->nullable()->constrained('fakultas')->nullOnDelete();
            $table->foreignId('jenjang_studi_id')->nullable()->constrained('jenjang_studis')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('singkatan', 150)->nullable();
            $table->string('urutan', 5)->nullable();
            $table->unsignedBigInteger('biaya_pendaftaran')->default(0);
            $table->unsignedBigInteger('biaya_pra_akademik')->default(0);
            $table->unsignedBigInteger('biaya_spp')->default(0);
            $table->unsignedBigInteger('biaya_sks')->default(0);
            $table->unsignedBigInteger('biaya_seragam')->default(0);
            $table->unsignedBigInteger('biaya_registrasi_krs')->default(0);
            $table->unsignedSmallInteger('jml_sks')->default(0);
            $table->boolean('krs_paket')->default(false);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('jurusan_smtas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('nama', 150);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('program_studi_jurusan_smta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->constrained('program_studis')->cascadeOnDelete();
            $table->foreignId('jurusan_smta_id')->constrained('jurusan_smtas')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['program_studi_id', 'jurusan_smta_id'], 'prodi_jurusan_smta_unique');
        });

        Schema::create('jalur_pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('jenjang_studi_id')->nullable()->constrained('jenjang_studis')->nullOnDelete();
            $table->string('nama', 100);
            $table->string('subnama', 100)->nullable();
            $table->string('seo', 100)->nullable();
            $table->string('penjelasan', 200)->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->unsignedTinyInteger('gelombang')->default(1);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->date('pengumuman_seleksi')->nullable();
            $table->date('daftar_ulang_mulai')->nullable();
            $table->date('daftar_ulang_selesai')->nullable();
            $table->year('tahun_ajaran')->nullable();
            $table->string('jalur', 25)->nullable();
            $table->boolean('status_pendaftaran')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
        Schema::dropIfExists('jalur_pendaftarans');
        Schema::dropIfExists('program_studi_jurusan_smta');
        Schema::dropIfExists('jurusan_smtas');
        Schema::dropIfExists('program_studis');
        Schema::dropIfExists('fakultas');
        Schema::dropIfExists('jenjang_studis');
    }
};
