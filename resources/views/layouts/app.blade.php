<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Keren</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <nav class="bg-indigo-600 shadow-lg">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="/buku" class="text-white font-bold text-2xl tracking-wide flex items-center gap-2">
                    💦 Perpus<span class="text-indigo-200">Khalid</span>
                </a>
                <div class="space-x-4">
                    <a href="/buku" class="text-indigo-100 hover:text-white transition duration-300">Buku</a>
                    <a href="/siswa" class="text-indigo-100 hover:text-white transition duration-300">Siswa</a>
                    <a href="/peminjaman" class="bg-white text-indigo-600 px-4 py-2 rounded-lg font-semibold shadow hover:bg-indigo-50 hover:scale-105 transition duration-300">Transaksi</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>

</body>

</html>