<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengemudi', function (Blueprint $table) {
        $table->id('id_pengemudi');                         // bigint unsigned, PK, auto_increment
        $table->unsignedBigInteger('id_user');              // NOT NULL, ada index (MUL)
        $table->string('nama_pengemudi', 100);              // NOT NULL
        $table->string('no_hp', 20)->nullable();
        $table->string('no_sim', 30)->nullable();
        $table->timestamps();                               // created_at & updated_at nullable
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengemudi');
    }
};