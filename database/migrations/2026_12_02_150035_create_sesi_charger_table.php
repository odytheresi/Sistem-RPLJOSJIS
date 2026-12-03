<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void
    {
         if (! Schema::hasTable('sesi_charger')) {
            Schema::create('sesi_charger', function (Blueprint $table) {
                $table->id('id_sesi');
                $table->unsignedBigInteger('id_user');
                $table->unsignedBigInteger('id_charger');
                $table->unsignedBigInteger('id_kendaraan');
                $table->unsignedBigInteger('id_tarif')->nullable();
                $table->timestamp('wkt_mulai')->nullable();
                $table->timestamp('wkt_selesai')->nullable();
                $table->decimal('energi_pakai', 8, 2)->default(0);   // kWh
                $table->unsignedInteger('durasi')->default(0);       // menit
                $table->decimal('total_bayar', 12, 2)->default(0);
                $table->enum('status', ['menunggu', 'berlangsung', 'selesai', 'dibatalkan'])
                      ->default('menunggu');

                $table->index('id_user');
                $table->index('id_tarif');
                $table->foreign('id_charger')->references('id_charger')->on('charger');
                $table->foreign('id_kendaraan')->references('id_kendaraan')->on('kendaraan');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_charger');
    }
};