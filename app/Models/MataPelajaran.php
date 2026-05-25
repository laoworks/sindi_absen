<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    // Tentukan nama tabel secara eksplisit
    protected $table = 'mata_pelajaran';

    protected $fillable = ['nama_mapel', 'kkm'];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }
}
