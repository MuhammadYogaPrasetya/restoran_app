<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #eee; }
        h3, p { text-align: center; margin: 0; }
    </style>
</head>
<body>
    <h3>LAPORAN TRANSAKSI RESTORAN</h3>
    <p>
        Periode:
        {{ $dari ? date('d/m/Y', strtotime($dari)) : '-' }}
        s/d
        {{ $sampai ? date('d/m/Y', strtotime($sampai)) : '-' }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Kembalian</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $t->pesanan->pelanggan->nama ?? 'Umum' }}</td>
                <td>{{ $t->user->name ?? '-' }}</td>
                <td>Rp {{ number_format($t->total,0,',','.') }}</td>
                <td>Rp {{ number_format($t->bayar,0,',','.') }}</td>
                <td>Rp {{ number_format($t->kembalian,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p style="text-align:right; margin-top:20px;">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </p>
</body>
</html>
