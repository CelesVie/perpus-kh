<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = Peminjaman::with('buku', 'siswa')->get(); // [cite: 183]
        return view('peminjaman.index', compact('data'));
    }
    public function create()
    {
        return view('peminjaman.create', ['bukus' => Buku::all(), 'siswas' => Siswa::all()]); // [cite: 185]
    }
    public function store(Request $request)
    {
        Peminjaman::create($request->all());
        return redirect('/peminjaman'); // [cite: 187]
    }
    // (Opsional: Tambahkan Edit/Delete jika kamu butuh ke depannya)
}
