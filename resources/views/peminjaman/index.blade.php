@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Riwayat Peminjaman</h1>
    <a href="/peminjaman/create" class="bg-emerald-500 text-white px-5 py-2.5 rounded-lg shadow-md hover:bg-emerald-600 hover:shadow-lg hover:-translate-y-1 transition duration-300">
        + Catat Peminjaman
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($data as $d)
    <div class="bg-white rounded-xl shadow-sm hover:shadow-xl border border-gray-100 p-6 transition duration-300 transform hover:-translate-y-2">
        <div class="flex items-start justify-between border-b border-gray-100 pb-4 mb-4">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-widest font-semibold">Peminjam</p>
                <h3 class="text-xl font-bold text-gray-800">{{ $d->siswa->nama }}</h3>
                <p class="text-sm text-indigo-600 font-medium mt-1">Kelas {{ $d->siswa->kelas }}</p>
            </div>
            <div class="bg-indigo-100 p-2 rounded-lg text-indigo-600">
                📚
            </div>
        </div>

        <div class="mb-4">
            <p class="text-xs text-gray-400 uppercase font-semibold">Buku Dipinjam</p>
            <p class="text-md text-gray-700 font-semibold truncate" title="{{ $d->buku->judul }}">{{ $d->buku->judul }}</p>
        </div>

        <div class="flex justify-between items-center text-sm">
            <div class="bg-gray-50 px-3 py-1 rounded border border-gray-200">
                <p class="text-gray-400 text-xs">Tgl Pinjam</p>
                <p class="font-medium text-gray-700">{{ $d->tanggal_pinjam }}</p>
            </div>
            <div class="bg-emerald-50 px-3 py-1 rounded border border-emerald-100">
                <p class="text-emerald-500 text-xs">Tgl Kembali</p>
                <p class="font-medium text-emerald-700">{{ $d->tanggal_kembali ?? 'Belum Kembali' }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection