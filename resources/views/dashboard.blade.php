@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid">
    {{-- Welcome Card --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">Selamat Datang, {{ $user->name }}!</h4>
                            <p class="mb-0 opacity-75">
                                Anda login sebagai <strong>{{ $user->role_label }}</strong>
                                @if($user->isAdmin())
                                    - Anda memiliki akses penuh ke semua fitur sistem.
                                @elseif($user->isGudang())
                                    - Anda dapat mengelola data barang dan transaksi.
                                @elseif($user->isPemilik())
                                    - Anda dapat melihat data barang dan laporan.
                                @endif
                            </p>
                        </div>
                        <div class="d-none d-md-block">
                            <i class="bi bi-box-seam" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================= --}}
    {{-- ADMIN VIEW --}}
    {{-- ============================================= --}}
    @if($user->isAdmin())
    {{-- Stats Cards Row 1 --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-uppercase text-muted mb-1">Total Users</div>
                            <div class="h4 mb-0 fw-bold">{{ number_format($totalUsers ?? 0) }}</div>
                        </div>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-people text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('users.index') }}" class="text-decoration-none small">
                        Kelola Users <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-uppercase text-muted mb-1">Total Barang</div>
                            <div class="h4 mb-0 fw-bold">{{ number_format($totalProducts ?? 0) }}</div>
                            <small class="text-muted">{{ number_format($totalStock ?? 0) }} unit stok</small>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="bi bi-box-seam text-success fs-4"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('products.index') }}" class="text-decoration-none small">
                        Kelola Barang <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-uppercase text-muted mb-1">Stok Menipis</div>
                            <div class="h4 mb-0 fw-bold text-warning">{{ number_format($lowStockProducts ?? 0) }}</div>
                            <small class="text-danger">{{ $outOfStockProducts ?? 0 }} habis</small>
                        </div>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('reports.stock') }}?stock_status=low" class="text-decoration-none small text-warning">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-uppercase text-muted mb-1">Total Transaksi</div>
                            <div class="h4 mb-0 fw-bold">{{ number_format($totalTransactions ?? 0) }}</div>
                        </div>
                        <div class="rounded-circle bg-info bg-opacity-10 p-3">
                            <i class="bi bi-receipt text-info fs-4"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('transactions.index') }}" class="text-decoration-none small">
                        Riwayat Transaksi <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Today's Activity --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Barang Masuk Hari Ini</h6>
                            <h2 class="mb-0">+{{ number_format($todayIncoming ?? 0) }} <small class="fs-6">unit</small></h2>
                            <small class="text-white-50">{{ $todayIncomingCount ?? 0 }} transaksi</small>
                        </div>
                        <i class="bi bi-box-arrow-in-down fs-1 opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('transactions.incoming') }}" class="text-white text-decoration-none small">
                        Input Barang Masuk <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Barang Keluar Hari Ini</h6>
                            <h2 class="mb-0">-{{ number_format($todayOutgoing ?? 0) }} <small class="fs-6">unit</small></h2>
                            <small class="text-white-50">{{ $todayOutgoingCount ?? 0 }} transaksi</small>
                        </div>
                        <i class="bi bi-box-arrow-up fs-1 opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('transactions.outgoing') }}" class="text-white text-decoration-none small">
                        Input Barang Keluar <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tables Row --}}
    <div class="row">
        {{-- Recent Transactions --}}
        <div class="col-lg-7 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i>Transaksi Terbaru</span>
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Waktu</th>
                                    <th>Barang</th>
                                    <th>Jenis</th>
                                    <th class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTransactions ?? [] as $trx)
                                <tr>
                                    <td>
                                        <small>{{ $trx->created_at->format('d/m H:i') }}</small>
                                    </td>
                                    <td>{{ Str::limit($trx->product->name ?? '-', 25) }}</td>
                                    <td>
                                        @if($trx->type == 'in')
                                            <span class="badge bg-success">Masuk</span>
                                        @else
                                            <span class="badge bg-danger">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($trx->type == 'in')
                                            <span class="text-success">+{{ $trx->quantity }}</span>
                                        @else
                                            <span class="text-danger">-{{ $trx->quantity }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada transaksi
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="col-lg-5 mb-4">
            <div class="card h-100">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-exclamation-triangle me-2"></i>Stok Menipis</span>
                    <a href="{{ route('reports.stock') }}?stock_status=low" class="btn btn-sm btn-dark">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th class="text-center">Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStockItems ?? [] as $item)
                                <tr>
                                    <td>{{ Str::limit($item->name, 20) }}</td>
                                    <td class="text-center">
                                        @if($item->stock == 0)
                                            <span class="badge bg-danger">Habis</span>
                                        @else
                                            <span class="badge bg-warning text-dark">{{ $item->stock }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('transactions.incoming') }}?barcode={{ $item->barcode }}" class="btn btn-sm btn-success" title="Tambah Stok">
                                            <i class="bi bi-plus"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        <i class="bi bi-check-circle text-success fs-1 d-block mb-2"></i>
                                        Semua stok aman
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ============================================= --}}
    {{-- GUDANG VIEW --}}
    {{-- ============================================= --}}
    @if($user->isGudang())
    {{-- Stats Cards --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-uppercase text-muted mb-1">Total Barang</div>
                            <div class="h4 mb-0 fw-bold">{{ number_format($totalProducts ?? 0) }}</div>
                            <small class="text-muted">{{ number_format($totalStock ?? 0) }} unit</small>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="bi bi-box-seam text-success fs-4"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('products.index') }}" class="text-decoration-none small">
                        Kelola Barang <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-uppercase text-muted mb-1">Stok Menipis</div>
                            <div class="h4 mb-0 fw-bold text-warning">{{ number_format($lowStockProducts ?? 0) }}</div>
                            <small class="text-danger">{{ $outOfStockProducts ?? 0 }} habis</small>
                        </div>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small mb-1">Masuk Hari Ini</div>
                            <div class="h4 mb-0 fw-bold">+{{ number_format($todayIncoming ?? 0) }}</div>
                            <small class="text-white-50">{{ $todayIncomingCount ?? 0 }} transaksi</small>
                        </div>
                        <i class="bi bi-box-arrow-in-down fs-2 opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('transactions.incoming') }}" class="text-white text-decoration-none small">
                        Input Masuk <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small mb-1">Keluar Hari Ini</div>
                            <div class="h4 mb-0 fw-bold">-{{ number_format($todayOutgoing ?? 0) }}</div>
                            <small class="text-white-50">{{ $todayOutgoingCount ?? 0 }} transaksi</small>
                        </div>
                        <i class="bi bi-box-arrow-up fs-2 opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('transactions.outgoing') }}" class="text-white text-decoration-none small">
                        Input Keluar <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tables Row --}}
    <div class="row">
        {{-- Recent Transactions --}}
        <div class="col-lg-7 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i>Transaksi Terbaru</span>
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Waktu</th>
                                    <th>Barang</th>
                                    <th>Jenis</th>
                                    <th class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTransactions ?? [] as $trx)
                                <tr>
                                    <td><small>{{ $trx->created_at->format('d/m H:i') }}</small></td>
                                    <td>{{ Str::limit($trx->product->name ?? '-', 25) }}</td>
                                    <td>
                                        @if($trx->type == 'in')
                                            <span class="badge bg-success">Masuk</span>
                                        @else
                                            <span class="badge bg-danger">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($trx->type == 'in')
                                            <span class="text-success">+{{ $trx->quantity }}</span>
                                        @else
                                            <span class="text-danger">-{{ $trx->quantity }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="col-lg-5 mb-4">
            <div class="card h-100">
                <div class="card-header bg-warning text-dark">
                    <i class="bi bi-exclamation-triangle me-2"></i>Stok Menipis
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th class="text-center">Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStockItems ?? [] as $item)
                                <tr>
                                    <td>{{ Str::limit($item->name, 20) }}</td>
                                    <td class="text-center">
                                        @if($item->stock == 0)
                                            <span class="badge bg-danger">Habis</span>
                                        @else
                                            <span class="badge bg-warning text-dark">{{ $item->stock }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('transactions.incoming') }}?barcode={{ $item->barcode }}" class="btn btn-sm btn-success">
                                            <i class="bi bi-plus"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Semua stok aman</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ============================================= --}}
    {{-- PEMILIK VIEW --}}
    {{-- ============================================= --}}
    @if($user->isPemilik())
    {{-- Stats Cards --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-uppercase text-muted mb-1">Total Barang</div>
                            <div class="h4 mb-0 fw-bold">{{ number_format($totalProducts ?? 0) }}</div>
                        </div>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-box-seam text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0">
                    <a href="{{ route('products.view') }}" class="text-decoration-none small">
                        Lihat Barang <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-uppercase text-muted mb-1">Total Stok</div>
                            <div class="h4 mb-0 fw-bold">{{ number_format($totalStock ?? 0) }}</div>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="bi bi-archive text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-uppercase text-muted mb-1">Stok Menipis</div>
                            <div class="h4 mb-0 fw-bold text-warning">{{ number_format($lowStockProducts ?? 0) }}</div>
                            <small class="text-danger">{{ $outOfStockProducts ?? 0 }} habis</small>
                        </div>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs text-uppercase text-muted mb-1">Nilai Inventaris</div>
                            <div class="h5 mb-0 fw-bold">Rp {{ number_format($totalValue ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="rounded-circle bg-info bg-opacity-10 p-3">
                            <i class="bi bi-currency-dollar text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Monthly Activity --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-success bg-opacity-10 h-100">
                <div class="card-body text-center py-4">
                    <i class="bi bi-box-arrow-in-down text-success" style="font-size: 3rem;"></i>
                    <h3 class="text-success mt-2 mb-0">+{{ number_format($monthIncoming ?? 0) }}</h3>
                    <p class="text-muted mb-0">Barang Masuk Bulan Ini</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-danger bg-opacity-10 h-100">
                <div class="card-body text-center py-4">
                    <i class="bi bi-box-arrow-up text-danger" style="font-size: 3rem;"></i>
                    <h3 class="text-danger mt-2 mb-0">-{{ number_format($monthOutgoing ?? 0) }}</h3>
                    <p class="text-muted mb-0">Barang Keluar Bulan Ini</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body text-center py-4">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-4 mb-3">
                        <i class="bi bi-file-earmark-bar-graph text-success fs-1"></i>
                    </div>
                    <h5>Laporan Stok</h5>
                    <p class="text-muted">Lihat laporan stok barang saat ini</p>
                    <a href="{{ route('reports.stock') }}" class="btn btn-success">
                        <i class="bi bi-eye me-2"></i>Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body text-center py-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-4 mb-3">
                        <i class="bi bi-clock-history text-primary fs-1"></i>
                    </div>
                    <h5>Laporan Transaksi</h5>
                    <p class="text-muted">Lihat riwayat transaksi barang</p>
                    <a href="{{ route('reports.transactions') }}" class="btn btn-primary">
                        <i class="bi bi-eye me-2"></i>Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Quick Actions (Admin & Gudang) --}}
    @if($user->isAdmin() || $user->isGudang())
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-lightning me-2"></i>Aksi Cepat
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <a href="{{ route('products.scan') }}" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-upc-scan d-block mb-2" style="font-size: 1.5rem;"></i>
                                Scan Barcode
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="{{ route('transactions.incoming') }}" class="btn btn-outline-success w-100 py-3">
                                <i class="bi bi-box-arrow-in-down d-block mb-2" style="font-size: 1.5rem;"></i>
                                Barang Masuk
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="{{ route('transactions.outgoing') }}" class="btn btn-outline-danger w-100 py-3">
                                <i class="bi bi-box-arrow-up d-block mb-2" style="font-size: 1.5rem;"></i>
                                Barang Keluar
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="{{ route('products.create') }}" class="btn btn-outline-info w-100 py-3">
                                <i class="bi bi-plus-circle d-block mb-2" style="font-size: 1.5rem;"></i>
                                Tambah Barang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
