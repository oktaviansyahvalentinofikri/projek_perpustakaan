@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 py-10 px-4">
    <div class="max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="text-center mb-10">
            <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-amber-500 via-orange-600 to-yellow-500 rounded-3xl flex items-center justify-center shadow-2xl">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h1 class="text-5xl font-extrabold bg-gradient-to-r from-amber-600 via-orange-600 to-yellow-600 bg-clip-text text-transparent mb-3">
                Peminjaman Menunggu Persetujuan
            </h1>
            <p class="text-slate-600 text-lg">Kelola persetujuan peminjaman buku dari user</p>
        </div>

        {{-- ALERT --}}
        @if(session('success'))
            <div class="mb-6 bg-gradient-to-r from-green-400 to-emerald-500 text-white p-4 rounded-2xl shadow-lg flex items-center gap-3 max-w-2xl mx-auto animate-pulse">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- SEARCH BAR --}}
        <div class="max-w-2xl mx-auto mb-8">
            <form action="{{ route('admin.peminjaman.pending') }}" method="GET">
                <div class="relative">
                    <input type="text" 
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari berdasarkan nama user atau judul buku..."
                           class="w-full px-6 py-4 pl-14 rounded-2xl border-2 border-orange-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-300 outline-none text-lg shadow-lg">
                    <svg class="w-6 h-6 absolute left-5 top-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </form>
        </div>

        {{-- TABLE --}}
        @if($data->count() > 0)
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-amber-500 to-orange-500 text-white">
                            <tr>
                                <th class="px-6 py-4 text-left font-bold">User</th>
                                <th class="px-6 py-4 text-left font-bold">Buku</th>
                                <th class="px-6 py-4 text-left font-bold">Tanggal Peminjaman</th>
                                <th class="px-6 py-4 text-left font-bold">Tanggal Pengembalian</th>
                                <th class="px-6 py-4 text-center font-bold">Status</th>
                                <th class="px-6 py-4 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($data as $item)
                                <tr class="hover:bg-orange-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-indigo-500 flex items-center justify-center text-white font-bold">
                                                {{ strtoupper(substr($item->user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800">{{ $item->user->name }}</div>
                                                <div class="text-sm text-slate-500">{{ $item->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-800">{{ $item->book->judul }}</div>
                                        <div class="text-sm text-slate-500">{{ $item->book->penulis }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm">
                                            {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->locale('id')->isoFormat('dddd, DD MMMM YYYY') }}
                                        </div>
                                        <div class="text-xs text-slate-500">
                                            {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('H:i') }} WIB
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm">
                                            {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->locale('id')->isoFormat('dddd, DD MMMM YYYY') }}
                                        </div>
                                        <div class="text-xs text-slate-500">
                                            {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('H:i') }} WIB
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            Pending
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            {{-- Button Approve --}}
                                            <form action="{{ route('admin.peminjaman.approve', $item->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        onclick="return confirm('Setujui peminjaman ini?')"
                                                        class="bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white px-4 py-2 rounded-xl font-bold shadow-lg transition-all hover:scale-105 flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    Setujui
                                                </button>
                                            </form>

                                            {{-- Button Reject --}}
                                            <button onclick="showRejectModal({{ $item->id }}, '{{ $item->user->name }}', '{{ $item->book->judul }}')"
                                                    class="bg-gradient-to-r from-red-500 to-rose-500 hover:from-red-600 hover:to-rose-600 text-white px-4 py-2 rounded-xl font-bold shadow-lg transition-all hover:scale-105 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Tolak
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $data->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-20">
                <svg class="w-32 h-32 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="text-3xl font-bold text-gray-400 mb-3">Tidak Ada Peminjaman Pending</h3>
                <p class="text-gray-500 text-lg">Semua peminjaman sudah diproses</p>
            </div>
        @endif

        {{-- Button Kembali --}}
        <div class="mt-10 text-center">
            <a href="{{ route('dashboard.admin') }}"
               class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-800 px-8 py-4 rounded-xl font-bold shadow-lg transition-all hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

    </div>
</div>

{{-- Modal Reject --}}
<div id="rejectModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 transform transition-all">
        <div class="text-center mb-6">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-red-500 to-rose-500 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 mb-2">Tolak Peminjaman</h3>
            <p class="text-slate-600" id="rejectInfo"></p>
        </div>

        <form id="rejectForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Alasan Penolakan</label>
                <textarea name="rejection_reason"
                          rows="4"
                          required
                          placeholder="Masukkan alasan penolakan..."
                          class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-300 outline-none"></textarea>
            </div>

            <div class="flex gap-3">
                <button type="button"
                        onclick="closeRejectModal()"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-xl font-bold transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 bg-gradient-to-r from-red-500 to-rose-500 hover:from-red-600 hover:to-rose-600 text-white py-3 rounded-xl font-bold shadow-lg transition">
                    Tolak Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectModal(id, userName, bookTitle) {
    document.getElementById('rejectModal').classList.remove('hidden');
    document.getElementById('rejectInfo').textContent = `User: ${userName} - Buku: ${bookTitle}`;
    document.getElementById('rejectForm').action = `/admin/peminjaman/${id}/reject`;
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>
@endsection
