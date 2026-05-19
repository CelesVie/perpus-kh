<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        return view('siswa.index', ['siswas' => Siswa::all()]);
    } // [cite: 234, 235]
    public function create()
    {
        return view('siswa.create');
    } // [cite: 235, 236]
    public function store(Request $request)
    {
        Siswa::create($request->all());
        return redirect('/siswa');
    } // [cite: 236, 237]
    public function edit($id)
    {
        return view('siswa.edit', ['siswa' => Siswa::find($id)]);
    } // [cite: 237, 238]
    public function update(Request $request, $id)
    {
        Siswa::find($id)->update($request->all());
        return redirect('/siswa');
    } // [cite: 238, 239]
    public function destroy($id)
    {
        Siswa::find($id)->delete();
        return redirect('/siswa');
    } // [cite: 239, 240]
}
