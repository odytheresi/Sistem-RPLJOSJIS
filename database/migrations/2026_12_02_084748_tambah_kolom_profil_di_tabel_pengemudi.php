<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ganti nama kolom dulu (dipisah supaya urutannya pasti)
        Schema::table('pengemudi', function (Blueprint $table) {
            $table->renameColumn('user_id', 'id_user');
        });

        // 2. Baru tambah kolom profil
        Schema::table('pengemudi', function (Blueprint $table) {
            $table->string('nama_pengemudi', 100)->default('')->after('id_user');
            $table->string('no_hp', 20)->nullable()->after('nama_pengemudi');
            $table->string('no_sim', 30)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pengemudi', function (Blueprint $table) {
            $table->dropColumn(['nama_pengemudi', 'no_hp']);
        });

        Schema::table('pengemudi', function (Blueprint $table) {
            $table->renameColumn('id_user', 'user_id');
        });
    }
};