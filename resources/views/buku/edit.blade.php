@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Edit Buku: {{ $buku->judul }}</h1>

    <form action="/buku/{{ $buku->id }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT') <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
            <input type="text" name="judul" value="{{ $buku->judul }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pengarang</label>
            <input type="text" name="pengarang" value="{{ $buku->pengarang }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit</label>
            <input type="number" name="tahun" value="{{ $buku->tahun }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200">
        </div>

        <div class="flex gap-3 pt-4">
            <a href="/buku" class="w-1/3 text-center bg-gray-200 text-gray-700 py-2.5 rounded-lg hover:bg-gray-300 transition duration-300">Batal</a>
            <button type="submit" class="w-2/3 bg-amber-500 text-white py-2.5 rounded-lg font-semibold hover:bg-amber-600 hover:shadow-lg hover:-translate-y-0.5 transition duration-300">Update Buku</button>
        </div>
    </form>
</div>
@endsection