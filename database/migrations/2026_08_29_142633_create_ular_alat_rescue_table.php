<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ular_alat_rescues', function (Blueprint $table) {
            $table->unsignedBigInteger('ular_id');
            $table->unsignedBigInteger('alat_id');

            $table->primary(['ular_id', 'alat_id']);

            $table->foreign('ular_id')->references('id')->on('ulars')->onDelete('cascade');
            $table->foreign('alat_id')->references('id')->on('alat_rescues')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ular_alat_rescues');
    }
};
