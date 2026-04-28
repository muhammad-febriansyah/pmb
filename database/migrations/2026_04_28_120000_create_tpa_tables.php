<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tpa_soal', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->unsignedTinyInteger('bobot')->default(1);
            $table->longText('soal');
            $table->longText('opsi_a');
            $table->longText('opsi_b');
            $table->longText('opsi_c');
            $table->longText('opsi_d');
            $table->longText('opsi_e');
            $table->char('jawaban', 1)->comment('A/B/C/D/E');
            $table->string('file', 150)->nullable();
            $table->string('tipe_file', 50)->nullable();
            $table->unsignedInteger('jml_benar')->default(0);
            $table->unsignedInteger('jml_salah')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['aktif']);
        });

        Schema::create('tpa_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('jumlah_soal')->default(50);
            $table->unsignedSmallInteger('durasi_menit')->default(120);
            $table->decimal('nilai_minimal', 5, 2)->default(60);
            $table->boolean('aktif')->default(true);
            $table->text('info')->nullable()->comment('Petunjuk pengerjaan tes');
            $table->timestamps();
        });

        Schema::create('tpa_attempts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->json('soal_ids')->comment('array urutan id soal yang diberikan');
            $table->json('jawaban')->nullable()->comment('{"id_soal": "A"}');
            $table->unsignedInteger('jml_benar')->default(0);
            $table->decimal('nilai', 5, 2)->default(0)->comment('persentase 0-100');
            $table->decimal('nilai_bobot', 5, 2)->default(0);
            $table->dateTime('tgl_mulai')->nullable();
            $table->dateTime('tgl_selesai')->nullable();
            $table->year('tahun_ajaran')->nullable();
            $table->boolean('selesai')->default(false);
            $table->timestamps();

            $table->index(['mahasiswa_id', 'selesai']);
            $table->index(['tahun_ajaran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tpa_attempts');
        Schema::dropIfExists('tpa_settings');
        Schema::dropIfExists('tpa_soal');
    }
};
