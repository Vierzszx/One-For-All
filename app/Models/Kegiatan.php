<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Validator;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    protected $primaryKey = 'id_kegiatan';

    protected function casts(): array
    {
        return [
            'tanggal_pelaksanaan' => 'datetime',
            'batas_pendaftaran' => 'datetime',
            'waktu_terbit_pertama' => 'datetime',
            'biaya_pendaftaran' => 'integer',
        ];
    }

    public function lembaga(): BelongsTo
    {
        return $this->belongsTo(Lembaga::class, 'id_lembaga', 'id_lembaga');
    }

    public function logAkses(): HasMany
    {
        return $this->hasMany(LogAksesPendaftaran::class, 'id_kegiatan', 'id_kegiatan');
    }

    public function favorit(): HasMany
    {
        return $this->hasMany(Favorit::class, 'id_kegiatan', 'id_kegiatan');
    }

    /** Pendaftaran Open selama waktu server tidak melewati tenggat (SKF-BR-06). */
    public function pendaftaranTerbuka(): bool
    {
        return $this->batas_pendaftaran !== null && now()->lte($this->batas_pendaftaran);
    }

    /** Kegiatan Terbit yang belum melewati waktu pelaksanaan. */
    public function scopeAktif($query)
    {
        return $query->where('status_publikasi', 'Terbit')
            ->where('tanggal_pelaksanaan', '>=', now());
    }

    /** Kegiatan Terbit yang sudah melewati waktu pelaksanaan. */
    public function scopeSelesai($query)
    {
        return $query->where('status_publikasi', 'Terbit')
            ->where('tanggal_pelaksanaan', '<', now());
    }

    /**
     * Validasi data tersimpan sebelum diterbitkan. Aturannya sama dengan
     * form simpan (SKF-BR-03). Mengembalikan daftar pesan galat per kolom.
     */
    public function galatSebelumTerbit(): array
    {
        $validator = Validator::make(
            [
                'judul' => $this->judul,
                'kategori' => $this->kategori,
                'deskripsi' => $this->deskripsi,
                'lokasi' => $this->lokasi,
                'poster' => $this->poster,
                'tautan_pendaftaran' => $this->tautan_pendaftaran,
                'tanggal_pelaksanaan' => $this->tanggal_pelaksanaan?->toDateTimeString(),
                'batas_pendaftaran' => $this->batas_pendaftaran?->toDateTimeString(),
                'biaya_pendaftaran' => $this->biaya_pendaftaran,
            ],
            [
                'judul' => ['required', 'string'],
                'kategori' => ['required', 'string'],
                'deskripsi' => ['required', 'string'],
                'lokasi' => ['required', 'string'],
                'poster' => ['required', 'string'],
                'tautan_pendaftaran' => ['required', 'url:http,https'],
                'tanggal_pelaksanaan' => ['required', 'date'],
                'batas_pendaftaran' => ['required', 'date', 'before:tanggal_pelaksanaan'],
                'biaya_pendaftaran' => ['nullable', 'integer', 'min:0'],
            ],
            \App\Http\Requests\KegiatanRequest::pesan(),
            \App\Http\Requests\KegiatanRequest::namaAtribut(),
        );

        return $validator->errors()->messages();
    }
}
