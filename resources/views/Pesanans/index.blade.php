@extends('layouts.app')

@section('content')
<div class="pesanan-container">
    {{-- Header Section --}}
    <div class="page-header">
        <div>
            <h1>Daftar Pesanan</h1>
            <p>Total: {{ $pesanans->count() }} pesanan | Belum Dibayar: {{ $pesanans->where('status', 'belum_dibayar')->count() }}</p>
        </div>
        <a href="{{ route('pesanans.create') }}" class="btn-add">+ Tambah Pesanan</a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
            <button onclick="this.parentElement.remove()" class="alert-close">×</button>
        </div>
    @endif

    {{-- Search Section --}}
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Cari berdasarkan nama pelanggan atau nomor meja...">
    </div>

    {{-- Pesanan Table --}}
    <div class="table-container">
        <table class="pesanan-table">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Meja</th>
                    <th>Pelanggan</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody id="pesananTableBody">
                @forelse($pesanans as $p)
                <tr class="pesanan-row" data-search="{{ strtolower($p->pelanggan->nama ?? '-') }} {{ strtolower($p->meja->nomor ?? '-') }}">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>Meja {{ $p->meja->nomor ?? '-' }}</td>
                    <td>{{ $p->pelanggan->nama ?? 'Guest' }}</td>
                    <td>
                        @if($p->status == 'belum_dibayar')
                            <span class="status-badge status-warning">Belum Dibayar</span>
                        @else
                            <span class="status-badge status-success">Selesai</span>
                        @endif
                    </td>
                    <td class="price">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                    <td>
                        {{ $p->created_at->format('d/m/Y H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        Belum ada pesanan. <a href="{{ route('pesanans.create') }}">Tambah pesanan pertama</a>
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
    .pesanan-container {
        max-width: 1200px;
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

    /* Alert */
    .alert-success {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
        padding: 12px 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        position: relative;
    }

    .alert-close {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        font-size: 24px;
        color: #155724;
        cursor: pointer;
        line-height: 1;
    }

    /* Search */
    .search-box {
        margin-bottom: 20px;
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

    /* Table */
    .table-container {
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        overflow-x: auto;
    }

    .pesanan-table {
        width: 100%;
        border-collapse: collapse;
    }

    .pesanan-table thead {
        background: #f8f9fa;
        border-bottom: 2px solid #ddd;
    }

    .pesanan-table th {
        padding: 12px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        color: #333;
    }

    .pesanan-table td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #333;
    }

    .pesanan-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pesanan-row:hover {
        background: #f8f9fa;
    }

    .text-center {
        text-align: center;
    }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-warning {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffc107;
    }

    .status-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #28a745;
    }

    /* Price */
    .price {
        font-weight: 600;
        color: #28a745;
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
        .pesanan-container {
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

        .pesanan-table {
            min-width: 700px;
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
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('.pesanan-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const searchData = row.getAttribute('data-search');

            if (searchData.includes(searchTerm)) {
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
    });
</script>
@endsection