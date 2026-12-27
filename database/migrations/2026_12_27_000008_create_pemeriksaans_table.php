<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id('id_pemeriksaan');
            $table->foreignId('id_antrean')
                ->unique()
                ->constrained('antreans', 'id_antrean')
                ->cascadeOnDelete();
            $table->foreignId('id_hewan')
                ->constrained('hewans', 'id_hewan')
                ->cascadeOnDelete();
            $table->foreignId('id_dokter')
                ->constrained('dokters', 'id_dokter')
                ->restrictOnDelete();
            $table->text('keluhan');
            $table->text('diagnosa');
            $table->text('tindakan_medis');
            $table->text('catatan_obat')->nullable();
            $table->date('tanggal_periksa');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
