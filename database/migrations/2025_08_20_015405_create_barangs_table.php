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
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->string('kode_inventaris')->unique();

            // Foreign key
            $table->unsignedBigInteger('kategori_id');
            $table->unsignedBigInteger('ruangan_id');

            $table->integer('tahun_pengadaan');
            $table->string('sumber_dana');
            $table->string('kondisi');
            $table->timestamps();

            // Tambahkan relasi FK
            $table->foreign('kategori_id')
                  ->references('id')->on('kategori')
                  ->onDelete('cascade');

            $table->foreign('ruangan_id')
                  ->references('id')->on('ruangan')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
