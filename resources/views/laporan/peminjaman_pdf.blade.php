<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman dan Pengembalian</title>
    <style>
        body { font-family: sans-serif; }
        table { width:100%; border-collapse: collapse; margin-top:20px; }
        th, td { border:1px solid #000; padding:8px; }
    </style>
</head>
<body>

<h2>Laporan Peminjaman dan Pengembalian Buku</h2>

<p>Total Peminjaman: {{ $totalPinjam }}</p>
<p>Sedang Dipinjam: {{ $sedangDipinjam }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($peminjaman as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->user->name ?? '-' }}</td>
            <td>{{ $p->book->judul ?? '-' }}</td>
            <td>{{ $p->created_at->format('d-m-Y') }}</td>
            <td>{{ $p->status_peminjaman }}</td>

        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
