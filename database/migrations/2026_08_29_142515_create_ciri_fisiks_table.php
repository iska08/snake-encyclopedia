<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ciri_fisiks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ular_id')->unique();
            $table->decimal('panjang_rata_rata_cm', 5, 2)->nullable();
            $table->decimal('panjang_maksimum_cm', 5, 2)->nullable();
            $table->string('warna_dominan', 100)->nullable();
            $table->string('warna_dominan_en', 100)->nullable();
            $table->string('pola_tubuh', 100)->nullable();
            $table->string('pola_tubuh_en', 100)->nullable();
            $table->string('bentuk_kepala', 50)->nullable();
            $table->string('bentuk_kepala_en', 50)->nullable();
            $table->enum('bentuk_pupil', ['Bulat', 'Vertikal', 'Horizontal'])->nullable();
            $table->longText('ciri_khas_lain')->nullable();
            $table->longText('ciri_khas_lain_en')->nullable();

            $table->foreign('ular_id')->references('id')->on('ulars')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ciri_fisiks');
    }
};
