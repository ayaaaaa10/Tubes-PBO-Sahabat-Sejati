<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hewans', function (Blueprint $table) {
            $table->id('id_hewan');
            $table->foreignId('id_pemilik')
                ->constrained('pemiliks', 'id_pemilik')
                ->cascadeOnDelete();
            $table->string('nama_hewan');
            $table->string('jenis_hewan');
            $table->string('ras');
            $table->integer('umur');
            $table->enum('jenis_kelamin', ['Jantan', 'Betina']);
            $table->decimal('berat_badan', 5, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hewans');
    }
};
