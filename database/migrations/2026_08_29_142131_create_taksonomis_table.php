<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taksonomis', function (Blueprint $table) {
            $table->id();
            $table->string('kerajaan', 50)->default('Animalia');
            $table->string('filum', 50)->default('Chordata');
            $table->string('kelas', 50)->default('Reptilia');
            $table->string('ordo', 50)->default('Squamata');
            $table->string('subordo', 50)->default('Serpentes');
            $table->string('famili', 50);
            $table->string('subfamili', 50)->nullable();
            $table->string('genus', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taksonomis');
    }
};
