<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPERPUS - Sistem Informasi Perpustakaan')</title>

    {{-- Google Font Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #0d6efd;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f6fa;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #0f1a3a 0%, #1b2b55 100%);
            color: #c8d6e5;
            transition: all 0.3s;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar .logo {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar .logo h5 {
            color: #fff;
            font-weight: 700;
            font-size: 1.25rem;
            margin: 0;
        }

        .sidebar .logo small {
            color: #8395a7;
            font-size: 0.75rem;
        }

        .sidebar .nav {
            padding: 1rem;
            flex: 1;
        }

        .sidebar .nav-link {
            color: #c8d6e5;
            border-radius: 8px;
            margin-bottom: 4px;
            padding: 10px 16px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }

        .sidebar .nav-link i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .sidebar .footer-sidebar {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.75rem;
            color: #8395a7;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
            transition: margin-left 0.3s;
        }

        /* Navbar */
        .navbar-custom {
            background: #fff;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }

        .navbar-custom h6 {
            margin: 0;
            font-weight: 600;
            color: #2c3e50;
        }

        /* Responsif untuk mobile */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -260px;
            }
            .sidebar.show {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
            }
        }

        /* Perbaikan Pagination Bootstrap 5 */
        .pagination {
            margin-bottom: 0;
        }
        
        .pagination .page-link {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 0.9rem;
            padding: 0;
            margin: 0 2px;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #fff;
            font-weight: 600;
        }

        .pagination .page-item:not(.active):not(.disabled) .page-link:hover {
            background-color: #e9ecef;
        }

        .pagination .page-link i {
            font-size: 0.9rem;
        }

    </style>
</head>
<body>

    {{-- Sidebar --}}
    <nav class="sidebar" id="sidebar">
        <div class="logo">
            <h5>SIPERPUS</h5>
            <small>Sistem Perpustakaan</small>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('anggota.index') }}" class="nav-link {{ request()->is('anggota*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Anggota
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('buku.index') }}" class="nav-link {{ request()->is('buku*') ? 'active' : '' }}">
                    <i class="bi bi-book-fill"></i> Buku
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('peminjaman.index') }}" class="nav-link {{ request()->is('peminjaman*') ? 'active' : '' }}">
                    <i class="bi bi-journal-arrow-up"></i> Peminjaman
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                </a>
            </li>
        </ul>
        <div class="footer-sidebar text-center">
            &copy; 2026 SIPERPUS v1.0
        </div>
    </nav>

    {{-- Main Content Area --}}
    <div class="main-content" id="mainContent">
        {{-- Top Navbar --}}
        <div class="navbar-custom d-flex justify-content-between align-items-center">
            <h6>@yield('page_title', 'Dashboard')</h6>
            <button class="btn btn-outline-primary d-md-none" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
        </div>

        {{-- Page Content --}}
        @yield('content')
    </div>

    {{-- Bootstrap 5 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Script untuk mobile sidebar toggle --}}
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>

    {{-- Tambahan script dari child view --}}
    @stack('scripts')
</body>
</html>