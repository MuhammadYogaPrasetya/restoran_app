@extends('layouts.app')

@section('content')
<div class="dashboard-container">
    {{-- Welcome Section --}}
    <div class="welcome-banner">
        <div>
            <h1 class="welcome-title">Selamat Datang, {{ auth()->user()->name }}!</h1>
            <p class="welcome-subtitle">{{ ucfirst(auth()->user()->role) }} • {{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="stats-grid">
        @if(auth()->user()->role === 'administrator')
            <div class="stat-card">
                <i class="fas fa-utensils stat-icon"></i>
                <div>
                    <h3 class="stat-value">{{ \App\Models\Menu::count() }}</h3>
                    <p class="stat-label">Total Menu</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-chair stat-icon"></i>
                <div>
                    <h3 class="stat-value">{{ \App\Models\Meja::count() }}</h3>
                    <p class="stat-label">Total Meja</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-users stat-icon"></i>
                <div>
                    <h3 class="stat-value">{{ \App\Models\User::count() }}</h3>
                    <p class="stat-label">Total User</p>
                </div>
            </div>
        @endif

        @if(auth()->user()->role === 'waiter')
            <div class="stat-card">
                <i class="fas fa-clipboard-list stat-icon"></i>
                <div>
                    <h3 class="stat-value">{{ \App\Models\Pesanan::where('status', 'belum_dibayar')->count() }}</h3>
                    <p class="stat-label">Pesanan Pending</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle stat-icon"></i>
                <div>
                    <h3 class="stat-value">{{ \App\Models\Pesanan::where('status', 'sudah_dibayar')->whereDate('created_at', today())->count() }}</h3>
                    <p class="stat-label">Selesai Hari Ini</p>
                </div>
            </div>
        @endif

        @if(auth()->user()->role === 'kasir')
            <div class="stat-card">
                <i class="fas fa-receipt stat-icon"></i>
                <div>
                    <h3 class="stat-value">{{ \App\Models\Transaksi::whereDate('created_at', today())->count() }}</h3>
                    <p class="stat-label">Transaksi Hari Ini</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-money-bill-wave stat-icon"></i>
                <div>
                    <h3 class="stat-value">Rp {{ number_format(\App\Models\Transaksi::whereDate('created_at', today())->sum('total'), 0, ',', '.') }}</h3>
                    <p class="stat-label">Pendapatan Hari Ini</p>
                </div>
            </div>
        @endif

        @if(auth()->user()->role === 'owner')
            <div class="stat-card">
                <i class="fas fa-chart-line stat-icon"></i>
                <div>
                    <h3 class="stat-value">Rp {{ number_format(\App\Models\Transaksi::whereMonth('created_at', now()->month)->sum('total'), 0, ',', '.') }}</h3>
                    <p class="stat-label">Pendapatan Bulan Ini</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-receipt stat-icon"></i>
                <div>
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
                    <i class="fas fa-utensils"></i>
                    <h3>Kelola Menu</h3>
                </a>
                <a href="{{ route('mejas.index') }}" class="action-card">
                    <i class="fas fa-chair"></i>
                    <h3>Kelola Meja</h3>
                </a>
            @endif

            @if(auth()->user()->role === 'waiter')
                <a href="{{ route('menus.index') }}" class="action-card">
                    <i class="fas fa-utensils"></i>
                    <h3>Lihat Menu</h3>
                </a>
                <a href="{{ route('pesanans.index') }}" class="action-card">
                    <i class="fas fa-clipboard-list"></i>
                    <h3>Kelola Pesanan</h3>
                </a>
                <a href="{{ route('laporan.index') }}" class="action-card">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Lihat Laporan</h3>
                </a>
            @endif

            @if(auth()->user()->role === 'kasir')
                <a href="{{ route('transaksis.index') }}" class="action-card">
                    <i class="fas fa-cash-register"></i>
                    <h3>Kelola Transaksi</h3>
                </a>
                <a href="{{ route('laporan.index') }}" class="action-card">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Lihat Laporan</h3>
                </a>
            @endif

            @if(auth()->user()->role === 'owner')
                <a href="{{ route('laporan.index') }}" class="action-card">
                    <i class="fas fa-chart-bar"></i>
                    <h3>Lihat Laporan</h3>
                </a>
            @endif
        </div>
    </div>
</div>

<style>
    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Welcome Banner */
    .welcome-banner {
        background: #0b93bd;
        color: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .welcome-title {
        font-size: 24px;
        font-weight: 600;
        margin: 0 0 8px 0;
    }

    .welcome-subtitle {
        font-size: 14px;
        opacity: 0.9;
        margin: 0;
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
        padding: 24px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        font-size: 32px;
        color: #107fb3;
    }

    .stat-value {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 4px 0;
    }

    .stat-label {
        font-size: 14px;
        color: #64748b;
        margin: 0;
    }

    /* Quick Actions */
    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 16px;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }

    .action-card {
        background: white;
        padding: 24px;
        border-radius: 12px;
        text-decoration: none;
        color: #1e293b;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: all 0.2s;
        text-align: center;
    }

    .action-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    .action-card i {
        font-size: 32px;
        color: #088fb1;
        margin-bottom: 12px;
    }

    .action-card h3 {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 16px;
        }

        .welcome-banner {
            padding: 20px;
        }

        .welcome-title {
            font-size: 20px;
        }

        .stats-grid,
        .actions-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection