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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            // relasi: satu kamera punya banyak transaksi; kamera yang sudah punya transaksi tidak bisa dihapus
            $table->foreignId('camera_id')->constrained()->restrictOnDelete();
            $table->string('tipe'); // Jual = toko menjual (stok berkurang), Beli = toko membeli (stok bertambah)
            $table->string('nama_pelanggan');
            $table->unsignedInteger('jumlah');
            $table->bigInteger('harga_satuan');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
