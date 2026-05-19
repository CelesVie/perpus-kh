<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\Siswa;

class PerpustakaanSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Input Data Buku Secara Massal
        $books = [
            ['judul' => 'Laskar Pelangi', 'pengarang' => 'Andrea Hirata', 'tahun' => 2005],
            ['judul' => 'Bumi', 'pengarang' => 'Tere Liye', 'tahun' => 2014],
            ['judul' => 'Sang Pemimpi', 'pengarang' => 'Andrea Hirata', 'tahun' => 2006],
            ['judul' => 'Negeri 5 Menara', 'pengarang' => 'A. Fuadi', 'tahun' => 2009],
            ['judul' => 'Perahu Kertas', 'pengarang' => 'Dee Lestari', 'tahun' => 2009],
            ['judul' => 'Pulang', 'pengarang' => 'Tere Liye', 'tahun' => 2015],
            ['judul' => 'Laut Bercerita', 'pengarang' => 'Leila S. Chudori', 'tahun' => 2017],
            ['judul' => 'Dikta & Hukum', 'pengarang' => 'Dhia\'an Farah', 'tahun' => 2021],
            ['judul' => 'Filosofi Teras', 'pengarang' => 'Henry Manampiring', 'tahun' => 2018],
            ['judul' => 'Atomic Habits', 'pengarang' => 'James Clear', 'tahun' => 2019],
            ['judul' => 'Malioboro At Midnight', 'pengarang' => 'Skysphire', 'tahun' => 2023],
            ['judul' => 'Sebuah Seni untuk Bersikap Bodo Amat', 'pengarang' => 'Mark Manson', 'tahun' => 2016],
            ['judul' => 'Cantik Itu Luka', 'pengarang' => 'Eka Kurniawan', 'tahun' => 2002],
            ['judul' => 'Ronggeng Dukuh Paruk', 'pengarang' => 'Ahmad Tohari', 'tahun' => 1982],
            ['judul' => 'Gadis Kretek', 'pengarang' => 'Ratih Kumala', 'tahun' => 2012],
            ['judul' => 'Orang-Orang Biasa', 'pengarang' => 'Andrea Hirata', 'tahun' => 2019],
            ['judul' => 'Ancika: Dia yang Bersamaku Tahun 1995', 'pengarang' => 'Pidi Baiq', 'tahun' => 2021],
            ['judul' => 'Hujan', 'pengarang' => 'Tere Liye', 'tahun' => 2016],
            ['judul' => 'Selamat Tinggal', 'pengarang' => 'Tere Liye', 'tahun' => 2020],
            ['judul' => 'Sagaras', 'pengarang' => 'Tere Liye', 'tahun' => 2022],
        ];

        foreach ($books as $book) {
            Buku::create($book);
        }

        // 2. Input Data Siswa Secara Massal
        $students = [
            ['nama' => 'Andi Wijaya', 'kelas' => '7'],
            ['nama' => 'Citra Lestari', 'kelas' => '7'],
            ['nama' => 'Budi Santoso', 'kelas' => '7'],
            ['nama' => 'Dewa Saputra', 'kelas' => '8'],
            ['nama' => 'Eka Rahmawati', 'kelas' => '8'],
            ['nama' => 'Fajar Hidayat', 'kelas' => '8'],
            ['nama' => 'Gita Permata', 'kelas' => '9'],
            ['nama' => 'Hendra Kusuma', 'kelas' => '9'],
            ['nama' => 'Indah Sari', 'kelas' => '9'],
            ['nama' => 'Joko Susilo', 'kelas' => '9'],
        ];

        foreach ($students as $student) {
            Siswa::create($student);
        }
    }
}
