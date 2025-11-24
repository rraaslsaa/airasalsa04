<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'kelas',
        'walikelas',
        'keterangan',
    ];

    // Relasi: 1 kelas → banyak siswa
    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }
}