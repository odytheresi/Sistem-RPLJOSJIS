<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notifikasi')) {
            Schema::create('notifikasi', function (Blueprint $table) {
                $table->id('id_notif');
                $table->unsignedBigInteger('id_user');
                $table->string('jenis', 30);
                $table->string('judul', 100);
                $table->text('isi');
                $table->boolean('status_baca')->default(false);
                $table->timestamp('waktu')->useCurrent();

                $table->index(['id_user', 'status_baca']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};