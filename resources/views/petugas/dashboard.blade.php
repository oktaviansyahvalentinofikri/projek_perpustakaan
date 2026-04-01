<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Petugas | Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    <!-- SIDEBAR PUTIH -->
    <aside class="w-64 bg-white text-gray-800 p-6 hidden md:block shadow-lg">
        <h2 class="text-2xl font-bold mb-8 text-blue-600">Perpustakaan</h2>

        <nav class="space-y-3 text-sm font-medium">

            <a href="#" class="block hover:bg-blue-100 p-2 rounded transition">
                Dashboard
            </a>

            <a href="#" class="block hover:bg-blue-100 p-2 rounded transition">
                Data Buku
            </a>

            <a href="#" class="block hover:bg-blue-100 p-2 rounded transition">
                Peminjaman
            </a>

            <a href="#" class="block hover:bg-blue-100 p-2 rounded transition">
                Anggota
            </a>

            <a href="#" class="block hover:bg-blue-100 p-2 rounded transition">
                Laporan
            </a>

            <hr class="my-6">

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left block hover:bg-red-100 text-red-600 p-2 rounded transition">
                    Logout
                </button>
            </form>

        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6">

        <!-- NAVBAR ATAS -->
        <div class="bg-white shadow rounded-lg p-4 mb-6 flex justify-between items-center">
            <h1 class="text-xl font-semibold">Dashboard Petugas</h1>
            <span class="text-gray-600 text-sm">Halo, Petugas</span>
        </div>

        <!-- STAT CARD -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
                <h3 class="text-gray-500 text-sm">Total Buku</h3>
                <p class="text-3xl font-bold text-blue-600 mt-2">1,245</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
                <h3 class="text-gray-500 text-sm">Dipinjam</h3>
                <p class="text-3xl font-bold text-yellow-500 mt-2">87</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
                <h3 class="text-gray-500 text-sm">Anggota</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">342</p>
            </div>

        </div>

        <!-- TABEL BUKU -->
        <div class="bg-white shadow rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">Data Buku Terbaru</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="p-3">Judul</th>
                            <th class="p-3">Penulis</th>
                            <th class="p-3">Tahun</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">Belajar Laravel</td>
                            <td class="p-3">Andi Wijaya</td>
                            <td class="p-3">2023</td>
                            <td class="p-3 text-green-600 font-semibold">Tersedia</td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">Dasar UI/UX</td>
                            <td class="p-3">Dewi Lestari</td>
                            <td class="p-3">2022</td>
                            <td class="p-3 text-red-600 font-semibold">Dipinjam</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="p-3">Algoritma</td>
                            <td class="p-3">Rizky Pratama</td>
                            <td class="p-3">2021</td>
                            <td class="p-3 text-green-600 font-semibold">Tersedia</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

    </main>

</div>

</body>
</html>
