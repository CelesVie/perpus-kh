<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = ['nama', 'kelas']; // [cite: 245]

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class); // [cite: 74]
    }
}
