<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman Peralatan Laboratorium</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2 { text-align: center; margin-bottom: 2px; }
        .sub { text-align: center; margin-bottom: 14px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 5px; }
        th { background: #e5e7eb; }
    </style>
</head>
<body>
    <h2>Laporan Peminjaman Peralatan Laboratorium</h2>
    <div class="sub">Dicetak: {{ $tanggalCetak }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Peminjam</th><th>Kode Alat</th><th>Nama Alat</th>
                <th>Jumlah</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $t->user->name }}</td>
                    <td>{{ $t->peralatan->kode_alat }}</td>
                    <td>{{ $t->peralatan->nama_alat }}</td>
                    <td>{{ $t->jumlah }}</td>
                    <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $t->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $t->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>