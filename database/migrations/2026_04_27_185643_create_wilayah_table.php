<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('dikti_code', 8)->nullable()->index();
            $table->string('induk_dikti_code', 8)->nullable()->index();
            $table->string('nama', 100);
            $table->unsignedTinyInteger('level')->comment('1=negara, 2=propinsi, 3=kab/kota, 4=kecamatan');
            $table->string('kode_bps', 7)->nullable();
            $table->string('kode_dagri', 7)->nullable();
            $table->timestamps();

            $table->index(['level', 'induk_dikti_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayahs');
    }
};
