@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Daftar Buku</h1>
    <a href="/buku/create" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg shadow-md hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-1 transition duration-300">
        + Tambah Buku
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100 text-gray-600 text-sm uppercase tracking-wider border-b border-gray-200">
                <th class="p-4">No</th>
                <th class="p-4">Judul</th>
                <th class="p-4">Pengarang</th>
                <th class="p-4">Tahun</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-700">
            @foreach($bukus as $index => $b)
            <tr class="border-b border-gray-50 hover:bg-indigo-50 transition duration-200">
                <td class="p-4">{{ $index + 1 }}</td>
                <td class="p-4 font-semibold text-gray-900">{{ $b->judul }}</td>
                <td class="p-4">{{ $b->pengarang }}</td>
                <td class="p-4">
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs">{{ $b->tahun }}</span>
                </td>
                <td class="p-4 flex justify-center gap-2">
                    <a href="/buku/{{ $b->id }}/edit" class="bg-amber-400 text-white px-3 py-1.5 rounded hover:bg-amber-500 hover:scale-105 transition duration-300 text-sm">Edit</a>
                    <form action="/buku/{{ $b->id }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin hapus buku ini?')" class="bg-red-500 text-white px-3 py-1.5 rounded hover:bg-red-600 hover:scale-105 transition duration-300 text-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection