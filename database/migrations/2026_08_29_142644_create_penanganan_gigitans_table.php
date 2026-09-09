<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penanganan_gigitans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tingkat_bisa_id');
            $table->longText('langkah_pertolongan_pertama');
            $table->longText('tindakan_terlarang');
            $table->longText('gejala_klinis')->nullable();
            $table->longText('penanganan_medis_lanjutan')->nullable();

            $table->foreign('tingkat_bisa_id')->references('id')->on('tingkat_bisas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penanganan_gigitans');
    }
};
