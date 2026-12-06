<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulars', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('taksonomi_id');
            $table->unsignedBigInteger('tingkat_bisa_id');
            $table->unsignedBigInteger('reproduksi_id');
            $table->unsignedBigInteger('author_id');
            $table->string('nama_lokal', 100);
            $table->string('nama_ilmiah', 100)->unique();
            $table->string('slug')->unique();
            $table->string('nama_inggris', 100)->nullable();
            $table->enum('status_konservasi', ['LC', 'NT', 'VU', 'EN', 'CR', 'EW', 'EX'])->nullable();
            $table->longText('deskripsi_umum')->nullable();
            $table->longText('deskripsi_umum_en')->nullable();
            $table->timestamps();

            $table->foreign('taksonomi_id')->references('id')->on('taksonomis')->onDelete('cascade');
            $table->foreign('tingkat_bisa_id')->references('id')->on('tingkat_bisas')->onDelete('cascade');
            $table->foreign('reproduksi_id')->references('id')->on('cara_berkembang_biaks')->onDelete('cascade');
            $table->foreign('author_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulars');
    }
};
