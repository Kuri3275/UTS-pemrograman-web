<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ruangan', 100);
            $table->string('lokasi', 150);
            $table->integer('kapasitas');
            $table->enum('tipe_ruangan', ['kelas', 'lab', 'meeting']);
            $table->enum('status', ['tersedia', 'dipakai', 'perawatan']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
