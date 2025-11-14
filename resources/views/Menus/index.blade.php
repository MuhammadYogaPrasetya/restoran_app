@extends('layouts.app')

@section('content')
<div class="menu-container">
    {{-- Header Section --}}
    <div class="page-header">
        <div>
            <h1>Daftar Menu</h1>
            <p>{{ $menus->count() }} menu tersedia</p>
        </div>
        <a href="{{ route('menus.create') }}" class="btn-add">+ Tambah Menu</a>
         <a href="{{ route('dashboard') }}" class="btn-add">dashboard</a>
    </div>
    

    {{-- Search Section --}}
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Cari menu...">
    </div>

    {{-- Menu Table/List --}}
    <div class="menu-list" id="menuGrid">
        @forelse($menus as $menu)
        <div class="menu-item" data-name="{{ strtolower($menu->nama) }}">
            <div class="menu-info">
                <h3>{{ $menu->nama }}</h3>
                @if($menu->deskripsi)
                <p>{{ Str::limit($menu->deskripsi, 80) }}</p>
                @endif
                <span class="price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
            </div>
            <div class="menu-actions">
                <a href="{{ route('menus.edit', $menu->id) }}" class="btn-edit">Edit</a>
                <button class="btn-delete" onclick="confirmDelete('{{ $menu->id }}')">Hapus</button>
                <form id="delete-form-{{ $menu->id }}" action="{{ route('menus.destroy', $menu->id) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <p>Belum ada menu. <a href="{{ route('menus.create') }}">Tambah menu pertama</a></p>
        </div>
        @endforelse
    </div>

    {{-- No Results Message --}}
    <div class="no-results" id="noResults" style="display: none;">
        <p>Tidak ada hasil ditemukan</p>
    </div>
</div>

<style>
    .menu-container {
        max-width: 1000px;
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
        background: #0678ad;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 4px;
        font-weight: 500;
    }

    .btn-add:hover {
        background: #0b4180;
        color: white;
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

    /* Menu List */
    .menu-list {
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .menu-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        border-bottom: 1px solid #eee;
    }

    .menu-item:last-child {
        border-bottom: none;
    }

    .menu-item:hover {
        background: #f8f9fa;
    }

    .menu-info h3 {
        margin: 0 0 5px 0;
        font-size: 16px;
        color: #333;
    }

    .menu-info p {
        margin: 0 0 8px 0;
        color: #666;
        font-size: 13px;
    }

    .price {
        color: #4428a7;
        font-weight: 600;
        font-size: 15px;
    }

    .menu-actions {
        display: flex;
        gap: 10px;
    }

    .btn-edit,
    .btn-delete {
        padding: 6px 16px;
        border: 1px solid #ddd;
        background: white;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        text-decoration: none;
        color: #333;
    }

    .btn-edit:hover {
        background: #ffc107;
        border-color: #ffc107;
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
        .menu-container {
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

        .menu-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .menu-actions {
            width: 100%;
        }

        .btn-edit,
        .btn-delete {
            flex: 1;
        }
    }
</style>

<script>
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const menuItems = document.querySelectorAll('.menu-item');
    const noResults = document.getElementById('noResults');
    const menuGrid = document.getElementById('menuGrid');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        let visibleCount = 0;

        menuItems.forEach(item => {
            const menuName = item.getAttribute('data-name');

            if (menuName.includes(searchTerm)) {
                item.style.display = 'flex';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        // Show/hide no results message
        if (visibleCount === 0 && searchTerm !== '') {
            menuGrid.style.display = 'none';
            noResults.style.display = 'block';
        } else {
            menuGrid.style.display = 'block';
            noResults.style.display = 'none';
        }
    });

    // Confirm delete
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus menu ini?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endsection