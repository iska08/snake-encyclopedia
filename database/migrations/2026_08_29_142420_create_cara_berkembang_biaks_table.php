<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cara_berkembang_biaks', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe_reproduksi', ['Ovipar', 'Vivipar', 'Ovovivipar']);
            $table->longText('deskripsi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cara_berkembang_biaks');
    }
};
