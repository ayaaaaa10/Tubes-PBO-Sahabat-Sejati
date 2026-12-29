<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_jadwals', function (Blueprint $table) {
            $table->id('id_permintaan');
            $table->foreignId('id_dokter')
                ->constrained('dokters', 'id_dokter')
                ->cascadeOnDelete();
            $table->string('jadwal_lama');
            $table->string('jadwal_baru');
            $table->text('alasan')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_jadwals');
    }
};
