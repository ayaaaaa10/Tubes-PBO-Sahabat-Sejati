<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antreans', function (Blueprint $table) {
            $table->id('id_antrean');
            $table->foreignId('id_hewan')
                ->constrained('hewans', 'id_hewan')
                ->cascadeOnDelete();
            $table->foreignId('id_dokter')
                ->constrained('dokters', 'id_dokter')
                ->restrictOnDelete();
            $table->foreignId('id_resepsionis')
                ->nullable()
                ->constrained('resepsionis', 'id_resepsionis')
                ->nullOnDelete();
            $table->integer('nomor_antrean');
            $table->date('tanggal_kunjungan');
            $table->enum('status', ['menunggu', 'diperiksa', 'selesai'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antreans');
    }
};
