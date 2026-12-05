<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. sesi_charger.status: kode memakai menunggu/berlangsung/selesai/dibatalkan
        DB::statement("ALTER TABLE sesi_charger MODIFY status ENUM('proses','menunggu','berlangsung','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu'");
        DB::table('sesi_charger')->where('status', 'proses')->update(['status' => 'dibatalkan']);
        DB::statement("ALTER TABLE sesi_charger MODIFY status ENUM('menunggu','berlangsung','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu'");

        // 2. kendaraan.tahun boleh kosong (form pengemudi tidak mengisinya)
        DB::statement('ALTER TABLE kendaraan MODIFY tahun YEAR NULL');

        // 3. keluhan: form pengemudi memilih charger, tabel belum punya kolomnya
        if (! Schema::hasColumn('keluhan', 'id_charger')) {
            Schema::table('keluhan', function (Blueprint $table) {
                $table->unsignedBigInteger('id_charger')->nullable()->after('id_station');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('keluhan', 'id_charger')) {
            Schema::table('keluhan', function (Blueprint $table) {
                $table->dropColumn('id_charger');
            });
        }

        DB::table('sesi_charger')->whereIn('status', ['menunggu', 'berlangsung'])->update(['status' => 'dibatalkan']);
        DB::statement("ALTER TABLE sesi_charger MODIFY status ENUM('proses','selesai','dibatalkan') NOT NULL DEFAULT 'proses'");

        DB::table('kendaraan')->whereNull('tahun')->update(['tahun' => (int) date('Y')]);
        DB::statement('ALTER TABLE kendaraan MODIFY tahun YEAR NOT NULL');
    }
};