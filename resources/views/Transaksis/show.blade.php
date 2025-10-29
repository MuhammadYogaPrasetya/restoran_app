@extends('layouts.app')

@section('content')
<div class="transaksi-container">
    {{-- Header Section --}}
    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('transaksis.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Detail Transaksi</h1>
                <p class="page-subtitle">Informasi lengkap pembayaran</p>
            </div>
        </div>
    </div>

    {{-- Transaction Info Grid --}}
    <div class="info-grid">
        <div class="info-card">
            <div class="info-icon primary">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="info-content">
                <p class="info-label">ID Transaksi</p>
                <p class="info-value">#{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon success">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="info-content">
                <p class="info-label">Tanggal & Waktu</p>
                <p class="info-value">{{ $transaksi->created_at->format('d M Y') }}</p>
                <p class="info-subtext">{{ $transaksi->created_at->format('H:i') }} WIB</p>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon warning">
                <i class="fas fa-chair"></i>
            </div>
            <div class="info-content">
                <p class="info-label">Nomor Meja</p>
                <p class="info-value">Meja {{ $transaksi->pesanan->meja->nomor ?? '-' }}</p>
            </div>
        </div>

        <div class="info-card">
            <div class="info-icon info">
                <i class="fas fa-user"></i>
            </div>
            <div class="info-content">
                <p class="info-label">Kasir</p>
                <p class="info-value">{{ $transaksi->user->name ?? 'Tidak Diketahui' }}</p>
            </div>
        </div>
    </div>

    {{-- Order Items --}}
    <div class="detail-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-list"></i>
                Daftar Menu Dipesan
            </h2>
            <span class="section-badge">{{ $transaksi->pesanan->items->count() }} item</span>
        </div>

        @if($transaksi->pesanan->items->isEmpty())
            <div class="empty-section">
                <i class="fas fa-inbox"></i>
                <p>Belum ada menu di pesanan ini</p>
            </div>
        @else
            <div class="table-container">
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>
                                <i class="fas fa-utensils"></i>
                                Nama Menu
                            </th>
                            <th width="100" class="text-center">
                                <i class="fas fa-shopping-bag"></i>
                                Qty
                            </th>
                            <th width="130" class="text-right">
                                <i class="fas fa-tag"></i>
                                Harga
                            </th>
                            <th width="130" class="text-right">
                                <i class="fas fa-calculator"></i>
                                Subtotal
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksi->pesanan->items as $index => $item)
                            <tr class="detail-row">
                                <td class="text-center">
                                    <span class="row-badge">{{ $index + 1 }}</span>
                                </td>
                                <td>
                                    <div class="menu-info">
                                        <span class="menu-name">{{ $item->menu->nama ?? 'Menu tidak ditemukan' }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="qty-badge">{{ $item->qty }}x</span>
                                </td>
                                <td class="text-right">
                                    <span class="price-text">Rp{{ number_format($item->menu->harga ?? 0, 0, ',', '.') }}</span>
                                </td>
                                <td class="text-right">
                                    <span class="price-bold">Rp{{ number_format($item->qty * ($item->menu->harga ?? 0), 0, ',', '.') }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Payment Summary --}}
    <div class="detail-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-money-bill-wave"></i>
                Ringkasan Pembayaran
            </h2>
            <span class="section-badge">
                <i class="fas fa-credit-card"></i>
                {{ ucfirst($transaksi->metode_pembayaran) }}
            </span>
        </div>

        <div class="payment-summary">
            <div class="summary-row">
                <span class="summary-label">
                    <i class="fas fa-receipt"></i>
                    Total Pesanan
                </span>
                <span class="summary-value">Rp{{ number_format($transaksi->total, 0, ',', '.') }}</span>
            </div>

            <div class="summary-row">
                <span class="summary-label">
                    <i class="fas fa-hand-holding-usd"></i>
                    Uang Diterima
                </span>
                <span class="summary-value">Rp{{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-row total">
                <span class="summary-label">
                    <i class="fas fa-coins"></i>
                    Kembalian
                </span>
                <span class="summary-value-total">Rp{{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="action-section">
        <a href="{{ route('transaksis.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Daftar
        </a>
      


    </div>
</div>

<style>
    .transaksi-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .btn-back {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: white;
        border: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
        transform: translateX(-3px);
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 14px;
        margin: 5px 0 0 0;
    }

    .btn-print-header {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        color: #64748b;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-print-header:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 30px;
    }

    .info-card {
        background: white;
        border-radius: 14px;
        padding: 18px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .info-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .info-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
        flex-shrink: 0;
    }

    .info-icon.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .info-icon.success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .info-icon.warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .info-icon.info {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .info-label {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .info-value {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin: 4px 0 0 0;
    }

    .info-subtext {
        font-size: 12px;
        color: #64748b;
        margin: 2px 0 0 0;
    }

    /* Detail Section */
    .detail-section {
        background: white;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f5f9;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .section-title i {
        color: #667eea;
    }

    .section-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    /* Empty Section */
    .empty-section {
        text-align: center;
        padding: 40px 20px;
        color: #94a3b8;
    }

    .empty-section i {
        font-size: 60px;
        color: #cbd5e1;
        margin-bottom: 15px;
        display: block;
    }

    .empty-section p {
        margin: 0;
    }

    /* Table Styles */
    .table-container {
        overflow-x: auto;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }

    .detail-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
    }

    .detail-table th {
        padding: 14px 16px;
        text-align: left;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-table th i {
        margin-right: 6px;
        opacity: 0.7;
    }

    .detail-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-row {
        transition: all 0.3s ease;
    }

    .detail-row:hover {
        background: #f8fafc;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    .row-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
    }

    .menu-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .menu-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 14px;
    }

    .qty-badge {
        display: inline-block;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 13px;
    }

    .price-text {
        color: #64748b;
        font-weight: 500;
    }

    .price-bold {
        color: #1e293b;
        font-weight: 700;
    }

    /* Payment Summary */
    .payment-summary {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 14px;
        padding: 20px;
        border: 1px solid #e2e8f0;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
    }

    .summary-label {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        color: #64748b;
        font-size: 14px;
    }

    .summary-label i {
        color: #94a3b8;
    }

    .summary-value {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
    }

    .summary-divider {
        height: 1px;
        background: linear-gradient(90deg, transparent, #cbd5e1, transparent);
        margin: 16px 0;
    }

    .summary-row.total {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        margin: 0 -20px -20px -20px;
        padding: 20px;
        border-radius: 0 0 14px 14px;
    }

    .summary-row.total .summary-label {
        color: rgba(255, 255, 255, 0.9);
    }

    .summary-row.total .summary-label i {
        color: rgba(255, 255, 255, 0.8);
    }

    .summary-value-total {
        font-size: 22px;
        font-weight: 700;
        color: white;
    }

    /* Action Section */
    .action-section {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 30px;
    }

    .btn-secondary,
    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-secondary {
        background: white;
        border: 2px solid #e2e8f0;
        color: #64748b;
    }

    .btn-secondary:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    /* Print Styles */
    @media print {
        .btn-back,
        .btn-print-header,
        .action-section,
        .page-header {
            display: none;
        }

        .transaksi-container {
            max-width: 100%;
        }

        .detail-section {
            box-shadow: none;
            border: 1px solid #e2e8f0;
            page-break-inside: avoid;
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: stretch;
        }

        .header-left {
            flex-direction: column;
            align-items: flex-start;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .detail-section {
            padding: 18px;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .action-section {
            flex-direction: column;
        }

        .btn-secondary,
        .btn-primary {
            width: 100%;
            justify-content: center;
        }

        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .detail-table {
            min-width: 900px;
        }

        .detail-table th,
        .detail-table td {
            padding: 10px 8px;
            font-size: 12px;
        }
    }
</style>

<script>
    // Auto-focus print dialog (optional)
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll behavior
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    });
</script>

@endsection