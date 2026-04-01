<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Ulasan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-3xl mx-auto py-12 px-6">

    <h1 class="text-3xl font-bold text-gray-800 mb-8">
        Tambah Ulasan Buku
    </h1>

    <div class="bg-white rounded-2xl shadow border p-8">

        <form action="{{ route('reviews.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- PILIH BUKU -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Pilih Buku
                </label>
                <select name="book_id"
                        class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none"
                        required>
                    <option value="">-- Pilih Buku --</option>

                    @foreach($books as $book)
                        <option value="{{ $book->id }}">
                            {{ $book->judul }} {{-- FIX DI SINI --}}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- RATING -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Rating
                </label>
                <select name="rating"
                        class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none"
                        required>
                    <option value="">-- Pilih Rating --</option>
                    <option value="1">1 ⭐</option>
                    <option value="2">2 ⭐⭐</option>
                    <option value="3">3 ⭐⭐⭐</option>
                    <option value="4">4 ⭐⭐⭐⭐</option>
                    <option value="5">5 ⭐⭐⭐⭐⭐</option>
                </select>
            </div>

            <!-- KOMENTAR -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">
                    Komentar
                </label>
                <textarea name="comment" rows="4"
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none"
                    required></textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-3 rounded-xl shadow hover:bg-indigo-700 transition font-semibold">
                    Simpan Ulasan
                </button>

                <a href="{{ route('reviews.index') }}"
                   class="bg-gray-200 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-300 transition font-semibold">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>
