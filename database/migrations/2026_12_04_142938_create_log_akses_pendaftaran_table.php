<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('log_akses_pendaftaran', function (Blueprint $table) {
            $table->id('id_log');
            $table->unsignedBigInteger('id_pengguna');
            $table->unsignedBigInteger('id_kegiatan');
            $table->dateTime('waktu_akses');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna');

            $table->foreign('id_kegiatan')
                ->references('id_kegiatan')
                ->on('kegiatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_akses_pendaftaran');
    }
};
