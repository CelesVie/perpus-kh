@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Form Peminjaman Buku</h1>

    <form action="/peminjaman" method="POST" class="space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Buku</label>
            <select name="buku_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition duration-200 bg-white">
                <option value="" disabled selected>-- Pilih Buku Tersedia --</option>
                @foreach($bukus as $b)
                <option value="{{ $b->id }}">{{ $b->judul }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Siswa</label>
            <select name="siswa_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition duration-200 bg-white">
                <option value="" disabled selected>-- Pilih Nama Siswa --</option>
                @foreach($siswas as $s)
                <option value="{{ $s->id }}">{{ $s->nama }} - Kelas {{ $s->kelas }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-4">
            <div class="w-1/2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition duration-200">
            </div>
            <div class="w-1/2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none transition duration-200">
            </div>
        </div>

        <div class="flex gap-3 pt-4">
            <a href="/peminjaman" class="w-1/3 text-center bg-gray-200 text-gray-700 py-2.5 rounded-lg hover:bg-gray-300 transition duration-300">Batal</a>
            <button type="submit" class="w-2/3 bg-emerald-500 text-white py-2.5 rounded-lg font-semibold hover:bg-emerald-600 hover:shadow-lg hover:-translate-y-1 transition duration-300">Catat Peminjaman</button>
        </div>
    </form>
</div>
@endsection