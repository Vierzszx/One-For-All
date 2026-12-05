<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorit_kegiatan', function (Blueprint $table) {
            $table->id('id_favorit');
            $table->foreignId('id_pengguna')
                ->constrained('pengguna', 'id_pengguna')
                ->cascadeOnDelete();
            $table->foreignId('id_kegiatan')
                ->constrained('kegiatan', 'id_kegiatan')
                ->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['id_pengguna', 'id_kegiatan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorit_kegiatan');
    }
};
