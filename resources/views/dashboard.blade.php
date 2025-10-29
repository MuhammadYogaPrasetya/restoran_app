@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    {{-- Welcome Section --}}
    <div class="welcome-banner">
        <div class="welcome-content">
            <h1 class="welcome-title">Selamat Datang Kembali! 👋</h1>
            <p class="welcome-subtitle">{{ auth()->user()->name }} • <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span></p>
            <p class="welcome-date">{{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
        </div>
        <div class="welcome-illustration">
            <i class="fas fa-store-alt"></i>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="stats-grid">
        @if(auth()->user()->role === 'administrator')
            <div class="stat-card stat-primary">
                <div class="stat-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ \App\Models\Menu::count() }}</h3>
                    <p class="stat-label">Total Menu</p>
                </div>
            </div>
            <div class="stat-card stat-success">
                <div class="stat-icon">
                    <i class="fas fa-chair"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ \App\Models\Meja::count() }}</h3>
                    <p class="stat-label">Total Meja</p>
                </div>
            </div>
            <div class="stat-card stat-warning">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ \App\Models\User::count() }}</h3>
                    <p class="stat-label">Total User</p>
                </div>
            </div>
        @endif

        @if(auth()->user()->role === 'waiter')
            <div class="stat-card stat-primary">
                <div class="stat-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ \App\Models\Pesanan::where('status', 'belum_dibayar')->count() }}</h3>
                    <p class="stat-label">Pesanan Pending</p>
                </div>
            </div>
            <div class="stat-card stat-success">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ \App\Models\Pesanan::where('status', 'sudah_dibayar')->whereDate('created_at', today())->count() }}</h3>
                    <p class="stat-label">Selesai Hari Ini</p>
                </div>
            </div>
        @endif

        @if(auth()->user()->role === 'kasir')
            <div class="stat-card stat-primary">
                <div class="stat-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ \App\Models\Transaksi::whereDate('created_at', today())->count() }}</h3>
                    <p class="stat-label">Transaksi Hari Ini</p>
                </div>
            </div>
            <div class="stat-card stat-success">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">Rp {{ number_format(\App\Models\Transaksi::whereDate('created_at', today())->sum('total'), 0, ',', '.') }}</h3>
                    <p class="stat-label">Pendapatan Hari Ini</p>
                </div>
            </div>
        @endif

        @if(auth()->user()->role === 'owner')
            <div class="stat-card stat-primary">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">Rp {{ number_format(\App\Models\Transaksi::whereMonth('created_at', now()->month)->sum('total'), 0, ',', '.') }}</h3>
                    <p class="stat-label">Pendapatan Bulan Ini</p>
                </div>
            </div>
            <div class="stat-card stat-success">
                <div class="stat-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="stat-info">
                    <h3 class="stat-value">{{ \App\Models\Transaksi::whereMonth('created_at', now()->month)->count() }}</h3>
                    <p class="stat-label">Total Transaksi</p>
                </div>
            </div>
        @endif
    </div>

    {{-- Quick Actions --}}
    <div class="quick-actions-section">
        <h2 class="section-title">Menu Cepat</h2>
        <div class="actions-grid">
            @if(auth()->user()->role === 'administrator')
                <a href="{{ route('menus.index') }}" class="action-card">
                    <div class="action-icon bg-primary">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="action-title">Kelola Menu</h3>
                    <p class="action-description">Tambah, edit, dan hapus menu makanan & minuman</p>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
                <a href="{{ route('mejas.index') }}" class="action-card">
                    <div class="action-icon bg-success">
                        <i class="fas fa-chair"></i>
                    </div>
                    <h3 class="action-title">Kelola Meja</h3>
                    <p class="action-description">Atur dan monitor status meja restoran</p>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            @endif

            @if(auth()->user()->role === 'waiter')
                <a href="{{ route('menus.index') }}" class="action-card">
                    <div class="action-icon bg-primary">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="action-title">Lihat Menu</h3>
                    <p class="action-description">Browse daftar menu untuk pesanan</p>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
                <a href="{{ route('pesanans.index') }}" class="action-card">
                    <div class="action-icon bg-warning">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3 class="action-title">Kelola Pesanan</h3>
                    <p class="action-description">Buat dan kelola pesanan pelanggan</p>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
                <a href="{{ route('laporan.index') }}" class="action-card">
                    <div class="action-icon bg-info">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="action-title">Lihat Laporan</h3>
                    <p class="action-description">Analisis performa dan statistik bisnis</p>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            @endif

            @if(auth()->user()->role === 'kasir')
                <a href="{{ route('transaksis.index') }}" class="action-card">
                    <div class="action-icon bg-success">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <h3 class="action-title">Kelola Transaksi</h3>
                    <p class="action-description">Proses pembayaran dan cetak struk</p>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
                <a href="{{ route('laporan.index') }}" class="action-card">
                    <div class="action-icon bg-info">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="action-title">Lihat Laporan</h3>
                    <p class="action-description">Analisis performa dan statistik bisnis</p>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            @endif

            @if(auth()->user()->role === 'owner')
                <a href="{{ route('laporan.index') }}" class="action-card">
                    <div class="action-icon bg-info">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="action-title">Lihat Laporan</h3>
                    <p class="action-description">Analisis performa dan statistik bisnis</p>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            @endif
        </div>
    </div>
</div>

<style>
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 30px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
    }

    .welcome-title {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .welcome-subtitle {
        font-size: 18px;
        opacity: 0.95;
        margin-bottom: 5px;
    }

    .role-badge {
        background: rgba(255, 255, 255, 0.2);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
    }

    .welcome-date {
        font-size: 14px;
        opacity: 0.8;
    }

    .welcome-illustration {
        font-size: 100px;
        opacity: 0.2;
        position: relative;
        z-index: 0;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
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
        border: 2px solid transparent;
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

    /* Quick Actions */
    .quick-actions-section {
        margin-top: 40px;
    }

    .section-title {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .action-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        text-decoration: none;
        color: inherit;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: 2px solid transparent;
    }

    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        border-color: #667eea;
    }

    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .action-card:hover::before {
        opacity: 1;
    }

    .action-icon {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        margin-bottom: 20px;
    }

    .action-icon.bg-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .action-icon.bg-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .action-icon.bg-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .action-icon.bg-info {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .action-title {
        font-size: 20px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 10px;
    }

    .action-description {
        font-size: 14px;
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .action-arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #667eea;
        transition: all 0.3s ease;
    }

    .action-card:hover .action-arrow {
        background: #667eea;
        color: white;
        transform: translateX(5px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .welcome-banner {
            padding: 30px 20px;
            flex-direction: column;
            text-align: center;
        }

        .welcome-illustration {
            font-size: 60px;
            margin-top: 20px;
        }

        .welcome-title {
            font-size: 24px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .actions-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection