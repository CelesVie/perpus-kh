<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        return view('buku.index', ['bukus' => Buku::all()]);
    } // [cite: 106]
    public function create()
    {
        return view('buku.create');
    } // [cite: 106]
    public function store(Request $request)
    {
        Buku::create($request->all());
        return redirect('/buku');
    } // [cite: 109]
    public function edit($id)
    {
        return view('buku.edit', ['buku' => Buku::find($id)]);
    } // [cite: 138]
    public function update(Request $request, $id)
    {
        Buku::find($id)->update($request->all());
        return redirect('/buku');
    } // [cite: 146]
    public function destroy($id)
    {
        Buku::find($id)->delete();
        return redirect('/buku');
    } // [cite: 149]
}
