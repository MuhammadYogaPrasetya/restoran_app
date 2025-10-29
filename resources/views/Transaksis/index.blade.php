@extends('layouts.app')

@section('content')
<div class="transaksi-container">
    {{-- Header Section --}}
    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('dashboard') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Daftar Transaksi</h1>
                <p class="page-subtitle">Kelola semua transaksi pembayaran</p>
            </div>
        </div>
        <a href="{{ route('transaksis.create') }}" class="btn-add">
            <i class="fas fa-plus"></i>
            <span>Tambah Transaksi</span>
        </a>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="alert-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="alert-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="stats-grid">
        <div class="stat-card stat-primary">
            <div class="stat-icon">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="stat-info">
                <h3 class="stat-value">{{ $transaksis->count() }}</h3>
                <p class="stat-label">Total Transaksi</p>
            </div>
        </div>
        <div class="stat-card stat-success">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h3 class="stat-value">Rp {{ number_format($transaksis->sum('total'), 0, ',', '.') }}</h3>
                <p class="stat-label">Total Pendapatan</p>
            </div>
        </div>
       
        
    </div>

    {{-- Filter Section --}}
    <div class="filter-section">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Cari transaksi..." class="search-input">
        </div>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">
                <i class="fas fa-list"></i> Semua
            </button>
            <button class="filter-btn" data-filter="today">
                <i class="fas fa-calendar-day"></i> Hari Ini
            </button>
            <button class="filter-btn" data-filter="week">
                <i class="fas fa-calendar-week"></i> Minggu Ini
            </button>
            <button class="filter-btn" data-filter="month">
                <i class="fas fa-calendar"></i> Bulan Ini
            </button>
        </div>
    </div>





    {{-- Transaction Table --}}
    <div class="table-container">
        <table class="transaksi-table">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>
                        <i class="fas fa-calendar"></i>
                        Tanggal
                    </th>
                    <th>
                        <i class="fas fa-chair"></i>
                        Meja
                    </th>
                    <th>
                        <i class="fas fa-receipt"></i>
                        Total
                    </th>
                    <th>
                        <i class="fas fa-money-bill"></i>
                        Bayar
                    </th>
                    <th>
                        <i class="fas fa-coins"></i>
                        Kembalian
                    </th>
                    <th>
                        <i class="fas fa-user"></i>
                        Kasir
                    </th>
                    <th width="150">
                        <i class="fas fa-cog"></i>
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody id="transaksiTableBody">
                @forelse($transaksis as $index => $transaksi)
                <tr class="transaksi-row" data-date="{{ $transaksi->created_at->format('Y-m-d') }}" data-search="{{ strtolower($transaksi->user->name ?? '') }} {{ strtolower($transaksi->pesanan->meja->nomor ?? '') }}">
                    <td class="text-center">
                        <span class="row-number">{{ $index + 1 }}</span>
                    </td>
                    <td>
                        <div class="date-info">
                            <span class="date-day">{{ $transaksi->created_at->format('d M Y') }}</span>
                            <span class="date-time">{{ $transaksi->created_at->format('H:i') }} WIB</span>
                        </div>
                    </td>
                    <td>
                        <div class="meja-info">
                            <span class="meja-icon">
                                <i class="fas fa-chair"></i>
                            </span>
                            <span class="meja-nomor">Meja {{ $transaksi->pesanan->meja->nomor ?? '-' }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="price-value price-total">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                    </td>
                    <td>
                        <span class="price-value">Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
                    </td>
                    <td>
                        <span class="price-value price-change">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
                    </td>
                    <td>
                        <div class="kasir-info">
                            <div class="kasir-avatar">
                                {{ strtoupper(substr($transaksi->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <span class="kasir-name">{{ $transaksi->user->name ?? 'Tidak Diketahui' }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="action-buttons">

                        <a href="{{ route('transaksi.struk', $transaksi->id) }}" class="btn btn-sm btn-danger">
    <i class="fas fa-print"></i> Cetak 
</a>


                        <a href="{{ route('transaksis.show', $transaksi->id) }}" class="btn-action btn-view" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                    
                            <button class="btn-action btn-delete" onclick="confirmDelete('{{ $transaksi->id }}')" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                            <form id="delete-form-{{ $transaksi->id }}" action="{{ route('transaksis.destroy', $transaksi->id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="empty-state-row">
                        <div class="empty-state">
                            <i class="fas fa-receipt"></i>
                            <h3>Belum Ada Transaksi</h3>
                            <p>Tambahkan transaksi pertama untuk memulai</p>
                            <a href="{{ route('transaksis.create') }}" class="btn-add-small">
                                <i class="fas fa-plus"></i> Tambah Transaksi
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
    </div>

    {{-- No Results --}}
    <div class="no-results" id="noResults" style="display: none;">
        <i class="fas fa-search"></i>
        <h3>Tidak ada hasil</h3>
        <p>Coba kata kunci lain atau ubah filter</p>
    </div>
</div>

<style>
    .transaksi-container {
        max-width: 1600px;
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

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 28px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }

    /* Alerts */
    .alert-success,
    .alert-error {
        padding: 16px 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
        color: white;
        animation: slideInDown 0.5s ease;
    }

    .alert-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .alert-error {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-success i,
    .alert-error i {
        font-size: 20px;
    }

    .alert-close {
        margin-left: auto;
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 5px;
        opacity: 0.8;
        transition: opacity 0.3s;
    }

    .alert-close:hover {
        opacity: 1;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
    }

    .stat-primary .stat-icon {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .stat-success .stat-icon {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .stat-info .stat-icon {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .stat-warning .stat-icon {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .stat-info {
        flex: 1;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        color: #64748b;
        margin: 0;
    }

    /* Filter Section */
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .search-box {
        flex: 1;
        min-width: 250px;
        position: relative;
    }

    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .search-input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .filter-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-btn {
        padding: 10px 20px;
        border: 2px solid #e2e8f0;
        background: white;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        color: #64748b;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-btn:hover {
        border-color: #667eea;
        color: #667eea;
    }

    .filter-btn.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
        color: white;
    }

    /* Table Container */
    .table-container {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .transaksi-table {
        width: 100%;
        border-collapse: collapse;
    }

    .transaksi-table thead {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: white;
    }

    .transaksi-table th {
        padding: 18px 16px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        white-space: nowrap;
    }

    .transaksi-table th i {
        margin-right: 6px;
        opacity: 0.8;
    }

    .transaksi-table td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .transaksi-row {
        transition: all 0.3s ease;
    }

    .transaksi-row:hover {
        background: #f8fafc;
    }

    .text-center {
        text-align: center;
    }

    .row-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
    }

    /* Date Info */
    .date-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .date-day {
        font-weight: 600;
        color: #1e293b;
        font-size: 14px;
    }

    .date-time {
        font-size: 12px;
        color: #94a3b8;
    }

    /* Meja Info */
    .meja-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .meja-icon {
        width: 36px;
        height: 36px;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .meja-nomor {
        font-weight: 600;
        color: #1e293b;
    }

    /* Price Values */
    .price-value {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
    }

    .price-total {
        color: #667eea;
    }

    .price-change {
        color: #10b981;
    }

    /* Kasir Info */
    .kasir-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kasir-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
    }

    .kasir-name {
        font-weight: 600;
        color: #1e293b;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        background: white;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-action:hover {
        transform: translateY(-2px);
    }

    .btn-view:hover {
        background: #3b82f6;
        border-color: #3b82f6;
        color: white;
    }

    .btn-print:hover {
        background: #10b981;
        border-color: #10b981;
        color: white;
    }

    .btn-delete:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }

    /* Empty State */
    .empty-state-row {
        padding: 60px 20px !important;
    }

    .empty-state {
        text-align: center;
    }

    .empty-state i {
        font-size: 80px;
        color: #cbd5e1;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 24px;
        color: #1e293b;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #64748b;
        margin-bottom: 25px;
    }

    .btn-add-small {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-add-small:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
    }

    /* No Results */
    .no-results {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .no-results i {
        font-size: 80px;
        color: #cbd5e1;
        margin-bottom: 20px;
    }

    .no-results h3 {
        font-size: 24px;
        color: #1e293b;
        margin-bottom: 10px;
    }

    .no-results p {
        color: #64748b;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: stretch;
        }

        .header-left {
            flex-direction: column;
            align-items: start;
            gap: 15px;
        }

        .btn-add {
            width: 100%;
            justify-content: center;
        }

        .filter-section {
            flex-direction: column;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .table-container {
            overflow-x: auto;
        }

        .transaksi-table {
            min-width: 1200px;
        }
    }
</style>

<script>
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('transaksiTableBody');
    const noResults = document.getElementById('noResults');
    const tableContainer = document.querySelector('.table-container');

    searchInput.addEventListener('input', function() {
        filterTable();
    });

    // Date filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            filterTable();
        });
    });

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const activeFilter = document.querySelector('.filter-btn.active').getAttribute('data-filter');
        const rows = document.querySelectorAll('.transaksi-row');
        let visibleCount = 0;

        const today = new Date();
        const todayStr = today.toISOString().split('T')[0];
        
        // Get start of week (Monday)
        const startOfWeek = new Date(today);
        startOfWeek.setDate(today.getDate() - today.getDay() + 1);
        const weekStr = startOfWeek.toISOString().split('T')[0];
        
        // Get start of month
        const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        const monthStr = startOfMonth.toISOString().split('T')[0];

        rows.forEach(row => {
            const searchData = row.getAttribute('data-search');
            const rowDate = row.getAttribute('data-date');

            const matchesSearch = searchData.includes(searchTerm);
            
            let matchesFilter = true;
            if (activeFilter === 'today') {
                matchesFilter = rowDate === todayStr;
            } else if (activeFilter === 'week') {
                matchesFilter = rowDate >= weekStr;
            } else if (activeFilter === 'month') {
                matchesFilter = rowDate >= monthStr;
            }

            if (matchesSearch && matchesFilter) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            tableContainer.style.display = 'none';
            noResults.style.display = 'block';
        } else {
            tableContainer.style.display = 'block';
            noResults.style.display = 'none';
        }
    }

    // Print transaction
    function printTransaction(id) {
        window.open(`/transaksis/${id}`, '_blank');
    }

    // Confirm delete
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus transaksi ini?\n\nPeringatan: Data yang dihapus tidak dapat dikembalikan!')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endsection