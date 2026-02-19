<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Inventory System') }} - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    @stack('styles')

    <style>
        :root {
            --sidebar-width: 250px;
        }

        body {
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand h4 {
            color: #fff;
            margin: 0;
            font-weight: 600;
        }

        .sidebar-brand small {
            color: rgba(255,255,255,0.6);
            font-size: 0.75rem;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
            border-left-color: #3498db;
        }

        .sidebar-nav .nav-link i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-nav .nav-header {
            color: rgba(255,255,255,0.4);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem 1.25rem 0.5rem;
            margin-top: 0.5rem;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .top-navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 0.75rem 1.5rem;
        }

        .user-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #333;
        }

        .user-dropdown .dropdown-toggle::after {
            margin-left: 0.5rem;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3498db, #2c3e50);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            margin-right: 0.75rem;
        }

        .role-badge {
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
            border-radius: 0.25rem;
        }

        .role-badge.admin {
            background-color: #e74c3c;
            color: #fff;
        }

        .role-badge.gudang {
            background-color: #3498db;
            color: #fff;
        }

        .role-badge.pemilik {
            background-color: #27ae60;
            color: #fff;
        }

        .content-wrapper {
            padding: 1.5rem;
        }

        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #eee;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }

        /* Notification Bell Styles */
        .dropdown-menu {
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
        }

        .dropdown-header {
            font-weight: 600;
            color: #333;
        }

        .bi-bell {
            transition: all 0.3s ease;
        }

        .bi-bell.text-warning {
            animation: bell-shake 2s ease-in-out infinite;
        }

        @keyframes bell-shake {
            0%, 100% { transform: rotate(0); }
            10%, 30% { transform: rotate(10deg); }
            20% { transform: rotate(-10deg); }
            40%, 100% { transform: rotate(0); }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4><i class="bi bi-box-seam me-2"></i>Inventory</h4>
            <small>Ridho Logam</small>
        </div>

        <div class="sidebar-nav">
            <ul class="nav flex-column">
                <!-- Dashboard - All Roles -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @auth
                    {{-- ============================================= --}}
                    {{-- MASTER DATA - Admin Only --}}
                    {{-- ============================================= --}}
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-header">Master Data</li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                <i class="bi bi-people"></i>
                                <span>Kelola Users</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
                                <i class="bi bi-truck"></i>
                                <span>Supplier</span>
                            </a>
                        </li>
                    @endif

                    {{-- ============================================= --}}
                    {{-- INVENTORY - Admin & Gudang --}}
                    {{-- ============================================= --}}
                    @if(in_array(Auth::user()->role, ['admin', 'gudang']))
                        <li class="nav-header">Inventory</li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                                <i class="bi bi-box"></i>
                                <span>Data Barang</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('products.scan') ? 'active' : '' }}" href="{{ route('products.scan') }}">
                                <i class="bi bi-upc-scan"></i>
                                <span>Scan Barcode</span>
                            </a>
                        </li>
                    @endif

                    {{-- ============================================= --}}
                    {{-- DATA BARANG - Pemilik (Read-Only View) --}}
                    {{-- ============================================= --}}
                    @if(Auth::user()->role === 'pemilik')
                        <li class="nav-header">Inventory</li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('products.view') ? 'active' : '' }}" href="{{ route('products.view') }}">
                                <i class="bi bi-box"></i>
                                <span>Data Barang</span>
                            </a>
                        </li>
                    @endif

                    {{-- ============================================= --}}
                    {{-- TRANSACTIONS - Admin & Gudang --}}
                    {{-- ============================================= --}}
                    @if(in_array(Auth::user()->role, ['admin', 'gudang']))
                        <li class="nav-header">Transaksi</li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('transactions.incoming') ? 'active' : '' }}" href="{{ route('transactions.incoming') }}">
                                <i class="bi bi-box-arrow-in-down"></i>
                                <span>Barang Masuk</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('transactions.outgoing') ? 'active' : '' }}" href="{{ route('transactions.outgoing') }}">
                                <i class="bi bi-box-arrow-up"></i>
                                <span>Barang Keluar</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('transactions.index') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                                <i class="bi bi-clock-history"></i>
                                <span>Riwayat Transaksi</span>
                            </a>
                        </li>
                    @endif

                    {{-- ============================================= --}}
                    {{-- REPORTS - Admin & Pemilik --}}
                    {{-- ============================================= --}}
                    @if(in_array(Auth::user()->role, ['admin', 'pemilik']))
                        <li class="nav-header">Laporan</li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                <i class="bi bi-file-earmark-bar-graph"></i>
                                <span>Laporan</span>
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-link d-md-none me-2" id="sidebarToggle">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>

            @auth
                <div class="d-flex align-items-center">
                    {{-- Notification Bell --}}
                    @php
                        $lowStockItems = \App\Models\Product::where('stock', '<=', 10)->orderBy('stock')->get();
                        $lowStockCount = $lowStockItems->count();
                        $outOfStockCount = $lowStockItems->where('stock', 0)->count();
                    @endphp
                    <div class="dropdown me-3">
                        <a href="#" class="position-relative text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
                            <i class="bi bi-bell fs-5 {{ $lowStockCount > 0 ? 'text-warning' : 'text-secondary' }}"></i>
                            @if($lowStockCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                    {{ $lowStockCount > 99 ? '99+' : $lowStockCount }}
                                </span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow" style="width: 320px; max-height: 400px; overflow-y: auto;">
                            <div class="dropdown-header d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-bell me-1"></i>Notifikasi</span>
                                @if($lowStockCount > 0)
                                    <span class="badge bg-warning text-dark">{{ $lowStockCount }} peringatan</span>
                                @endif
                            </div>
                            <div class="dropdown-divider"></div>

                            @if($lowStockCount > 0)
                                @if($outOfStockCount > 0)
                                    <div class="px-3 py-2 bg-danger bg-opacity-10">
                                        <small class="text-danger fw-bold">
                                            <i class="bi bi-exclamation-octagon me-1"></i>{{ $outOfStockCount }} barang HABIS!
                                        </small>
                                    </div>
                                @endif

                                @foreach($lowStockItems->take(8) as $item)
                                    <a href="{{ route('products.show', $item->id) }}" class="dropdown-item py-2 {{ $item->stock == 0 ? 'bg-danger bg-opacity-10' : '' }}">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-semibold text-truncate" style="max-width: 180px;">{{ $item->name }}</div>
                                                <small class="text-muted">{{ $item->barcode }}</small>
                                            </div>
                                            <div class="text-end">
                                                @if($item->stock == 0)
                                                    <span class="badge bg-danger">HABIS</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">{{ $item->stock }} {{ $item->unit }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                @endforeach

                                @if($lowStockCount > 8)
                                    <div class="dropdown-divider"></div>
                                    <a href="{{ route('reports.stock') }}?stock_status=low" class="dropdown-item text-center text-primary">
                                        <small>Lihat semua {{ $lowStockCount }} barang</small>
                                    </a>
                                @endif

                                @if(in_array(Auth::user()->role, ['admin', 'gudang']))
                                    <div class="dropdown-divider"></div>
                                    <a href="{{ route('transactions.incoming') }}" class="dropdown-item text-center text-success">
                                        <i class="bi bi-plus-circle me-1"></i>Tambah Stok Barang
                                    </a>
                                @endif
                            @else
                                <div class="px-3 py-4 text-center text-muted">
                                    <i class="bi bi-check-circle text-success fs-1 d-block mb-2"></i>
                                    <span>Semua stok dalam kondisi baik</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- User Dropdown --}}
                    <div class="user-dropdown dropdown">
                        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="d-none d-sm-block">
                                <div class="fw-semibold">Halo, {{ Auth::user()->name }}</div>
                                <span class="role-badge {{ Auth::user()->role }}">{{ Auth::user()->role_label }}</span>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="dropdown-header">
                            <strong>{{ Auth::user()->name }}</strong><br>
                            <small class="text-muted">{{ Auth::user()->email }}</small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                    </div>
                </div>
            @endauth
        </nav>

        <!-- Page Content -->
        <div class="content-wrapper">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebarToggle');

            if (window.innerWidth <= 768 &&
                !sidebar.contains(e.target) &&
                !toggle.contains(e.target) &&
                sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
