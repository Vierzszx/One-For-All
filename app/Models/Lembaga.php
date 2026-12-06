<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lembaga extends Model
{
    protected $table = 'lembaga';
    protected $primaryKey = 'id_lembaga';

    public function kegiatan(): HasMany
    {
        return $this->hasMany(Kegiatan::class, 'id_lembaga', 'id_lembaga');
    }
}
