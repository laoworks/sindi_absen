<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    // Tentukan nama tabel secara eksplisit
    protected $table = 'kelas';

    protected $fillable = ['nama_kelas', 'jurusan'];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }
}
