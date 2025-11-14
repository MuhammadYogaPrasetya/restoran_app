@extends('layouts.app')

@section('content')
<div class="transaksi-container">
    {{-- Header Section --}}
    <div class="page-header">
        <div>
            <h1>Daftar Transaksi</h1>
            <p>Total: {{ $transaksis->count() }} transaksi | Pendapatan: Rp {{ number_format($transaksis->sum('total'), 0, ',', '.') }}</p>
        </div>
        <a href="{{ route('transaksis.create') }}" class="btn-add">+ Tambah Transaksi</a>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
            <button onclick="this.parentElement.remove()" class="alert-close">×</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
            <button onclick="this.parentElement.remove()" class="alert-close">×</button>
        </div>
    @endif

    {{-- Search Section --}}
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Cari berdasarkan kasir atau nomor meja...">
    </div>

    {{-- Filter Buttons --}}
    <div class="filter-buttons">
        <button class="filter-btn active" data-filter="all">Semua</button>
        <button class="filter-btn" data-filter="today">Hari Ini</button>
        <button class="filter-btn" data-filter="week">Minggu Ini</button>
        <button class="filter-btn" data-filter="month">Bulan Ini</button>
    </div>

    {{-- Transaction Table --}}
    <div class="table-container">
        <table class="transaksi-table">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Tanggal</th>
                    <th>Meja</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembalian</th>
                    <th>Kasir</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody id="transaksiTableBody">
                @forelse($transaksis as $index => $transaksi)
                <tr class="transaksi-row" data-date="{{ $transaksi->created_at->format('Y-m-d') }}" data-search="{{ strtolower($transaksi->user->name ?? '') }} {{ strtolower($transaksi->pesanan->meja->nomor ?? '') }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                    <td>Meja {{ $transaksi->pesanan->meja->nomor ?? '-' }}</td>
                    <td class="price">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</td>
                    <td class="price-change">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
                    <td>{{ $transaksi->user->name ?? 'Tidak Diketahui' }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('transaksi.struk', $transaksi->id) }}" class="btn-print" title="Cetak">Cetak</a>
                            <a href="{{ route('transaksis.show', $transaksi->id) }}" class="btn-view" title="Detail">Detail</a>
                            <button class="btn-delete" onclick="confirmDelete('{{ $transaksi->id }}')" title="Hapus">Hapus</button>
                            <form id="delete-form-{{ $transaksi->id }}" action="{{ route('transaksis.destroy', $transaksi->id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        Belum ada transaksi. <a href="{{ route('transaksis.create') }}">Tambah transaksi pertama</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- No Results --}}
    <div class="no-results" id="noResults" style="display: none;">
        <p>Tidak ada hasil ditemukan</p>
    </div>
</div>

<style>
    .transaksi-container {
        max-width: 1400px;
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
        margin: 0 0 5px 0;
        color: #333;
    }

    .page-header p {
        margin: 0;
        color: #666;
        font-size: 14px;
    }

    .btn-add {
        background: #28a745;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 4px;
        font-weight: 500;
    }

    .btn-add:hover {
        background: #218838;
        color: white;
    }

    /* Alerts */
    .alert-success,
    .alert-error {
        padding: 12px 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        position: relative;
    }

    .alert-success {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }

    .alert-error {
        background: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
    }

    .alert-close {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        line-height: 1;
        color: inherit;
    }

    /* Search */
    .search-box {
        margin-bottom: 15px;
    }

    .search-box input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }

    .search-box input:focus {
        outline: none;
        border-color: #999;
    }

    /* Filter Buttons */
    .filter-buttons {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .filter-btn {
        padding: 8px 16px;
        border: 1px solid #ddd;
        background: white;
        border-radius: 4px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .filter-btn:hover {
        background: #f8f9fa;
    }

    .filter-btn.active {
        background: #007bff;
        border-color: #007bff;
        color: white;
    }

    /* Table */
    .table-container {
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        overflow-x: auto;
    }

    .transaksi-table {
        width: 100%;
        border-collapse: collapse;
    }

    .transaksi-table thead {
        background: #f8f9fa;
        border-bottom: 2px solid #ddd;
    }

    .transaksi-table th {
        padding: 12px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        color: #333;
    }

    .transaksi-table td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #333;
    }

    .transaksi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .transaksi-row:hover {
        background: #f8f9fa;
    }

    .text-center {
        text-align: center;
    }

    /* Price */
    .price {
        font-weight: 600;
        color: #007bff;
    }

    .price-change {
        font-weight: 600;
        color: #28a745;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 5px;
    }

    .btn-print,
    .btn-view,
    .btn-delete {
        padding: 6px 12px;
        border: 1px solid #ddd;
        background: white;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
        text-decoration: none;
        color: #333;
    }

    .btn-print:hover {
        background: #28a745;
        border-color: #28a745;
        color: white;
    }

    .btn-view:hover {
        background: #007bff;
        border-color: #007bff;
        color: white;
    }

    .btn-delete:hover {
        background: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    /* Empty State */
    .empty-state {
        padding: 40px;
        text-align: center;
        color: #666;
    }

    .empty-state a {
        color: #007bff;
        text-decoration: underline;
    }

    /* No Results */
    .no-results {
        padding: 40px;
        text-align: center;
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        color: #666;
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

        .btn-add {
            width: 100%;
            text-align: center;
        }

        .table-container {
            overflow-x: auto;
        }

        .transaksi-table {
            min-width: 1000px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-print,
        .btn-view,
        .btn-delete {
            width: 100%;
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

        if (visibleCount === 0 && searchTerm !== '') {
            tableContainer.style.display = 'none';
            noResults.style.display = 'block';
        } else {
            tableContainer.style.display = 'block';
            noResults.style.display = 'none';
        }
    }

    // Confirm delete
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus transaksi ini?\n\nPeringatan: Data yang dihapus tidak dapat dikembalikan!')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endsection