<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat_rescues', function (Blueprint $table) {
            $table->id();
            $table->string('nama_alat', 100);
            $table->longText('fungsi');
            $table->longText('spesifikasi_keamanan')->nullable();
            $table->longText('rekomendasi_penggunaan')->nullable();
            $table->string('gambar_alat', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_rescues');
    }
};
