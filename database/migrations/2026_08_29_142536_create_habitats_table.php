<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habitats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ular_id')->unique();
            $table->string('tipe_habitat', 150)->nullable();
            $table->longText('wilayah_penyebaran');
            $table->string('ketinggian_mdpl', 50)->nullable();
            $table->enum('aktivitas', ['Diurnal', 'Nokturnal', 'Krepuskular'])->nullable();
            $table->longText('makanan_utama')->nullable();

            $table->foreign('ular_id')->references('id')->on('ulars')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habitats');
    }
};
