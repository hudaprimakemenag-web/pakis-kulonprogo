<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pondok_pesantrens', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pondok');
            $table->string('nspp');
            $table->string('pimpinan');
            $table->year('tahun_berdiri');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pondok_pesantrens');
    }
};
