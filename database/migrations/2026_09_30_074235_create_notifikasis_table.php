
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
            $table->unsignedInteger('user_id');
            $table->string('jenis', 50);
            $table->string('judul');
            $table->text('isi');
            $table->boolean('status_baca')->default(false);
            $table->timestamp('waktu')->useCurrent();
            $table->foreign('user_id')
                ->references('user_id')
                ->on('pengemudi')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
