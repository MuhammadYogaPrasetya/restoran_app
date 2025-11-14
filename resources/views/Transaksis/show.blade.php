@extends('layouts.app')

@section('content')
<div class="transaksi-container">
    {{-- Header Section --}}
    <div class="page-header">
        <h1>Detail Transaksi</h1>
        <a href="{{ route('transaksis.index') }}" class="btn-back">Kembali</a>
    </div>

    {{-- Transaction Info --}}
    <div class="info-section">
        <div class="info-row">
            <span class="info-label">ID Transaksi:</span>
            <span class="info-value">#{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal:</span>
            <span class="info-value">{{ $transaksi->created_at->format('d/m/Y H:i') }} WIB</span>
        </div>
        <div class="info-row">
            <span class="info-label">Meja:</span>
            <span class="info-value">Meja {{ $transaksi->pesanan->meja->nomor ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Kasir:</span>
            <span class="info-value">{{ $transaksi->user->name ?? 'Tidak Diketahui' }}</span>
        </div>
    </div>

    {{-- Order Items --}}
    <div class="detail-section">
        <h2>Daftar Menu ({{ $transaksi->pesanan->items->count() }} item)</h2>

        @if($transaksi->pesanan->items->isEmpty())
            <div class="empty-section">
                <p>Belum ada menu di pesanan ini</p>
            </div>
        @else
            <div class="table-container">
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>Nama Menu</th>
                            <th width="100" class="text-center">Qty</th>
                            <th width="130" class="text-right">Harga</th>
                            <th width="130" class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksi->pesanan->items as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $item->menu->nama ?? 'Menu tidak ditemukan' }}</td>
                                <td class="text-center">{{ $item->qty }}x</td>
                                <td class="text-right">Rp {{ number_format($item->menu->harga ?? 0, 0, ',', '.') }}</td>
                                <td class="text-right"><strong>Rp {{ number_format($item->qty * ($item->menu->harga ?? 0), 0, ',', '.') }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Payment Summary --}}
    <div class="detail-section">
        <h2>Ringkasan Pembayaran</h2>

        <div class="payment-summary">
            <div class="summary-row">
                <span>Total Pesanan:</span>
                <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>Uang Diterima:</span>
                <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
            </div>
            <div class="summary-divider"></div>
            <div class="summary-row total">
                <strong>Kembalian:</strong>
                <strong>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="action-section">
        <a href="{{ route('transaksis.index') }}" class="btn-secondary">Kembali ke Daftar</a>
    </div>
</div>

<style>
    .transaksi-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #ddd;
    }

    .page-header h1 {
        font-size: 24px;
        margin: 0;
        color: #333;
    }

    .btn-back {
        background: #6c757d;
        color: white;
        padding: 8px 16px;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
    }

    .btn-back:hover {
        background: #5a6268;
        color: white;
    }

    /* Info Section */
    .info-section {
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #f5f5f5;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #666;
        font-size: 14px;
    }

    .info-value {
        color: #333;
        font-weight: 500;
        font-size: 14px;
    }

    /* Detail Section */
    .detail-section {
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .detail-section h2 {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin: 0 0 15px 0;
        padding-bottom: 10px;
        border-bottom: 2px solid #f5f5f5;
    }

    /* Empty Section */
    .empty-section {
        text-align: center;
        padding: 30px;
        color: #999;
    }

    .empty-section p {
        margin: 0;
    }

    /* Table */
    .table-container {
        overflow-x: auto;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }

    .detail-table thead {
        background: #f8f9fa;
        border-bottom: 2px solid #ddd;
    }

    .detail-table th {
        padding: 12px;
        text-align: left;
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }

    .detail-table td {
        padding: 12px;
        border-bottom: 1px solid #f5f5f5;
        font-size: 14px;
        color: #333;
    }

    .detail-table tbody tr:last-child td {
        border-bottom: none;
    }

    .detail-table tbody tr:hover {
        background: #f8f9fa;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    /* Payment Summary */
    .payment-summary {
        background: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 15px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-size: 14px;
        color: #333;
    }

    .summary-divider {
        height: 1px;
        background: #ddd;
        margin: 10px 0;
    }

    .summary-row.total {
        font-size: 16px;
        color: #28a745;
        padding-top: 10px;
    }

    /* Action Section */
    .action-section {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 20px;
    }

    .btn-secondary {
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
        color: white;
    }

    /* Print Styles */
    @media print {
        .btn-back,
        .action-section,
        .page-header {
            display: none;
        }

        .transaksi-container {
            max-width: 100%;
            padding: 0;
        }

        .detail-section {
            box-shadow: none;
            border: 1px solid #ddd;
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .transaksi-container {
            padding: 15px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .btn-back {
            width: 100%;
            text-align: center;
        }

        .info-row {
            flex-direction: column;
            gap: 5px;
        }

        .detail-section {
            padding: 15px;
        }

        .action-section {
            flex-direction: column;
        }

        .btn-secondary {
            width: 100%;
            text-align: center;
        }

        .table-container {
            overflow-x: auto;
        }

        .detail-table {
            min-width: 600px;
        }

        .detail-table th,
        .detail-table td {
            padding: 8px;
            font-size: 13px;
        }
    }
</style>

@endsection