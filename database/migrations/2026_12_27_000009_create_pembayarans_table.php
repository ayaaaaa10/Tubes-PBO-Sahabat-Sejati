<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_pemeriksaan')
                ->unique()
                ->constrained('pemeriksaans', 'id_pemeriksaan')
                ->cascadeOnDelete();
            $table->foreignId('id_kasir')
                ->constrained('kasirs', 'id_kasir')
                ->restrictOnDelete();
            $table->decimal('biaya_jasa', 12, 2);
            $table->decimal('biaya_obat', 12, 2)->default(0);
            $table->decimal('total_biaya', 12, 2);
            $table->enum('metode_bayar', ['Tunai', 'QRIS', 'Transfer', 'Debit']);
            $table->enum('status_bayar', ['belum_lunas', 'lunas'])->default('belum_lunas');
            $table->dateTime('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
