<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wawancaras', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->foreignId('mahasiswa_id')->unique()->constrained('mahasiswa')->cascadeOnDelete();

            $table->date('jadwal_tanggal')->nullable();
            $table->enum('via', ['ONLINE', 'OFFLINE'])->nullable();
            $table->date('tanggal_penilaian')->nullable();
            $table->boolean('selesai')->default(false);
            $table->unsignedSmallInteger('nilai')->nullable()->comment('0-100');
            $table->text('catatan')->nullable();
            $table->foreignId('user_penilai_id')->nullable()->constrained('users')->nullOnDelete();
            $table->year('tahun_ajaran')->nullable();
            $table->timestamps();

            $table->index(['tahun_ajaran', 'selesai']);
            $table->index(['jadwal_tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wawancaras');
    }
};
