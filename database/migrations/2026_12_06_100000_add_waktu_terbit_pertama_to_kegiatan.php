<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->dateTime('waktu_terbit_pertama')->nullable();
            $table->index(['status_publikasi', 'tanggal_pelaksanaan'], 'kegiatan_publikasi_mulai_idx');
        });
    }

    public function down(): void
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->dropIndex('kegiatan_publikasi_mulai_idx');
            $table->dropColumn('waktu_terbit_pertama');
        });
    }
};
