<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Database lama memakai user_id, database baru sudah id_user.
        //    Rename hanya kalau kolom lamanya benar-benar ada.
        if (Schema::hasColumn('pengemudi', 'user_id') && ! Schema::hasColumn('pengemudi', 'id_user')) {
            Schema::table('pengemudi', function (Blueprint $table) {
                $table->renameColumn('user_id', 'id_user');
            });
        }

        // 2. Tambah kolom profil yang belum ada.
        if (! Schema::hasColumn('pengemudi', 'nama_pengemudi')) {
            Schema::table('pengemudi', function (Blueprint $table) {
                $table->string('nama_pengemudi', 100)->default('')->after('id_user');
            });
        }

        if (! Schema::hasColumn('pengemudi', 'no_hp')) {
            Schema::table('pengemudi', function (Blueprint $table) {
                $table->string('no_hp', 20)->nullable()->after('nama_pengemudi');
            });
        }

        if (! Schema::hasColumn('pengemudi', 'no_sim')) {
            Schema::table('pengemudi', function (Blueprint $table) {
                $table->string('no_sim', 30)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pengemudi', 'nama_pengemudi')) {
            Schema::table('pengemudi', function (Blueprint $table) {
                $table->dropColumn('nama_pengemudi');
            });
        }

        if (Schema::hasColumn('pengemudi', 'no_hp')) {
            Schema::table('pengemudi', function (Blueprint $table) {
                $table->dropColumn('no_hp');
            });
        }

        if (Schema::hasColumn('pengemudi', 'id_user') && ! Schema::hasColumn('pengemudi', 'user_id')) {
            Schema::table('pengemudi', function (Blueprint $table) {
                $table->renameColumn('id_user', 'user_id');
            });
        }
    }
};
