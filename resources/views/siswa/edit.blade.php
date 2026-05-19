@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">✏️ Edit Data Siswa</h1>
        <p class="text-gray-500 text-xs mt-1">Perbarui informasi untuk siswa bernama <span class="font-semibold text-indigo-600">{{ $siswa->nama }}</span></p>
    </div>

    <form action="/siswa/{{ $siswa->id }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ $siswa->nama }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
            <select name="kelas" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200 bg-white">
                <option value="7" @selected($siswa->kelas == '7')>Kelas 7</option>
                <option value="8" @selected($siswa->kelas == '8')>Kelas 8</option>
                <option value="9" @selected($siswa->kelas == '9')>Kelas 9</option>
            </select>
        </div>

        <div class="flex gap-3 pt-4">
            <a href="/siswa" class="w-1/3 text-center bg-gray-100 text-gray-700 py-2.5 rounded-lg hover:bg-gray-200 transition duration-300 text-sm font-semibold flex items-center justify-center">Batal</a>
            <button type="submit" class="w-2/3 bg-amber-500 text-white py-2.5 rounded-lg font-semibold hover:bg-amber-600 hover:shadow-lg hover:-translate-y-0.5 transition duration-300 text-sm">Update Data</button>
        </div>
    </form>
</div>
@endsection