<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Aplikasi Kasir') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 0;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 20px;
            background: #34495e;
            border-bottom: 1px solid #404d5b;
        }

        .user-info h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #fff;
        }

        .user-role {
            display: inline-block;
            padding: 3px 10px;
            background: #3498db;
            border-radius: 3px;
            font-size: 12px;
            color: #fff;
            text-transform: capitalize;
        }

        .sidebar-menu {
            padding: 15px 0;
        }

        .menu-section {
            margin-bottom: 20px;
            padding: 0 10px;
        }

        .menu-section-title {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            color: #95a5a6;
            padding: 5px 10px;
            margin-bottom: 5px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin: 2px 0;
            color: #ecf0f1;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.2s;
            font-size: 14px;
        }

        .sidebar a:hover {
            background: #34495e;
            color: #fff;
        }

        .sidebar a.active {
            background: #3498db;
            color: #fff;
        }

        .sidebar a i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .logout-section {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px;
            background: #1a252f;
            border-top: 1px solid #404d5b;
        }

        .btn-logout {
            width: 100%;
            padding: 10px;
            background: #c0392b;
            border: none;
            color: #fff;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: #e74c3c;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                transform: translateX(-100%);
            }

            .sidebar.active {
                width: 250px;
                transform: translateX(0);
                z-index: 1000;
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block !important;
            }
        }

        .mobile-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 999;
            background: #3498db;
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }

        .sidebar-overlay.active {
            display: block;
        }
    </style>
</head>
<body>
    {{-- Mobile Toggle --}}
    <button class="mobile-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    {{-- Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    {{-- Sidebar --}}
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="user-info">
                <h4>{{ auth()->user()->name }}</h4>
                <span class="user-role">{{ auth()->user()->role }}</span>
            </div>
        </div>

        <div class="sidebar-menu">
            {{-- Menu untuk Administrator --}}
            @if (auth()->user()->role == 'administrator')
                <div class="menu-section">
                    <div class="menu-section-title">Management</div>
                    <a href="{{ route('menus.index') }}">
                        <i class="fas fa-utensils"></i>
                        <span>Kelola Menu</span>
                    </a>
                    <a href="{{ route('mejas.index') }}">
                        <i class="fas fa-chair"></i>
                        <span>Kelola Meja</span>
                    </a>
                </div>
            @endif

            {{-- Menu untuk Waiter --}}
            @if (auth()->user()->role == 'waiter')
                <div class="menu-section">
                    <div class="menu-section-title">Layanan</div>
                    <a href="{{ route('menus.index') }}">
                        <i class="fas fa-utensils"></i>
                        <span>Menu Makanan</span>
                    </a>
                    <a href="{{ route('pesanans.index') }}">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Kelola Pesanan</span>
                    </a>
                    <a href="{{ route('laporan.index') }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Laporan</span>
                    </a>
                </div>
            @endif

            {{-- Menu untuk Kasir --}}
            @if (auth()->user()->role == 'kasir')
                <div class="menu-section">
                    <div class="menu-section-title">Keuangan</div>
                    <a href="{{ route('transaksis.index') }}">
                        <i class="fas fa-cash-register"></i>
                        <span>Kelola Transaksi</span>
                    </a>
                    <a href="{{ route('laporan.index') }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Laporan</span>
                    </a>
                </div>
            @endif

            {{-- Menu untuk Owner --}}
            @if (auth()->user()->role == 'owner')
                <div class="menu-section">
                    <div class="menu-section-title">Analytics</div>
                    <a href="{{ route('laporan.index') }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Laporan</span>
                    </a>
                </div>
            @endif
        </div>

        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="main-content">
        @yield('content')
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar for mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        // Active menu highlighting
        const currentPath = window.location.pathname;
        document.querySelectorAll('.sidebar a').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>