<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        //Transaksi pembayaran per sesi
        if (! Schema::hasTable('transaksi')) {
            Schema::create('transaksi', function (Blueprint $table) {
                $table->id('id_transaksi');
                $table->unsignedBigInteger('id_sesi');
                $table->string('mtd_bayar', 30)->default('Belum dipilih');
                $table->decimal('jumlah', 12, 2)->default(0);
                $table->enum('status_byr', ['menunggu', 'berhasil', 'gagal'])->default('menunggu');
                $table->timestamp('wkt_byr')->nullable();

                $table->foreign('id_sesi')->references('id_sesi')->on('sesi_charger')
                      ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};