<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pesanan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Laporan Data Pesanan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Meja</th>
                <th>Pelanggan</th>
                <th>Status</th>
                <th>Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanans as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->meja->nomor ?? '-' }}</td>
                <td>{{ $p->pelanggan->nama ?? '-' }}</td>
                <td>{{ ucfirst(str_replace('_',' ',$p->status)) }}</td>
                <td>Rp {{ number_format($p->total,0,',','.') }}</td>
                <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
