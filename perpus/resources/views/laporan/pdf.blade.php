<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h3 style="text-align:center;">Laporan Peminjaman Perpustakaan</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamans as $i => $pinjam)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $pinjam->anggota->nama }}</td>
                    <td>{{ $pinjam->buku->judul }}</td>
                    <td>{{ $pinjam->tgl_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $pinjam->tgl_kembali ? $pinjam->tgl_kembali->format('d/m/Y') : '-' }}</td>
                    <td>{{ $pinjam->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>