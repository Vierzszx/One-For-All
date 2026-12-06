<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    protected $authPasswordName = 'kata_sandi_hash';

    // Hash tidak boleh ikut ke browser, respons profil, atau log (SKF-NF-03).
    protected $hidden = ['kata_sandi_hash', 'remember_token'];

    public function lembaga(): BelongsTo
    {
        return $this->belongsTo(Lembaga::class, 'id_lembaga', 'id_lembaga');
    }

    public function favorit(): HasMany
    {
        return $this->hasMany(Favorit::class, 'id_pengguna', 'id_pengguna');
    }

    public function logAkses(): HasMany
    {
        return $this->hasMany(LogAksesPendaftaran::class, 'id_pengguna', 'id_pengguna');
    }
}
