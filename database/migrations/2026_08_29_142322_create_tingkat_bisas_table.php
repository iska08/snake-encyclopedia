<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tingkat_bisas', function (Blueprint $table) {
            $table->id();
            $table->enum('kategori', ['TIDAK BERBISA', 'BERBISA RENDAH', 'BERBISA TINGGI']);
            $table->enum('tipe_racun', ['Tanpa Racun', 'Neurotoksin', 'Hemotoksin', 'Sitotoksin/Miotoksin', 'Mixed'])->nullable();
            $table->longText('deskripsi_efek')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tingkat_bisas');
    }
};
