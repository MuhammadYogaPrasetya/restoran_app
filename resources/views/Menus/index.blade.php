@extends('layouts.app')

@section('content')
<div class="menu-container">
    {{-- Header Section --}}
    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('dashboard') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Daftar Menu</h1>
                <p class="page-subtitle">Kelola menu makanan dan minuman</p>
            </div>
        </div>
        <a href="{{ route('menus.create') }}" class="btn-add">
            <i class="fas fa-plus"></i>
            <span>Tambah Menu</span>
        </a>
    </div>

    {{-- Search and Filter Section --}}
    <div class="filter-section">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Cari menu..." class="search-input">
        </div>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">
                <i class="fas fa-list"></i> Semua
            </button>
            
        </div>
    </div>

    {{-- Stats Summary --}}
    <div class="menu-stats">
        <div class="stat-item">
            <i class="fas fa-utensils"></i>
            <span class="stat-number">{{ $menus->count() }}</span>
            <span class="stat-label">Total Menu</span>
        </div>
       
    </div>

    {{-- Menu Grid --}}
    <div class="menu-grid" id="menuGrid">
        @forelse($menus as $menu)
        <div class="menu-card" data-category="{{ $menu->kategori ?? 'makanan' }}" data-name="{{ strtolower($menu->nama) }}">
            <div class="menu-image">
                @if($menu->foto)
                    <img src="{{ asset(path: 'storage/' . $menu->foto) }}" alt="{{ $menu->nama }}">
                @else
                    <div class="no-image">
                        <i class="fas fa-{{ ($menu->kategori ?? 'makanan') == 'minuman' ? 'coffee' : 'utensils' }}"></i>
                    </div>
                @endif
                
            </div>
            <div class="menu-content">
                <div class="menu-header">
                    <h3 class="menu-name">{{ $menu->nama }}</h3>
                    
                </div>
                @if($menu->deskripsi)
                <p class="menu-description">{{ Str::limit($menu->deskripsi, 80) }}</p>
                @endif
                <div class="menu-footer">
                    <div class="menu-price">
                        <span class="price-label">Harga</span>
                        <span class="price-value">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="menu-actions">
                        <a href="{{ route('menus.edit', $menu->id) }}" class="btn-action btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn-action btn-delete" onclick="confirmDelete('{{ $menu->id }}')" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                        <form id="delete-form-{{ $menu->id }}" action="{{ route('menus.destroy', $menu->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <i class="fas fa-utensils"></i>
            <h3>Belum Ada Menu</h3>
            <p>Tambahkan menu pertama Anda untuk memulai</p>
            <a href="{{ route('menus.create') }}" class="btn-add">
                <i class="fas fa-plus"></i> Tambah Menu
            </a>
        </div>
        @endforelse
    </div>

    {{-- No Results Message --}}
    <div class="no-results" id="noResults" style="display: none;">
        <i class="fas fa-search"></i>
        <h3>Tidak ada hasil</h3>
        <p>Coba kata kunci lain atau ubah filter</p>
    </div>
</div>

<style>
    .menu-container {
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

    /* Filter Section */
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 30px;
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

    /* Menu Stats */
    .menu-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-item {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
    }

    .stat-item i {
        font-size: 32px;
        color: #667eea;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(102, 126, 234, 0.1);
        border-radius: 12px;
    }

    .stat-item .stat-number {
        display: block;
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
    }

    .stat-item .stat-label {
        display: block;
        font-size: 13px;
        color: #64748b;
    }

    /* Menu Grid */
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .menu-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        animation: fadeInUp 0.5s ease;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .menu-image {
        height: 200px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
    }

    .menu-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .menu-card:hover .menu-image img {
        transform: scale(1.1);
    }

    .no-image {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 60px;
        opacity: 0.5;
    }

    .menu-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #667eea;
        font-size: 18px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .menu-content {
        padding: 25px;
    }

    .menu-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 12px;
        gap: 10px;
    }

    .menu-name {
        font-size: 20px;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
        flex: 1;
    }

    .menu-category {
        padding: 4px 12px;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .menu-description {
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .menu-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 20px;
        border-top: 2px solid #f1f5f9;
    }

    .menu-price {
        display: flex;
        flex-direction: column;
    }

    .price-label {
        font-size: 12px;
        color: #94a3b8;
        margin-bottom: 4px;
    }

    .price-value {
        font-size: 20px;
        font-weight: 700;
        color: #10b981;
    }

    .menu-actions {
        display: flex;
        gap: 10px;
    }

    .btn-action {
        width: 38px;
        height: 38px;
        border-radius: 10px;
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

    .btn-edit:hover {
        background: #f59e0b;
        border-color: #f59e0b;
        color: white;
    }

    .btn-delete:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }

    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 80px 20px;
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

        .menu-grid {
            grid-template-columns: 1fr;
        }

        .menu-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const menuCards = document.querySelectorAll('.menu-card');
    const noResults = document.getElementById('noResults');
    const menuGrid = document.getElementById('menuGrid');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        let visibleCount = 0;

        menuCards.forEach(card => {
            const menuName = card.getAttribute('data-name');
            const activeFilter = document.querySelector('.filter-btn.active').getAttribute('data-filter');
            const cardCategory = card.getAttribute('data-category');

            const matchesSearch = menuName.includes(searchTerm);
            const matchesFilter = activeFilter === 'all' || cardCategory === activeFilter;

            if (matchesSearch && matchesFilter) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Show/hide no results message
        if (visibleCount === 0) {
            menuGrid.style.display = 'none';
            noResults.style.display = 'block';
        } else {
            menuGrid.style.display = 'grid';
            noResults.style.display = 'none';
        }
    });

    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');
            const searchTerm = searchInput.value.toLowerCase();
            let visibleCount = 0;

            menuCards.forEach(card => {
                const category = card.getAttribute('data-category');
                const menuName = card.getAttribute('data-name');

                const matchesFilter = filter === 'all' || category === filter;
                const matchesSearch = menuName.includes(searchTerm);

                if (matchesFilter && matchesSearch) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                menuGrid.style.display = 'none';
                noResults.style.display = 'block';
            } else {
                menuGrid.style.display = 'grid';
                noResults.style.display = 'none';
            }
        });
    });

    // Confirm delete
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus menu ini?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endsection