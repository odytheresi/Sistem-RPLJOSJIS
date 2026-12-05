<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('keluhan', function (Blueprint $table) {
            if (! Schema::hasColumn('keluhan', 'balasan')) {
                $table->text('balasan')->nullable()->after('isi_keluhan');
            }
            if (! Schema::hasColumn('keluhan', 'dibalas_at')) {
                $table->timestamp('dibalas_at')->nullable()->after('balasan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('keluhan', function (Blueprint $table) {
            $table->dropColumn(['balasan', 'dibalas_at']);
        });
    }
};