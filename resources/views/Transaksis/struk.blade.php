<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi</title>
    <style>
        body { font-family: monospace; font-size: 12px; }
        .center { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        td, th { padding: 2px 0; }
        .total { border-top: 1px dashed #000; border-bottom: 1px dashed #000; margin-top: 5px; padding: 4px 0; }
    </style>
</head>
<body>
    <div class="center">
        <strong>COFESTVLST</strong><br>
        Jl. Raya Bogor No. 123<br>
        Telp. 0812-3456-7890
    </div>

    <hr>

    <table>
        <tr>
            <td>No. Transaksi</td>
            <td>: {{ $transaksi->id }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>: {{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>: {{ $transaksi->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td>: {{ $transaksi->pesanan->pelanggan->nama ?? 'Umum' }}</td>
        </tr>
    </table>

    <hr>

    <table>
        @foreach($transaksi->pesanan->items as $item)
        <tr>
            <td>{{ $item->menu->nama }}</td>
            <td>{{ $item->jumlah }}x</td>
            <td style="text-align:right">Rp{{ number_format($item->menu->harga * $item->jumlah,0,',','.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="total">
        <table width="100%">
            <tr>
                <td>Total</td>
                <td style="text-align:right">Rp{{ number_format($transaksi->total,0,',','.') }}</td>
            </tr>
            <tr>
                <td>Bayar</td>
                <td style="text-align:right">Rp{{ number_format($transaksi->bayar,0,',','.') }}</td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td style="text-align:right">Rp{{ number_format($transaksi->kembalian,0,',','.') }}</td>
            </tr>
        </table>
    </div>

    <div class="center">
        <p>Terima kasih telah berbelanja!</p>
        <p>~ Selamat Menikmati ~</p>
    </div>
</body>
</html>
