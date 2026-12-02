
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id('id_pengaduan');
            $table->unsignedInteger('id_user');
            $table->enum('jenis', [
                'keluhan',
                'pertanyaan',
                'bantuan',
                'lainnya'
            ]);

            $table->string('subjek', 150);
            $table->text('isi_pengaduan');
            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai',
                'ditolak'
            ])->default('menunggu');

            $table->text('tanggapan')->nullable();
            $table->timestamp('waktu_kirim')->useCurrent();
            $table->timestamp('waktu_update')->nullable();
            $table->foreign('id_user')
                ->references('id_user')
                ->on('pengemudi')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
