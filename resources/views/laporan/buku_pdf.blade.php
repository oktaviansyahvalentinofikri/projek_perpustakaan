<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Buku</title>
    <style>
        body { font-family: sans-serif; }
        table { width:100%; border-collapse: collapse; margin-top:20px; }
        th, td { border:1px solid #000; padding:8px; }
    </style>
</head>
<body>

<h2>Laporan Data Buku</h2>

<p>Total Buku: {{ $totalBuku }}</p>
<p>Total Kategori: {{ $totalKategori }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Kategori</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->judul }}</td>
            <td>{{ $b->penulis }}</td>
            <td>{{ $b->kategori->nama ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
