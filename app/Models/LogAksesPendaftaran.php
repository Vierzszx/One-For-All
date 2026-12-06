<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Log audit: hanya ditambah dan dibaca (SKF-NF-08). Tidak ada operasi ubah/hapus.
 */
class LogAksesPendaftaran extends Model
{
    protected $table = 'log_akses_pendaftaran';
    protected $primaryKey = 'id_log';
    public $timestamps = false;

    protected $fillable = ['id_pengguna', 'id_kegiatan', 'waktu_akses'];

    protected function casts(): array
    {
        return ['waktu_akses' => 'datetime'];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan', 'id_kegiatan');
    }
}
