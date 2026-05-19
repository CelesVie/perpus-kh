@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Daftar Siswa</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola data keanggotaan perpustakaan sekolah</p>
    </div>
    <a href="/siswa/create" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg shadow-md hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-0.5 transition duration-300 font-semibold text-sm">
        + Tambah Siswa
    </a>
</div>

<div class="w-full bg-white rounded-xl shadow-sm overflow-x-auto border border-gray-100">
    <table class="w-full text-left border-collapse min-w-[600px]">
        <thead>
            <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider border-b border-gray-200">
                <th class="p-4 w-20 text-center">No</th>
                <th class="p-4">Nama Lengkap</th>
                <th class="p-4">Kelas</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-700 text-sm">
            @forelse($siswas as $index => $s)
            <tr class="border-b border-gray-50 hover:bg-indigo-50/50 transition duration-200">
                <td class="p-4 text-center text-gray-400 font-medium">{{ $index + 1 }}</td>
                <td class="p-4 font-semibold text-gray-900">{{ $s->nama }}</td>
                <td class="p-4">
                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-md text-xs font-bold">Kelas {{ $s->kelas }}</span>
                </td>
                <td class="p-4 flex justify-center gap-2">
                    <a href="/siswa/{{ $s->id }}/edit" class="bg-amber-400 text-white px-3 py-1.5 rounded-lg hover:bg-amber-500 hover:scale-105 transition duration-300 text-xs font-semibold shadow-sm">Edit</a>

                    <form action="/siswa/{{ $s->id }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Kamu yakin mau menghapus siswa ini?')" class="bg-red-500 text-white px-3 py-1.5 rounded-lg hover:bg-red-600 hover:scale-105 transition duration-300 text-xs font-semibold shadow-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-8 text-center text-gray-400 italic">Belum ada data siswa. Klik tombol Tambah Siswa di atas!</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection