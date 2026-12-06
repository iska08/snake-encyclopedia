<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ular_id');
            $table->string('url_gambar', 255);
            $table->string('caption', 255)->nullable();
            $table->string('caption_en', 255)->nullable();
            $table->string('fotografer', 100)->nullable();
            $table->boolean('is_thumbnail')->default(false);

            $table->foreign('ular_id')->references('id')->on('ulars')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeris');
    }
};
