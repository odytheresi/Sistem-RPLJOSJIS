<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lewati kalau tabel sudah dibuat manual lewat SQL
        if (Schema::hasTable('kendaraan_konektor')) {
            return;
        }

        Schema::create('kendaraan_konektor', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kendaraan');
            $table->unsignedBigInteger('id_konektor');

            $table->primary(['id_kendaraan', 'id_konektor']);
            $table->index('id_konektor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan_konektor');
    }
};