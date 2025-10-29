@extends('layouts.app')

@section('content')
<div class="pesanan-container">
    {{-- Header Section --}}
    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('dashboard') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Daftar Pesanan</h1>
                <p class="page-subtitle">Kelola semua pesanan pelanggan</p>
            </div>
        </div>
        <a href="{{ route('pesanans.create') }}" class="btn-add">
            <i class="fas fa-plus"></i>
            <span>Tambah Pesanan</span>
        </a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert-success-custom">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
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
                <h3 class="stat-value">{{ $pesanans->count() }}</h3>
                <p class="stat-label">Total Pesanan</p>
            </div>
        </div>
        <div class="stat-card stat-warning">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3 class="stat-value">{{ $pesanans->where('status', 'belum_dibayar')->count() }}</h3>
                <p class="stat-label">Belum Dibayar</p>
            </div>
        </div>
        
        <div class="stat-card stat-info">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h3 class="stat-value">Rp {{ number_format($pesanans->sum('total'), 0, ',', '.') }}</h3>
                <p class="stat-label">Total Pendapatan</p>
            </div>
        </div>
    </div>

    {{-- Filter Section --}}
    <div class="filter-section">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Cari pesanan..." class="search-input">
        </div>
        <div class="filter-buttons">
            <button class="filter-btn active" data-status="all">
                <i class="fas fa-list"></i> Semua
            </button>
        </div>
    </div>


    {{-- Pesanan Table --}}
    <div class="table-container">
        <table class="pesanan-table">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>
                        <i class="fas fa-chair"></i>
                        Meja
                    </th>
                    <th>
                        <i class="fas fa-user"></i>
                        Pelanggan
                    </th>
                    <th>
                        <i class="fas fa-info-circle"></i>
                        Status
                    </th>
                    <th>
                        <i class="fas fa-money-bill-wave"></i>
                        Total
                    </th>
                    <th>
                        <i class="fas fa-calendar"></i>
                        Tanggal
                    </th>
                    
                </tr>
            </thead>
            <tbody id="pesananTableBody">
                @forelse($pesanans as $p)
                <tr class="pesanan-row" data-status="{{ $p->status }}" data-search="{{ strtolower($p->pelanggan->nama ?? '-') }} {{ strtolower($p->meja->nomor ?? '-') }}">
                    <td class="text-center">
                        <span class="row-number">{{ $loop->iteration }}</span>
                    </td>
                    <td>
                        <div class="meja-info">
                            <span class="meja-icon">
                                <i class="fas fa-chair"></i>
                            </span>
                            <span class="meja-nomor">Meja {{ $p->meja->nomor ?? '-' }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="pelanggan-info">
                            <div class="pelanggan-avatar">
                                {{ strtoupper(substr($p->pelanggan->nama ?? 'G', 0, 1)) }}
                            </div>
                            <span class="pelanggan-nama">{{ $p->pelanggan->nama ?? 'Guest' }}</span>
                        </div>
                    </td>
                    <td>
                        @if($p->status == 'belum_dibayar')
                            <span class="status-badge status-warning">
                                <i class="fas fa-clock"></i>
                                Belum Dibayar
                            </span>
                        @else
                            <span class="status-badge status-success">
                                <i class="fas fa-check-circle"></i>
                                Selesai
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="price-value">Rp {{ number_format($p->total, 0, ',', '.') }}</span>
                    </td>
                    <td>
                        <div class="date-info">
                            <span class="date-day">{{ $p->created_at->format('d/m/Y') }}</span>
                            <span class="date-time">{{ $p->created_at->format('H:i') }}</span>
                        </div>
                    </td>
                    <td>
                       
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state-row">
                        <div class="empty-state">
                            <i class="fas fa-clipboard-list"></i>
                            <h3>Belum Ada Pesanan</h3>
                            <p>Tambahkan pesanan pertama untuk memulai</p>
                            <a href="{{ route('pesanans.create') }}" class="btn-add-small">
                                <i class="fas fa-plus"></i> Tambah Pesanan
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

{{-- Modal Detail Pesanan --}}


<style>
    .pesanan-container {
        max-width: 1400px;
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

    /* Alert Success */
    .alert-success-custom {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 16px 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        animation: slideInDown 0.5s ease;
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

    .alert-success-custom i {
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
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

    .stat-warning .stat-icon {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .stat-success .stat-icon {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .stat-info .stat-icon {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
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

    .pesanan-table {
        width: 100%;
        border-collapse: collapse;
    }

    .pesanan-table thead {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: white;
    }

    .pesanan-table th {
        padding: 18px 16px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        white-space: nowrap;
    }

    .pesanan-table th i {
        margin-right: 6px;
        opacity: 0.8;
    }

    .pesanan-table td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .pesanan-row {
        transition: all 0.3s ease;
    }

    .pesanan-row:hover {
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

    /* Pelanggan Info */
    .pelanggan-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pelanggan-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
    }

    .pelanggan-nama {
        font-weight: 600;
        color: #1e293b;
    }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-warning {
        background: rgba(245, 158, 11, 0.1);
        color: #d97706;
        border: 1px solid #f59e0b;
    }

    .status-success {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        border: 1px solid #10b981;
    }

    /* Price Value */
    .price-value {
        font-size: 16px;
        font-weight: 700;
        color: #10b981;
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

    .btn-pay:hover {
        background: #10b981;
        border-color: #10b981;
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

    /* Modal */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        width: 90%;
        max-width: 600px;
        max-height: 80vh;
        overflow: hidden;
        animation: slideUp 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-header {
        padding: 25px;
        border-bottom: 2px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        margin: 0;
        color: #1e293b;
        font-size: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .modal-close {
        background: #f1f5f9;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        cursor: pointer;
        color: #64748b;
        transition: all 0.3s ease;
    }

    .modal-close:hover {
        background: #ef4444;
        color: white;
    }

    .modal-body {
        padding: 25px;
        max-height: calc(80vh - 100px);
        overflow-y: auto;
    }

    .loading {
        text-align: center;
        padding: 40px;
        color: #94a3b8;
    }

    .loading i {
        font-size: 40px;
        margin-bottom: 15px;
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

        .pesanan-table {
            min-width: 900px;
        }
    }
</style>

<script>
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('pesananTableBody');
    const noResults = document.getElementById('noResults');
    const tableContainer = document.querySelector('.table-container');

    searchInput.addEventListener('input', function() {
        filterTable();
    });

    // Filter by status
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
        const activeStatus = document.querySelector('.filter-btn.active').getAttribute('data-status');
        const rows = document.querySelectorAll('.pesanan-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const searchData = row.getAttribute('data-search');
            const rowStatus = row.getAttribute('data-status');

            const matchesSearch = searchData.includes(searchTerm);
            const matchesStatus = activeStatus === 'all' || rowStatus === activeStatus;

            if (matchesSearch && matchesStatus) {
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

    // View detail modal
    function viewDetail(id) {
        const modal = document.getElementById('detailModal');
        const modalBody = document.getElementById('modalBody');
        
        modal.classList.add('active');
        
        // Simulate loading detail (replace with actual AJAX call)
        setTimeout(() => {
            modalBody.innerHTML = `
                <div style="text-align: center; padding: 40px;">
                    <i class="fas fa-info-circle" style="font-size: 60px; color: #cbd5e1; margin-bottom: 15px;"></i>
                    <p style="color: #64748b;">Detail pesanan akan ditampilkan di sini.</p>
                    <p style="color: #94a3b8; font-size: 14px;">Implementasikan endpoint untuk mengambil detail pesanan ID: ${id}</p>
                </div>
            `;
        }, 500);
    }

    function closeModal() {
        document.getElementById('detailModal').classList.remove('active');
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
</script>
@endsection