<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Ulasan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto py-10 px-6">

    <!-- HEADER -->
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        @if(auth()->user()->role === 'admin')
            Data Semua Ulasan
        @else
            Ulasan Saya
        @endif
    </h1>

    <!-- 🔍 SEARCH BAR -->
    <form method="GET" action="{{ route('reviews.index') }}" class="mb-6 flex gap-3">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari buku, user, atau komentar..."
               class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">

        <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded-xl hover:bg-indigo-700 transition">
            Cari
        </button>

        @if(request('search'))
            <a href="{{ route('reviews.index') }}"
               class="bg-gray-400 text-white px-6 py-2 rounded-xl hover:bg-gray-500 transition">
                Reset
            </a>
        @endif
    </form>

    <!-- NOTIFIKASI SUKSES -->
    @if(session('success'))
        <div id="alertSuccess"
             class="mb-6 px-6 py-4 rounded-xl bg-green-100 border border-green-300 text-green-800 shadow transition duration-500">
            {{ session('success') }}
        </div>

        <script>
            setTimeout(() => {
                const alert = document.getElementById('alertSuccess');
                if(alert){
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }
            }, 3000);
        </script>
    @endif

    <!-- BUTTON TAMBAH ULASAN (USER SAJA) -->
    @if(auth()->user()->role !== 'admin')
        <a href="{{ route('reviews.create') }}"
           class="mb-6 inline-block bg-indigo-600 text-white px-5 py-2 rounded-xl shadow hover:bg-indigo-700 transition">
            + Tambah Ulasan
        </a>
    @endif

    <!-- CARD TABLE -->
    <div class="bg-white rounded-2xl shadow border overflow-hidden">

        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Buku</th>

                    @if(auth()->user()->role === 'admin')
                        <th class="px-6 py-4">User</th>
                    @endif

                    <th class="px-6 py-4">Rating</th>
                    <th class="px-6 py-4">Komentar</th>

                    @if(auth()->user()->role === 'admin')
                        <th class="px-6 py-4">Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($reviews as $index => $review)
                <tr class="hover:bg-gray-50">
                    <!-- Nomor urut sesuai pagination -->
                    <td class="px-6 py-4">
                        {{ $reviews->firstItem() + $index }}
                    </td>

                    <td class="px-6 py-4 font-medium">
                        {{ $review->book->judul ?? '-' }}
                    </td>

                    @if(auth()->user()->role === 'admin')
                    <td class="px-6 py-4">
                        {{ $review->user->name ?? '-' }}
                    </td>
                    @endif

                    <td class="px-6 py-4 text-yellow-500">
                        ⭐ {{ $review->rating }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $review->comment }}
                    </td>

                    @if(auth()->user()->role === 'admin')
                    <td class="px-6 py-4">
                        <form action="{{ route('reviews.destroy',$review->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline font-medium">
                                Hapus
                            </button>
                        </form>
                    </td>
                    @endif

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500">
                        @if(request('search'))
                            Data tidak ditemukan.
                        @else
                            Belum ada ulasan.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $reviews->links() }}
    </div>

    <!-- BUTTON KEMBALI DASHBOARD -->
    <div class="mt-8">
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('dashboard.admin') }}"
               class="inline-flex items-center gap-2 
                      bg-gray-500 hover:bg-gray-600 
                      text-white px-6 py-2 
                      rounded-xl shadow 
                      transition duration-300">
                ← Kembali
            </a>
        @else
            <a href="{{ route('dashboard.user') }}"
               class="inline-flex items-center gap-2 
                      bg-gray-500 hover:bg-gray-600 
                      text-white px-6 py-2 
                      rounded-xl shadow 
                      transition duration-300">
                ← Kembali
            </a>
        @endif
    </div>

</div>

</body>
</html>