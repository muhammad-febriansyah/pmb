<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumumans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('slug', 255)->index();
            $table->string('judul');
            $table->longText('content')->nullable();
            $table->string('picture')->nullable();
            $table->dateTime('publish_date')->nullable();
            $table->unsignedInteger('hits')->default(0);
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('informasis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();
            $table->string('slug', 255)->index();
            $table->string('judul');
            $table->longText('content')->nullable();
            $table->string('picture')->nullable();
            $table->dateTime('publish_date')->nullable();
            $table->unsignedInteger('hits')->default(0);
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informasis');
        Schema::dropIfExists('pengumumans');
    }
};
