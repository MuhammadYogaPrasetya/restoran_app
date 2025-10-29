<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Aplikasi Kasir') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --sidebar-bg: #1e1b4b;
            --sidebar-hover: #312e81;
            --content-bg: #f1f5f9;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--content-bg);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #0f172a 100%);
            color: white;
            padding: 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 30px 25px;
            background: rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .user-info h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #fff;
        }

        .user-role {
            display: inline-block;
            padding: 4px 12px;
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid var(--primary);
            border-radius: 20px;
            font-size: 12px;
            color: #a5b4fc;
            text-transform: capitalize;
        }

        .sidebar-menu {
            padding: 20px 0;
            overflow-y: auto;
            height: calc(100vh - 200px);
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }

        .menu-section {
            margin-bottom: 25px;
            padding: 0 15px;
        }

        .menu-section-title {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            padding: 0 10px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 18px;
            margin: 4px 0;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar a:hover {
            background: var(--sidebar-hover);
            color: #fff;
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        .sidebar a.active {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        .sidebar a i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        .logout-section {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-logout {
            width: 100%;
            padding: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            color: #fca5a5;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .content-header {
            margin-bottom: 30px;
        }

        .content-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
            font-size: 14px;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }

            .sidebar-header {
                padding: 20px 10px;
            }

            .user-info,
            .menu-section-title,
            .sidebar a span {
                display: none;
            }

            .user-avatar {
                width: 40px;
                height: 40px;
                margin: 0 auto;
            }

            .user-role {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 14px;
            }

            .sidebar a i {
                margin: 0;
            }

            .logout-section {
                padding: 15px 10px;
            }

            .btn-logout {
                font-size: 0;
                padding: 12px;
            }

            .btn-logout::before {
                content: '\f2f5';
                font-family: 'Font Awesome 6 Free';
                font-weight: 900;
                font-size: 16px;
            }

            .main-content {
                margin-left: 70px;
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 0;
                transform: translateX(-100%);
            }

            .sidebar.active {
                width: 280px;
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 999;
                background: var(--primary);
                color: white;
                border: none;
                width: 45px;
                height: 45px;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
            }
        }

        .mobile-toggle {
            display: none;
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .main-content > * {
            animation: slideIn 0.5s ease;
        }
    </style>
</head>
<body>
    {{-- Mobile Toggle --}}
    <button class="mobile-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    {{-- Sidebar --}}
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="user-profile">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="user-info">
                    <h4>{{ auth()->user()->name }}</h4>
                    <span class="user-role">{{ auth()->user()->role }}</span>
                </div>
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
                        <span>Laporan & Statistik</span>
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
                        <span>Laporan & Statistik</span>
                    </a>
                </div>
            @endif

            {{-- Menu untuk Owner --}}
            @if (auth()->user()->role == 'owner')
                <div class="menu-section">
                    <div class="menu-section-title">Analytics</div>
                    <a href="{{ route('laporan.index') }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Laporan & Statistik</span>
                    </a>
                </div>
            @endif
        </div>

        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-logout">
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
            document.getElementById('sidebar').classList.toggle('active');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.mobile-toggle');
            
            if (window.innerWidth <= 576) {
                if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });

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