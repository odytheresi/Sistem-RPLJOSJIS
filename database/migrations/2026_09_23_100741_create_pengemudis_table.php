<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengemudi', function (Blueprint $table) {
           $table->id('id_pengemudi');
            $table->unsignedBigInteger('id_user');
            $table->string('no_sim', 30);
            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengemudi');
    }
};