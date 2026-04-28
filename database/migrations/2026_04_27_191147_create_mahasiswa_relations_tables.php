<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa_alamat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->unique()->constrained('mahasiswa')->cascadeOnDelete();
            $table->string('alamat_asal', 250)->nullable();
            $table->foreignId('alamat_asal_kota_id')->nullable()->constrained('wilayahs')->nullOnDelete();
            $table->string('alamat_asal_kelurahan', 100)->nullable();
            $table->string('alamat_asal_kodepos', 6)->nullable();

            $table->string('alamat_sekarang', 250)->nullable();
            $table->foreignId('alamat_sekarang_kota_id')->nullable()->constrained('wilayahs')->nullOnDelete();
            $table->unsignedTinyInteger('domisili')->nullable()->comment('1=asal, 2=sekarang');
            $table->timestamps();
        });

        Schema::create('mahasiswa_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->unique()->constrained('mahasiswa')->cascadeOnDelete();
            $table->foreignId('jenjang_pendidikan_id')->nullable()->constrained('jenjang_pendidikans')->nullOnDelete();
            $table->foreignId('smta_id')->nullable()->constrained('smtas')->nullOnDelete();
            $table->foreignId('jurusan_smta_id')->nullable()->constrained('jurusan_smtas')->nullOnDelete();
            $table->foreignId('alamat_sekolah_kota_id')->nullable()->constrained('wilayahs')->nullOnDelete();
            $table->string('alamat_sekolah', 250)->nullable();
            $table->string('alamat_sekolah_kelurahan', 100)->nullable();
            $table->string('jurusan_pasca', 50)->nullable()->comment('jurusan SMTA via input bebas (kalau pasca)');
            $table->decimal('raport_matematika', 5, 2)->nullable();
            $table->decimal('raport_indonesia', 5, 2)->nullable();
            $table->decimal('raport_inggris', 5, 2)->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->timestamps();
        });

        Schema::create('mahasiswa_orangtua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->enum('peran', ['ayah', 'ibu', 'wali']);
            $table->string('nama', 100)->nullable();
            $table->unsignedTinyInteger('status')->nullable()->comment('1=hidup, 2=wafat');
            $table->date('tanggal_wafat')->nullable();
            $table->foreignId('pendidikan_id')->nullable()->constrained('jenjang_pendidikans')->nullOnDelete();
            $table->foreignId('pekerjaan_id')->nullable()->constrained('pekerjaans')->nullOnDelete();
            $table->foreignId('penghasilan_id')->nullable()->constrained('penghasilans')->nullOnDelete();
            $table->foreignId('agama_id')->nullable()->constrained('agamas')->nullOnDelete();
            $table->string('alamat', 250)->nullable();
            $table->foreignId('kota_id')->nullable()->constrained('wilayahs')->nullOnDelete();
            $table->string('kelurahan', 100)->nullable();
            $table->string('telp', 20)->nullable();
            $table->unsignedTinyInteger('tanggungan')->nullable()->comment('hanya untuk ayah');
            $table->timestamps();

            $table->unique(['mahasiswa_id', 'peran']);
        });

        Schema::create('mahasiswa_pilihan_prodi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->unsignedTinyInteger('urutan')->comment('1=pilihan pertama, 2=pilihan kedua');
            $table->foreignId('program_studi_id')->constrained('program_studis')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['mahasiswa_id', 'urutan']);
        });

        Schema::create('mahasiswa_seleksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->unique()->constrained('mahasiswa')->cascadeOnDelete();

            $table->boolean('isi_formulir')->default(false);
            $table->boolean('tes_tpa')->default(false);
            $table->boolean('input_raport')->default(false);
            $table->boolean('jadwal_wawancara')->default(false);
            $table->boolean('isi_berkas')->default(false);
            $table->boolean('verifikasi_berkas')->default(false);
            $table->boolean('bayar_daftarulang')->default(false);
            $table->boolean('daftar_ulang')->default(false);
            $table->boolean('ambil_data_siska')->default(false);

            $table->date('tgl_isi_formulir')->nullable();
            $table->date('tgl_isi_berkas')->nullable();
            $table->dateTime('batas_bayar_daftarulang')->nullable();
            $table->date('tgl_konfirmasi_daftar_ulang')->nullable();
            $table->date('daftar_ulang_tgl')->nullable();
            $table->date('tgl_verifikasi_berkas')->nullable();

            $table->string('status_seleksi', 15)->nullable()->index();
            $table->foreignId('prodi_lulus_id')->nullable()->constrained('program_studis')->nullOnDelete();
            $table->dateTime('tgl_input_seleksi')->nullable();

            $table->foreignId('user_input_seleksi_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('user_konfirmasi_daftar_ulang_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('user_konfirmasi_verifikasi_berkas_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });

        Schema::create('mahasiswa_keuangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->unique()->constrained('mahasiswa')->cascadeOnDelete();
            $table->string('va', 18)->nullable()->index();
            $table->string('kode_unik', 30)->nullable();
            $table->string('kode_refferal', 20)->nullable();
            $table->string('kode_registrasi', 6)->nullable();
            $table->foreignId('sumber_dana_id')->nullable()->constrained('sumber_danas')->nullOnDelete();
            $table->unsignedTinyInteger('biaya_kuliah')->nullable();
            $table->string('no_askes', 50)->nullable();
            $table->string('keinginan', 100)->nullable();
            $table->string('ukuran_jas', 5)->nullable();
            $table->string('info_mengetahui', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa_keuangan');
        Schema::dropIfExists('mahasiswa_seleksi');
        Schema::dropIfExists('mahasiswa_pilihan_prodi');
        Schema::dropIfExists('mahasiswa_orangtua');
        Schema::dropIfExists('mahasiswa_pendidikan');
        Schema::dropIfExists('mahasiswa_alamat');
    }
};
