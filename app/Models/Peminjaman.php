<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $fillable = ['buku_id', 'siswa_id', 'tanggal_pinjam', 'tanggal_kembali']; // [cite: 192]

    public function buku()
    {
        return $this->belongsTo(Buku::class); // [cite: 76]
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class); // [cite: 76]
    }
}
