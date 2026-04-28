<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();

            // Identitas pendaftaran
            $table->string('no_peserta', 12)->nullable()->unique();
            $table->string('nim', 20)->nullable()->unique();
            $table->string('nik', 25)->nullable()->index();
            $table->string('kip', 25)->nullable();
            $table->string('nisn', 20)->nullable();

            // Auth (guard 'mahasiswa')
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->string('forget_key', 100)->nullable();

            // Identitas pribadi
            $table->string('nama_lengkap', 100);
            $table->char('jenkel', 1)->nullable()->comment('L/P');
            $table->string('telp', 16)->nullable();
            $table->string('no_wa', 16)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('tinggi', 5)->nullable();
            $table->string('berat', 5)->nullable();
            $table->string('foto', 150)->default('no_photo.jpg');
            $table->string('hobi', 100)->nullable();

            // Lookup FK (nullable karena data legacy banyak yang null)
            $table->foreignId('agama_id')->nullable()->constrained('agamas')->nullOnDelete();
            $table->foreignId('darah_id')->nullable()->constrained('darahs')->nullOnDelete();
            $table->foreignId('status_nikah_id')->nullable()->constrained('status_nikahs')->nullOnDelete();
            $table->foreignId('warga_negara_id')->nullable()->constrained('warga_negaras')->nullOnDelete();

            // Pendaftaran
            $table->foreignId('jenjang_studi_id')->nullable()->constrained('jenjang_studis')->nullOnDelete();
            $table->foreignId('jalur_pendaftaran_id')->nullable()->constrained('jalur_pendaftarans')->nullOnDelete();
            $table->unsignedTinyInteger('gelombang_daftar')->nullable();
            $table->year('tahun_ajaran')->nullable();
            $table->dateTime('tgl_daftar')->nullable();

            // Status akun
            $table->boolean('block')->default(false);
            $table->foreignId('user_konfirmasi_akun_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tgl_konfirmasi_akun')->nullable();

            $table->timestamps();

            $table->index(['tahun_ajaran', 'jenjang_studi_id']);
            $table->index(['jalur_pendaftaran_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
