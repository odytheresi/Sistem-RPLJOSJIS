
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notif');
            $table->unsignedInteger('id_user');
            $table->string('jenis', 50);
            $table->string('judul');
            $table->text('isi');
            $table->boolean('status_baca')->default(false);
            $table->timestamp('waktu')->useCurrent();
            $table->foreign('id_user')
                ->references('id_user')
                ->on('pengemudi')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
